# Coffee Corner

![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-555b84) ![Database](https://img.shields.io/badge/SQL-MySQL%20%7C%20MariaDB-36667c) ![Frontend](https://img.shields.io/badge/Frontend-HTML%20%C2%B7%20CSS%20%C2%B7%20JavaScript-765040)

Coffee Corner is a university café project in Naryn, Kyrgyzstan. Customers can price a drink before signing in, place an order for pickup, or choose a table for an hour. Staff use the same site to manage orders, bookings, drinks and events. Prices are in Kyrgyz som (KGS), pickup and reservation times use the Bishkek time zone, and payment is due at pickup.

![Coffee Corner menu with a latte banner, drink filters and photographic drink cards](docs/screenshots/menu.png)

## Using the café

- **Browse the menu.** Search by drink name or choose Coffee or Tea. Square drink photos show the full cup above its name and price. Flip a card with a mouse, touch or keyboard to see its description and customize it. The brief steam animation uses a still-image fallback for reduced motion.
- **Order a drink.** Choose size, milk, syrup, temperature, sugar, espresso and topping. Review a server-calculated total for one to five cups. Signed-in customers can confirm an immediate or scheduled pickup, follow its status and cancel a placed order.
- **Earn rewards.** Collected cups earn 10, 20 or 25 tokens by size. Redeem tokens in blocks of 50 for a 50 KGS discount. Cancelling an eligible order restores the redeemed tokens.
- **Reserve or attend.** Signed-in customers can book a table for one to six people, on the hour from 09:00 through 17:00. Visitors can reserve an event seat by name and email while capacity remains.
- **Run the café.** Staff advance the pickup queue, check bookings by day, manage the drink catalogue, publish events and view guest lists.

The [live Coffee Corner site](https://coffee-corner-uca.vercel.app/) runs the PHP application with the shared cloud database. The menu, accounts, pickup orders, loyalty rewards, reservations and events are available there.

## Vercel deployment

The production site runs on Vercel Hobby using the `Dockerfile` and `Caddyfile`. The production environment variable `COFFEE_CLOUD_DB_PASSWORD` is stored as a Vercel Secret; never add its value to GitHub. The container uses database-backed sessions so sign-in works across requests. Production hides the public demo staff login.

The current Vercel project was deployed from a clean local copy. GitHub pushes do not automatically update the website until the repository is connected to Vercel or a teammate runs another deployment. To deploy an existing installation, add the `web_sessions` table with `database/add_web_sessions.sql` first; new databases get it from `database/schema.sql`.

## Run locally with the shared cloud database

This is the team setup. You do not need to install or import a local database. Install Git and PHP 8.1+ with the MySQLi extension; PHP also needs a writable session directory.

1. Clone the repository with `git clone https://github.com/MaahnoorRajan/CoffeeCorner.git` and enter the `CoffeeCorner` folder.
2. Copy `config/database.cloud.example.php` to `config/database.local.php`.
3. Ask the project owner for the database password privately. In the PowerShell terminal where you will start PHP, set `$env:COFFEE_CLOUD_DB_PASSWORD = '<password>'`.
4. From that same terminal, run `php -S 127.0.0.1:18764 -t public` and open [Coffee Corner on localhost](http://127.0.0.1:18764/). On Windows, `./scripts/start-local.ps1` also starts the server and accepts a PHP executable via `-Php`.

The password and `config/database.local.php` must stay off GitHub. The free cloud database can sleep after five idle minutes, so the first page load may take longer. There is no package-install or frontend build step.

## Run with an independent local database (optional)

Install Git, PHP 8.1 or later with PDO MySQL, and MySQL 8.0.16+ or MariaDB 10.4+. PHP needs a writable session directory. This path keeps your test data separate from the team's shared database.

1. Clone the team repository and enter its directory.

   ```sh
   git clone https://github.com/MaahnoorRajan/CoffeeCorner.git
   cd CoffeeCorner
   ```

2. From the project root, open a MySQL client as a database administrator. Create an empty database and import the schema once. It includes sample drinks and café tables.

   ```sql
   CREATE DATABASE coffee_corner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE coffee_corner;
   SOURCE database/schema.sql;
   CREATE USER 'coffee_app'@'localhost' IDENTIFIED BY '<choose-a-local-password>';
   GRANT SELECT, INSERT, UPDATE, DELETE ON coffee_corner.* TO 'coffee_app'@'localhost';
   ```

3. Copy `config/database.example.php` to `config/database.local.php`. Set the password to the one chosen above and adjust the PDO DSN if the database uses a different host or port. Git ignores the local file.
4. Start the development server from the repository root.

   ```sh
   php -S 127.0.0.1:18764 -t public
   ```

   Open [Coffee Corner on localhost](http://127.0.0.1:18764/). On Windows, `./scripts/start-local.ps1` also starts the server and accepts a PHP executable via `-Php`. For Apache, set the document root to `public/` so configuration and SQL files stay outside the web root.
5. Select **Sign in → Create an account**. To try staff features, register a separate test account, then promote that account in the local database and sign in again.

   ```sql
   UPDATE users SET role = 'staff' WHERE email = '<your-local-staff-email>';
   ```

Existing installations can apply the relevant SQL updates in `database/` for pickup times, room tables, events, loyalty and the expanded catalogue. A fresh schema already includes them. The optional CLI script `php database/seed-customers.php` creates fictional local customers and prints their generated credentials once.

## Project guide

### Shared cloud database details

The group has a **free Enzonic MariaDB 11.4** database named `coffee-corner-uca`.
It contains eight application tables, 13 menu items and nine café tables.
The cloud connector uses certificate-verified TLS. The shared database now includes clearly labeled demo customers, a staff account, sample orders and bookings, and three published café events. Focusing the sign-in email field shows the three demo addresses; enter `demo@123` in the password field yourself. Existing local customer and order records remain separate. See the shared cloud setup above for teammate instructions.

| Path | Contents |
| --- | --- |
| `public/` | PHP page controllers and templates, stylesheet, JavaScript, drink photos and hero media |
| `includes/` | PDO connection, session and form helpers, pricing, shared layout and drink cards |
| `config/` | Database configuration template |
| `database/` | Schema, SQL updates and local sample data |
| `tests/` | PHP HTTP smoke checks and Python multi-user acceptance tests |
| `scripts/` | Windows development-server launcher |
| `docs/` | Implementation report and application screenshots |

See the [implementation report](docs/report.md) for request flow and table relationships, the [testing guide](TESTING.md) for repeatable checks, and the [mobile menu](docs/screenshots/mobile-menu.png) for the narrow-screen layout.

## Contributors

Maahnoor Rajan ([@MaahnoorRajan](https://github.com/MaahnoorRajan)), Ahmad Karim ([@meahmadkarim](https://github.com/meahmadkarim)) and Zulfiqar Ali ([@zulfiqaralixoono-png](https://github.com/zulfiqaralixoono-png)) developed Coffee Corner for Web and Internet Technologies at UCA Naryn. The [official team repository](https://github.com/MaahnoorRajan/CoffeeCorner) retains the shared contribution history. See [CONTRIBUTING.md](CONTRIBUTING.md) for the team workflow.
