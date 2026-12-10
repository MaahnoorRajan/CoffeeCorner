# Testing Coffee Corner

## Shared cloud acceptance check (10 December 2026)

Using PHP 8.3.33 against the group's MariaDB cloud database, three labeled demo accounts were registered and the following browser-to-PHP-to-database flows passed: customer and staff sign-in, staff access restriction, order preview and placement, staff status changes through collection, loyalty earning and redemption, cancellation restoring redeemed tokens, table booking collision handling, staff booking view, temporary menu create/edit/delete, event publishing, RSVP duplicate protection and staff guest list. The temporary menu item was removed. Demo orders, bookings and three published events remain for presentation.

The shared database is not used by CI because these checks change persistent presentation data. The repeatable suite below uses a disposable database and covers additional failure cases.

## Public smoke checks

Start the PHP application with the supplied sample menu, then run:

```sh
php tests/smoke.php http://127.0.0.1:18764
```

The script checks page titles, search and category combinations, unavailable drinks, a server-calculated quote and invalid quantities and options.

## Multi-user acceptance tests

The GitHub Actions workflow creates a disposable MariaDB 10.11 service, imports the schema, lints PHP, runs both suites and uploads browser screenshots. Python 3 uses only its standard library. The acceptance suite also needs the MySQL command-line client.

To reproduce locally, use the README setup in a separate checkout with an **empty, dedicated test database instance**. The suite creates customers, assigns a test staff role, places orders, books tables and changes catalogue and event data. Start the test checkout on port 8000 with its ignored local database configuration pointing to that instance. Set the MySQL client environment variable `MYSQL_PWD` to the test application password in the test process. Then run:

```sh
php tests/smoke.php
python tests/workflows.py
```

For alternate ports, set `COFFEE_TEST_URL` to the test server URL and `COFFEE_TEST_DB_PORT` to its database port. Use `COFFEE_TEST_DB_NAME` when the dedicated test schema has a different name. By default the fixture uses database `coffee_corner` and user `coffee_app` on loopback. Use a fresh database for each run because the booking and queue scenarios expect the original seed state. Test pages for CI screenshots are written to the operating system's temporary directory.

The suite checks registration errors and duplicates, rejected credentials, session rotation, customer and staff redirects, logout, record ownership, order replay, pickup slots, cancellation, loyalty balances, booking conflicts, catalogue changes and event seat limits.

## Browser checks

For automated public-page checks, install the optional Python Playwright package in a test environment. Use an installed Chrome or Edge, or install Playwright's Firefox or WebKit binary with `python -m playwright install firefox webkit`. With the test site running, use `python tests/browser.py http://127.0.0.1:8000 chrome`. The last argument also accepts `msedge`, `firefox` or `webkit`. The script checks six public pages at 14 widths and exercises a filtered menu with touch input.

- Open Home, then Menu. Check that navigation, filters and search fit at narrow widths. Use a real touch input or touch emulation to open a card and follow its customization link. With a keyboard, focus a card and press Enter to open it and Escape to close it.
- Pause and resume the banner. Enable reduced motion and check for a static poster. Disable JavaScript and confirm that the menu, card details and forms remain usable.
- Register a test customer, sign in, refresh My activity and open Reserve a table. Select a date, time, party size and table, then confirm. Verify that logging out returns a protected URL to sign-in.
- In a staff session, open the desk and both management forms. Check labels, focus, long values and date controls. Test small phones through large desktops in portrait and landscape.

Responsive checks in browser emulation cover layout and interaction. Physical screen readers, virtual keyboards and device-specific media policies need separate device testing.
