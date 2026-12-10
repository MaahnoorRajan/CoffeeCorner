# Coffee Corner | Implementation report
Coffee Corner lets a customer configure one drink per pickup order and reserve a table for one hour. Staff maintain the catalogue and run the pickup queue. Prices are in KGS, reservation times use Asia/Bishkek, and customers pay at pickup.

## Request architecture
Browser → Apache or PHP development server → public PHP page → PDO prepared query → MySQL/MariaDB. The page renders escaped HTML using shared navigation and external CSS. PHP sessions store a customer ID, CSRF token and the most recent reviewed configuration.

GET menu.php?q=Latte reads matching available rows. POST review.php validates size, milk, syrup and quantity against server rules. A signed-in customer confirms using a session-bound request key. PHP locks the current menu row, checks its price and availability, and inserts one receipt with a price snapshot. A unique key prevents a duplicate order. Redirecting to My Activity makes refresh safe.

## Tables and rules
| Table | Relationship and responsibility |
|---|---|
| users | Each account owns many orders and reservations. New accounts are customers; staff privileges are assigned locally. |
| menu_items | One current menu item can appear in many orders. Referenced items can be hidden while receipts remain intact. |
| orders | References the purchaser and menu item. Stores name, options, quantity, unit price, total and status at purchase. |
| cafe_tables | One named table has a fixed capacity and can be reserved across different hours. |
| reservations | Links a user to a table and start time. A unique table/time pair prevents double booking even when requests arrive together. |
| events_event | Stores the event description, UTC start time, publication status and capacity. |
| events_rsvp | Links a name and email address to one event. The event/email pair is unique. |

Registration hashes the password before inserting a customer. Sign-in verifies the hash, rotates the PHP session ID and issues a fresh CSRF token. Protected pages check the customer ID and staff pages also check the role in the database. Logout destroys the session and expires its cookie. The database configuration lives outside the public document root.

The menu reads names, prices, descriptions and availability from the catalogue. A shared PHP template renders cards on Home and Menu. Square photo areas show each complete drink above a separate caption. JavaScript enables the card flip, scroll entrance and one brief play of the steam video. With scripts disabled, the details and customization link remain available. A reduced-motion preference selects the static poster.

An event signup locks the published event row before checking remaining capacity and inserting the RSVP. Staff can review the guest list or unpublish the event. Event RSVPs are independent of customer accounts.

Customers may cancel their own placed orders. Staff move orders from placed to preparing to ready to collected. Each update checks the expected old status. Cancelling a future reservation deletes the booking and makes the slot available again. Staff catalogue changes use create, read, update and delete operations.

## Demonstration
1. Register and sign in. Search Cappuccino and preview two medium oat cappuccinos with vanilla. Confirm 490 KGS and open My Activity.
2. In a separate staff session, advance the order. Refresh the customer page to see the new state.
3. Book a Window table for tomorrow at 09:00. Try the same table and hour with another account, then cancel the original booking and book again.
4. Create a temporary tea, edit its price, search for it, then delete it. Show how the application protects a drink already referenced by an order.

## Verification
tests/smoke.php checks public navigation, search, unavailable products, server-calculated pricing and invalid inputs. tests/workflows.py exercises the live browser-to-PHP-to-MariaDB workflow with cookie-bearing clients, two customers and a staff account. The GitHub Actions run records the outcome for each commit. The workflow also saves desktop and mobile screenshots for the course submission.

## Team presentation
Each member can present one path end to end: menu management, account and order processing, or table reservations. Use the actual Git history when describing contributions.

## Current implementation

The catalog contains 12 available drinks. Each order records its preparation choices and requested pickup time. Customers can choose immediate pickup or a remaining half-hour slot today or tomorrow, between 09:00 and 17:00 Bishkek time. Checkout checks availability again before inserting the receipt.

The floor plan displays all nine tables for the selected date and time. Booked tables and seats too small for the party remain visible with an explanation. The database enforces one booking per table and start time.

Collected cups earn 10, 20, or 25 tokens by size. Customers redeem blocks of 50 for 50 KGS at checkout. The balance is calculated from collected and uncancelled orders. Cancellation restores redeemed tokens. The recorded gross amount and redeemed tokens explain the final amount due.

## Event registration

PHP lists future published events, accepts guest registrations and provides an authenticated staff guest list. Each RSVP references an event. A row lock and a unique email/event constraint enforce capacity and one seat per email. Staff use their café login to publish and edit events.

## Reproducing the verification

Follow the [installation instructions](../README.md). The Windows PHP service uses port 18764. Continuous integration uses a freshly imported MariaDB database. It exercises HTTP checkout, scheduled pickup, token redemption and refunds, reservations and staff operations, including event publishing and signup.

For screenshots of the tested revision, open its [GitHub Actions run](https://github.com/MaahnoorRajan/CoffeeCorner/actions/workflows/backend.yml) and download **coffee-corner-screenshots**. The archive includes the homepage, desktop and mobile menus, drink builder, review, reservations, activity, login and staff pages.
