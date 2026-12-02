# Student Records
Serve with PHP 8+ and PDO MySQL. The PHP directory uses the existing school_db schema. Set SCHOOL_DB_USER and SCHOOL_DB_PASSWORD in the server environment. SCHOOL_DB_HOST defaults to localhost and SCHOOL_DB_NAME to school_db. Use HTTPS for staff access.

For a fresh database import Connections/school_db.sql once. Existing installations retain their tables and records. Before staff sign in, replace legacy plaintext passwords using the CLI utility. Run `php staff.php USERNAME administrator` or `php staff.php USERNAME user` and supply a new password via standard input from a secret manager or non-echoing prompt. Rotate any previously committed database or staff passwords still in use.

Administrators manage all records. Staff users can view and add students. The portfolio demo uses a separate fictional dataset saved in the visitor's browser.
