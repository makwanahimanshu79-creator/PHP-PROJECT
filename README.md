# College Notice Board Portal (PHP + MySQL)

Students read, search and filter notices. The admin logs in to add, edit and delete them.

## Run with XAMPP
1. Copy the `notice-board` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, choose Import, select `database.sql`, and run it.
4. Open http://localhost/notice-board/setup.php and create your admin account.
5. Open http://localhost/notice-board/

The database settings are in `config.php` (XAMPP default: user `root`, empty password).
This setup is for local use. Before hosting it online, set a database password.
