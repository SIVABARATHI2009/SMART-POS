# FINCROP TECHNOLOGY – Smart Business OS

Enterprise-grade modular POS platform built with PHP, MySQL, HTML5, CSS3, and JavaScript.

## Folder Structure
- `/admin` : authentication, dashboard, POS, products, customers, inventory, settings.
- `/includes` : DB connection, auth/session security, helpers, common layout.
- `/assets` : CSS/JS for responsive premium UI + dark mode + cart logic.
- `/api` : secure checkout, CSV exports, bulk product import.
- `/reports` : analytics/report views.
- `/invoices` : payment-validated invoice rendering.
- `/sql` : production schema with foreign keys.

## Highlights
- Role-based login (admin/cashier), secure sessions, password hashing-ready.
- CSRF protection, prepared statements, duplicate payment prevention.
- Advanced cart with discount, tax toggle, suspend/resume, and UPI QR flow.
- Analytics dashboard with sales KPIs and operational widgets.
- Full payments + invoice linkage and stock auto-deduction.

## Setup
1. Import `sql/schema.sql`.
2. Configure DB env vars: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Create first admin user:
   ```sql
   INSERT INTO users(name,email,password_hash,role)
   VALUES('Admin','admin@fincrop.local','<password_hash_from_php_password_hash>','admin');
   ```
4. Serve project from web root and open `/admin/login.php`.

## Legacy POS
`TEST.html` is retained as a legacy entry and redirects to the upgraded POS module.
