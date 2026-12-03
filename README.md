# Coffee Corner
Café ordering, table reservations and events · Web and Internet Technologies · UCA Naryn

Browse the searchable menu, customise drinks and preview prices in Kyrgyz som. Sign in to place a pickup order, view its status, reserve a table or cancel an eligible order or booking. The staff desk manages the preparation queue, daily bookings and café menu.

## Run locally
1. Install PHP 8.1+ with PDO MySQL and MySQL 8.0.16+ or MariaDB 10.4+. XAMPP is suitable. Start the database service.
2. Create an empty database named **coffee_corner** with utf8mb4_unicode_ci collation. Import **database/schema.sql** once using your database administration account. It creates five tables and sample menu items and tables.
3. Give a local application account permission to read and write application records. For example, in the database administration console, replace the password below with a local password:

   ```sql
   CREATE USER 'coffee_app'@'localhost' IDENTIFIED BY 'replace-with-your-local-password';
   GRANT SELECT, INSERT, UPDATE, DELETE ON coffee_corner.* TO 'coffee_app'@'localhost';
   ```

   If the account already exists, run the GRANT only and keep its existing password. Copy **config/database.example.php** to **config/database.local.php** and set the corresponding credentials. The override is ignored by Git.
4. From the repository root run **php -S 127.0.0.1:18764 -t public**. On Windows with XAMPP you can use **C:\\xampp\\php\\php.exe** in place of php. Open http://127.0.0.1:18764. For Apache, set the web document root to public/.
5. Register customer and staff demo accounts using separate email addresses. From the administrator SQL console, grant the intended staff account its role, then sign in again:

   ```sql
   UPDATE users SET role='staff' WHERE email='your-staff-account@example.com';
   ```

### Start the Windows demo
Once the local database is running, open PowerShell in the repository root and run `./scripts/start-local.ps1`. If PHP is outside PATH, pass the executable explicitly (for XAMPP, `./scripts/start-local.ps1 -Php C:\xampp\php\php.exe`). The launcher serves only the public folder on the loopback interface. Open http://127.0.0.1:18764/menu.php. Use Ctrl+C in that terminal to stop the web server.

## Café events with Django
The **Events** navigation link opens a second local service on port 8002. Visitors can reserve one seat per email for an upcoming published event. Django Admin lets event staff publish workshops and see the guest list. Django event staff use their own login; public RSVPs take a name and email. PHP continues to process drink orders and table bookings in the same MariaDB database.

1. Install Python 3.13. In the repository root on Windows run `py -3.13 -m venv .venv`, then `.\.venv\Scripts\python.exe -m pip install -r requirements.txt`. On Linux use python3 and .venv/bin/python.
2. For local development, create a dedicated database login for the new module. Set CAFE_DB_USER, CAFE_DB_PASSWORD, CAFE_DB_PORT and CAFE_SECRET_KEY in your shell, or put those keys in a local JSON file. Default port is 3306. Generate a secret with `python -c "import secrets; print(secrets.token_urlsafe(48))"`. Store secrets outside synced folders where possible and point CAFE_EVENTS_CONFIG at the file. The default fallback is the Git-ignored config/events.local.json.
3. Using a migration account with schema privileges on coffee_corner, run `.\.venv\Scripts\python.exe manage.py migrate`. Django creates events_event, events_rsvp and its own authentication/admin tables. Switch to a runtime login with SELECT, INSERT, UPDATE and DELETE on the events_, django_ and auth_ tables. The existing PHP schema and login remain separate.
4. Run `.\.venv\Scripts\python.exe manage.py createsuperuser` to create a local event administrator. Start the service with `.\.venv\Scripts\python.exe manage.py runserver 127.0.0.1:8002 --insecure`. The flag serves the admin static assets for the local demo. Start PHP on port 18764 as described above.
5. Open http://localhost:8002/admin/, add an event with a future start time in Naryn, a positive capacity, and Published checked. Visit http://localhost:8002/, open the event and submit an RSVP. Refresh the admin guest list. Repeat with the same email to demonstrate validation.
6. Run `python manage.py test events` using a development account allowed to create the disposable test database. CI tests Django and PHP against MariaDB.

If the PHP or Django service uses a different address, set CAFE_PHP_HOME for Django or CAFE_EVENTS_URL for PHP before starting the relevant process.

## Upgrading the first milestone
The core schema is compatible. Existing installations should keep their data, grant the app the write permissions above and apply **database/update_reference_prices.sql** if still using the original seed prices. Existing passwords and configuration belong only on your machine.

## Advance pickup

Existing databases need database/add_pickup_time.sql applied once. Customers can request pickup as soon as ready or choose a future half-hour slot today or tomorrow, from 09:00 through 17:00 Naryn time. Staff see the requested time in the pickup queue.

## Expanded café menu

For installations created before the expanded menu, run database/expand_menu.sql once as the database administrator. Fresh installations use database/schema.sql. Additional drink and topping prices are demo prices in KGS. Sugar controls added teaspoons; syrups and toppings may already be sweetened.

## Prices and booking rules
[Kulikov’s café menu](https://menu-coffee.kulikov.com/sydykova/products) is the reference for cappuccino from 190 KGS and latte from 230 KGS. Size, milk and syrup adjustments are project examples. Two medium oat cappuccinos with vanilla cost **2 × (190 + 20 + 25 + 10) = 490 KGS**. Orders are paid at pickup. Each table booking lasts one hour; choose a start time from 09:00 through 17:00 in Naryn.

## Code and handoff
| Location | Responsibility |
|---|---|
| public/ | Customer pages, staff desk, catalogue management and responsive stylesheet |
| includes/ | Connection, session handling, permissions, request validation, pricing and shared layout |
| config/ and database/ | Local connection template, schema, seeds and price update |
| tests/ | Public HTTP checks and multi-user acceptance tests |
| [Course report](docs/report.md) | Architecture, database relationships, HTTP flows and demo script |

## Tests and screenshots
GitHub Actions imports the schema into a disposable MariaDB database, checks PHP syntax, starts the app, runs both test suites, then captures representative pages. Open a successful run under **Actions → Backend smoke tests** and download **coffee-corner-screenshots**. For a local read-only smoke check, run **php tests/smoke.php http://127.0.0.1:18764** against the seed data. Run the full workflow suite in CI or against a disposable test installation; it creates accounts and orders and expects the CI database login.

Existing installations can import database/add_room_tables.sql to expand the reservation floor plan to nine tables.

Existing installations must import database/add_loyalty.sql once. New orders earn 10/20/25 tokens per small/medium/large cup when collected. Customers redeem blocks of 50 tokens for 50 KGS each. Cancelling a placed order restores its redeemed tokens.
