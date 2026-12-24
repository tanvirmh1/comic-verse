COMICVERSE - PHP MVC VERSION

Folder structure:
- controllers/: handles form submissions and requests
- models/: database operations for users
- views/: login and registration page templates
- config/: database connection and session setup
- database.sql: creates the database and users table

How to run:
1. Copy the comic-verse-shadman-homepage folder into C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import database.sql.
5. Open http://localhost/comic-verse-shadman-homepage/

Database connection:
The project uses localhost, username root, and an empty password (default XAMPP settings).
If your MySQL username or password is different, edit config/db.php.

Registration:
- All fields are required.
- Email format is checked in PHP.
- Username must be at least 3 characters.
- Password must be at least 6 characters.
- Confirm password must match.
- Duplicate email is rejected.
- Password is stored using password_hash().

Login:
- Email and password are checked in PHP.
- Password is verified using password_verify().
- Login state is stored in a PHP session.
- Logout clears the session.

JavaScript remains responsible for the existing ComicVerse browsing interactions such as search, sorting, filtering and reader navigation.

AJAX and JSON:
- check_email.php: live duplicate-email check on the register page.
- bookmark.php: saves or removes a bookmark for the logged-in user.
- Import database.sql again to create the bookmarks table.
- search.php: drop-down suggestions in the search bar (uses the comics table).
