ISRAEL PORTFOLIO - PHP + MYSQL (XAMPP)

FILES
- index.php       Public portfolio website
- admin.php       Password-protected content editor
- config.php      PDO database connection and helper functions
- database.sql    Database and table creation
- setup.php       Inserts the initial portfolio content and admin login

INSTALLATION IN XAMPP
1. Start Apache and MySQL in the XAMPP Control Panel.
2. Copy the whole "israel_portfolio_php" folder into:
   C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin
4. Import database.sql (or open it in the SQL tab and run it).
5. Open http://localhost/israel_portfolio_php/setup.php ONCE.
6. When setup says it is complete, DELETE setup.php from the folder.
7. Open the website:
   http://localhost/israel_portfolio_php/
8. Open the admin page:
   http://localhost/israel_portfolio_php/admin.php

DEFAULT ADMIN LOGIN
Username: admin
Password: ChangeMe123!

Immediately log in and use "Change admin password" to replace the default password.
Do not leave setup.php on a live/public website.

DATABASE SETTINGS
The default config.php uses XAMPP defaults:
Host: localhost
Database: israel_portfolio
Username: root
Password: (blank)
If your MySQL root account has a password, edit config.php.

HOW TO EDIT
1. Sign in at admin.php.
2. Edit the fields in the sections.
3. For tags, separate each item with a comma.
4. Click "Save all website changes".
5. Refresh the public website to see your updates.

NOTES
- The existing dark portfolio layout and tab navigation are retained.
- Text content is loaded from MySQL, not hardcoded into the public page.
- Admin uses password_hash/password_verify, prepared statements, sessions, and CSRF tokens.
- This starter project does not include image upload or multiple admin roles.
