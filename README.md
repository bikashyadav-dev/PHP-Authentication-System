# PHP Authentication & User Management System

A secure user authentication system built with **PHP, MySQL, HTML5 and CSS3**. Users can register, login, view a protected dashboard, and logout.

## Features
- User registration with input validation
- Secure password storage using `password_hash()` (never plain text)
- Login with `password_verify()`
- Session-based authentication with session regeneration after login
- Protected dashboard (redirects to login if not authenticated)
- Prepared statements everywhere — protection from SQL injection
- CSRF token protection on forms
- Responsive, clean UI

## Tech Stack
PHP · MySQL · HTML5 · CSS3 · XAMPP (Apache + MySQL)

## How to Run Locally
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\` (for example `htdocs\php-auth-system`).
3. Open `http://localhost/phpmyadmin`, go to the **SQL** tab, paste the contents of `database.sql`, and run it. This creates the `auth_system` database and `users` table.
4. Open `http://localhost/php-auth-system/register.php` in your browser.
5. Register a new account, then login and open the dashboard.

## Project Structure
```
config.php      Database connection, session start, CSRF + escaping helpers
register.php    Registration form + validation + password hashing
login.php       Login form + password verification + session creation
dashboard.php   Protected page (login required)
logout.php      Destroys the session
index.php       Redirects to login or dashboard
database.sql    Database and users table
assets/style.css
```

## How Authentication Works
1. **Register:** form data is validated, the password is hashed with `password_hash()`, and the user is saved in MySQL using a prepared statement.
2. **Login:** the user is fetched by email and `password_verify()` checks the password against the stored hash. On success, a session is created.
3. **Dashboard:** checks the session; if there is no logged-in user, it redirects to the login page.
4. **Logout:** clears and destroys the session.

## Author
**Bikash Yadav** — Final-Year BCA Student & Web Developer, Noida
Portfolio: https://bikashyadav-dev.github.io/PortFolio
GitHub: https://github.com/bikashyadav-dev
