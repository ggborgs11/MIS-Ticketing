# YUMEX MIS Ticketing System

A clean, new PHP 8.2+ and MySQL 8/MariaDB application. This repository is a fresh implementation and does not reuse the legacy application or database schema.

## Initial setup
1. Create a new empty MySQL database (for example `yumex_mis_ticketing`).
2. Copy `config/config.example.php` to `config/config.php` and set a dedicated database account.
3. Import `database/schema.sql` into the new database.
4. Configure the web server document root to `public/` and enable HTTPS.
5. Install dependencies with `composer install`.

Do not point this application at the existing company database. The initial superuser bootstrap and production hardening will be documented before deployment.

## Approval flow
End User → Department Approver → Admin → Final Approver → IT. Admin may bypass Department Approval; Final Approver may bypass Department Approval and Admin. Every bypass must record actor, reason, and timestamp.

## Status
Foundation scaffold only. Authentication, ticket actions, approval enforcement, and Web Push are not yet implemented; do not deploy as a production ticketing system.