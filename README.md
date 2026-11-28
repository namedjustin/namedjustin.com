NamedJustin.com source code.

Requirements
- Web server with PHP support
- PHP with the PDO MySQL extension and Composer.

Setup
- Copy `private/config/database.example.php` to `private/config/database.php` and configure it.
- Run `private/scripts/initialize.php` to create the database tables.
- Run `private/scripts/admin_setup.php` on the server to generate the password hash required for admin access.
