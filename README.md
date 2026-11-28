NamedJustin.com source code.

Requirements
- Web server with PHP support
- PHP with the PDO MySQL extension enabled

Setup
- Copy `private/config/database.example.php` to `private/config/database.php` and configure it.
- Run `private/scripts/initialize.php` to create the database tables.
- Run `private/scripts/admin_setup.php` on the server to generate the password hash required for admin access.

The document root is public_html.
The private directory contains server-side configuration files (currently, only the database information) and should be outside the document root.
