# Campus Connect Hub

Campus Connect Hub is a PHP + MySQL campus networking directory where students can submit LinkedIn profiles and browse peers by skills, course, and year.

## Project Files

- `index.php` - main page with submission form, profile listing, search, filters, and sorting
- `add_user.php` - handles form submission and duplicate prevention
- `db.php` - PDO database connection, helper functions, and admin credentials
- `login.php` - simple admin login page
- `logout.php` - ends admin session
- `delete_user.php` - admin-only delete handler
- `styles.css` - custom LinkedIn-inspired responsive styling
- `script.js` - client-side validation, filtering, sorting, and copy-link behavior
- `campus_connect.sql` - MySQL database and table schema

## XAMPP Setup

1. Copy the project folder into your XAMPP web root:
   - Example: `C:\xampp\htdocs\campus-connect-hub`

2. Start services in the XAMPP Control Panel:
   - Start `Apache`
   - Start `MySQL`

3. Import the database:
   - Open `http://localhost/phpmyadmin`
   - Click `Import`
   - Choose the file `campus_connect.sql`
   - Click `Go`

4. Verify database connection settings in `db.php`:
   - Host: `localhost`
   - Database: `campus_connect`
   - Username: `root`
   - Password: ``

5. Open the app in your browser:
   - `http://localhost/campus-connect-hub/`

## Admin Login

- Default username: `admin`
- Default password: `campus123`

Change these values in `db.php` before using the app in a real environment.

## Notes

- The LinkedIn URL must match a profile/company style LinkedIn path.
- Duplicate LinkedIn URLs are blocked at both application level and database level.
- If PHP is not available globally on your system, use the PHP binary bundled with XAMPP.
