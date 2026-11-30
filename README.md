# Issue Resolution Portal — PHP

A legacy PHP and MySQL portal for submitting, tracking, and resolving support tickets. The staff dashboard groups tickets by status and includes department, form, and user management, plus ticket reports.

![Ticket workflow from submission to review and resolution](docs/ticket-workflow.svg)

## What’s in the repo

- `index.php` and `forms/`: intake for issues such as transfer failures and incomplete settlements.
- `track-ticket.php`: ticket status lookup.
- `app/portal/`: staff and administrator dashboard.
- `cel-plugins/library/`: database configuration, shared views, mailer, and ticket processors.

## Local configuration

The app expects PHP with `mysqli` and GD, MySQL with a compatible `irp92_*` schema, and Apache rewrite support for extensionless URLs. It does not ship a database dump or accounts. The legacy external wallet login has been removed; staff and administrators use local accounts in the database.

Use [`.env.example`](.env.example) as a reference when setting environment variables for the PHP process. Replace the example values in your local or hosting configuration. The app reads the process environment and does not load `.env` files automatically.

| Environment variables | Purpose |
| --- | --- |
| `PORTAL_DB_HOST`, `PORTAL_DB_USER`, `PORTAL_DB_PASSWORD`, `PORTAL_DB_NAME` | MySQL connection |
| `PORTAL_NAME`, `PORTAL_URL`, `PORTAL_FROM_EMAIL` | Portal display name, base URL, and sender address |
| `PORTAL_SMTP_HOST`, `PORTAL_SMTP_PORT`, `PORTAL_SMTP_SECURITY`, `PORTAL_SMTP_USER`, `PORTAL_SMTP_PASSWORD` | SMTP settings for notifications |

This is a legacy code sample. A complete database-backed setup has not been verified.
