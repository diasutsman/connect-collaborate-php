# Financial Advisor Portal & Responsive UI Modernization (PHP / MySQLi / CodeIgniter 3)

Sanitized showcase snapshot of a production PHP and MySQL financial advisor platform modernized across 6 modules and 54 responsive mobile/tablet/desktop screens. Database credentials, SQL dumps, client identifiers, and user uploads have been removed and replaced with environment variable placeholders.

## Technical Scope
- PHP 8 + `mysqli` database layer (CodeIgniter 3) backed by MySQL/MariaDB.
- Fluid responsive CSS architecture, 54-frame Figma 1:1 mobile and desktop redesign, live MySQL parity fixes across 48 database-state defects, and clean controller/view separation.
- Automated multi-layer verification covering PHPUnit unit tests, live MySQL integration tests, static regression guards, and multi-viewport Playwright E2E suites.

## Configuration
Set `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` environment variables before running under Apache or PHP built-in server.
