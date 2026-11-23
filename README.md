NamedJustin.com source code.

Requirements
- Web server with PHP support
- PHP with the PDO MySQL extension enabled

Setup
- Copy databaseConfig.example.php to databaseConfig.php and configure it.
- Run initialize.php to create the database tables.
- Run admin_setup.php on the server to generate the password hash required for admin access.

The document root is public_html.
The private directory contains server-side configuration files (currently, only the database information) and should be outside the document root.
