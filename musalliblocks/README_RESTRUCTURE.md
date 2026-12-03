# musalli Blocks — restructuring package

## What has been corrected
- PHP database connection now defaults to `musalli_blocks` (not `musalli_erp`).
- PDO uses exceptions, associative fetches, and native prepared statements.
- Business rules document that production damage is not recorded; damage is entered at delivery.
- Added an additive SQL migration for customers, orders/invoices, multiple payments/receipts, multiple deliveries, and delivery damage.
- Existing visual/layout files and historical SQL files are retained.

## Important: this is a restructuring foundation, not a completed production release
The invoice, receipt and delivery tables are created by the migration, but their complete user-facing create/edit/print screens and transaction workflows still need implementation and testing. Existing dashboard cards still contain sample/hardcoded values and must not be used as financial reporting until replaced with database-backed calculations. Some older production pages refer to the legacy asset/session/output schema and need alignment with the actual `production` table before use.

## Installation / update
1. Stop and keep a separate copy of your current working musalli folder.
2. Extract this package to `C:\xampp\htdocs\musalliBlocks` (or your chosen folder).
3. In phpMyAdmin, select the existing `musalli_blocks` database. Do NOT drop it or import the old `musalli.sql` from this project ZIP.
4. Take a fresh SQL export first.
5. Import `database/migrations/001_documents_and_deliveries.sql` into `musalli_blocks`. The migration only creates new tables and does not modify the existing production/sales/expenses records.
6. Confirm `includes/config/database.php` credentials match your XAMPP setup. Defaults: host `127.0.0.1`, database `musalli_blocks`, user `root`, blank password.
7. Open the application using its existing entry point and verify the database connection.

## Data rules
- Production quantity is recorded without a damage field.
- Each delivery has separate dispatched and damaged quantities.
- Stock is reduced by dispatched quantity; delivery damage is separately reported.
- Net good quantity received = dispatched minus damaged.
- Payments and delivery events are independent and can occur multiple times per order.

## Before going live
Add authentication/role permissions, CSRF protection to all forms, input validation, audit logging, HTTPS, secure secrets, automated backups, and test on the hosting PHP/MySQL versions. Do not expose phpMyAdmin publicly.
