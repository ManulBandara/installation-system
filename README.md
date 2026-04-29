# TileFlow Pro — Installation Management System

A complete web-based installation sheet management system built with PHP, MySQL, HTML, CSS, and JavaScript.

---

## 📋 Features

- **Admin Login** — Secure session-based authentication (no registration)
- **Dashboard** — Stats overview, recent jobs, upcoming this week, salesperson leaderboard
- **Installation Sheet** — Full table with search, filter, add, edit, delete
- **Calendar View** — Monthly calendar with color-coded salesperson assignments
- **All columns** — Invoice No, Customer, Description, Location, Area, Tiles/Mosaics, Qty, Grout, Crew, Dates, Salesperson, Payment, Status, Checkboxes, Remarks

---

## 🚀 Setup Instructions

### 1. Requirements
- PHP 7.4+ (with PDO extension)
- MySQL 5.7+ or MariaDB
- Apache/Nginx with mod_rewrite (or XAMPP/WAMP/Laragon)

### 2. Database Setup
1. Open phpMyAdmin or MySQL CLI
2. Run the contents of `database.sql`
3. This creates the `installation_db` database with all tables and sample data

### 3. Configure Database
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');   // Your MySQL host
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
define('DB_NAME', 'installation_db');
```

### 4. Deploy Files
Copy all files to your web server root (e.g., `htdocs/installation-system/`)

### 5. Access the System
- URL: `http://localhost/installation-system/`
- **Username:** `admin`
- **Password:** `password`

> ⚠️ Change the admin password after first login via phpMyAdmin:
> ```sql
> UPDATE admin_users SET password = '$2y$12$YOUR_NEW_HASH' WHERE username = 'admin';
> ```
> Generate hash with: `<?php echo password_hash('your_new_password', PASSWORD_DEFAULT); ?>`

---

## 📁 File Structure

```
installation-system/
├── index.php                  # Login page
├── database.sql               # Database schema + sample data
├── includes/
│   ├── config.php             # Database configuration
│   ├── auth.php               # Authentication helper
│   ├── header.php             # Shared sidebar + topbar
│   └── footer.php             # Shared footer + JS
└── pages/
    ├── dashboard.php          # Main dashboard
    ├── installations.php      # Installation sheet (CRUD)
    ├── calendar.php           # Calendar view
    └── logout.php             # Logout handler
```

---

## 🎨 Design

- **Dark luxury theme** with gold accents
- **Syne + DM Sans** font pairing
- Responsive sidebar navigation
- Animated statistics cards
- Color-coded salesperson calendar
- Toast notifications
- Modal forms for add/edit

---

## 🔒 Security Notes

- Passwords hashed with `password_hash()` (bcrypt)
- All queries use PDO prepared statements (SQL injection safe)
- Session-based authentication
- XSS protection via `htmlspecialchars()`
