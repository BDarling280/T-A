# Installation Guide - Time and Attendance Issue Tracker

## Quick Start Guide

Follow these steps to get the Time and Attendance Issue Tracker up and running on your system.

## Prerequisites

Before you begin, ensure you have:

- **PHP 7.4 or higher** installed
- **MySQL 5.7+** or **MariaDB 10.3+** installed
- **Web Server** (Apache, Nginx, or similar)
- **Command-line access** (for setup)

## Step-by-Step Installation

### 1. Set Up the Database

#### Option A: Using Command Line

```bash
# Login to MySQL
mysql -u root -p

# Create the database
CREATE DATABASE attendance_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Exit MySQL
exit;

# Import the schema
mysql -u root -p attendance_tracker < database/schema.sql
```

#### Option B: Using phpMyAdmin

1. Open phpMyAdmin in your browser
2. Click "New" to create a new database
3. Name it `attendance_tracker`
4. Set collation to `utf8mb4_unicode_ci`
5. Click the "Import" tab
6. Choose the file `database/schema.sql`
7. Click "Go" to import

### 2. Configure the Application

Edit the file `config/config.php`:

```php
// Update these lines with your database information
define('DB_HOST', 'localhost');        // Usually 'localhost'
define('DB_NAME', 'attendance_tracker'); // Database name
define('DB_USER', 'your_username');     // Your MySQL username
define('DB_PASS', 'your_password');     // Your MySQL password

// Update timezone if needed
date_default_timezone_set('America/New_York'); // Change to your timezone
```

### 3. Configure Your Web Server

#### For XAMPP (Windows/Mac/Linux)

1. Copy the T-A folder to:
   - Windows: `C:\xampp\htdocs\T-A`
   - Mac/Linux: `/Applications/XAMPP/htdocs/T-A` or `/opt/lampp/htdocs/T-A`

2. Start Apache and MySQL from XAMPP Control Panel

3. Access the application at: `http://localhost/T-A`

#### For WAMP (Windows)

1. Copy the T-A folder to: `C:\wamp64\www\T-A`

2. Start WAMP services

3. Access the application at: `http://localhost/T-A`

#### For MAMP (Mac)

1. Copy the T-A folder to: `/Applications/MAMP/htdocs/T-A`

2. Start MAMP servers

3. Access the application at: `http://localhost:8888/T-A`

#### For Production Server (Apache)

1. Upload files to your web root or subdirectory

2. Create a virtual host (optional but recommended):

```apache
<VirtualHost *:80>
    ServerName attendance.yourcompany.com
    DocumentRoot /var/www/html/T-A

    <Directory /var/www/html/T-A>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/attendance-error.log
    CustomLog ${APACHE_LOG_DIR}/attendance-access.log combined
</VirtualHost>
```

3. Enable the site and restart Apache:
```bash
sudo a2ensite attendance
sudo systemctl restart apache2
```

### 4. Set Proper Permissions

#### Linux/Mac

```bash
# Navigate to the application directory
cd /path/to/T-A

# Set directory permissions
chmod 755 -R .

# Ensure web server can read files
chown -R www-data:www-data .  # For Ubuntu/Debian
# OR
chown -R apache:apache .      # For CentOS/RHEL
```

### 5. Test the Installation

1. Open your web browser

2. Navigate to the application URL:
   - Local: `http://localhost/T-A`
   - Production: `http://attendance.yourcompany.com`

3. You should see the home page with "Welcome to the Time and Attendance Issue Tracker"

4. Click "Start New Attendance Issue Report"

5. You should see a dropdown with 10 sample employees

### 6. Verify Database Connection

If you see the home page but get errors when selecting an employee:

1. Check database credentials in `config/config.php`
2. Ensure MySQL/MariaDB is running
3. Verify the database was created and schema imported
4. Check PHP error logs for specific error messages

## Sample Data

The system includes sample data for testing:

### Sample Employees
- 10 employees in various departments (EMP001 - EMP010)
- All are set as active employees

### Sample Supervisors
- Username: `admin`, Password: `supervisor123`
- Username: `jsupervisor`, Password: `supervisor123`

**IMPORTANT**: Change these passwords before deploying to production!

### Sample Attendance Issues
- 2 sample attendance records for Employee John Smith (EMP001)

## Post-Installation Configuration

### Change Default Passwords

```sql
-- Update supervisor passwords
UPDATE supervisors
SET password_hash = '$2y$10$YOUR_NEW_HASH_HERE'
WHERE username = 'admin';
```

Generate a new password hash in PHP:
```php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
```

### Add Your Employees

```sql
INSERT INTO employees (first_name, last_name, employee_id, department, position, hire_date, is_active)
VALUES
('Jane', 'Doe', 'EMP011', 'Operations', 'Production Worker', '2024-01-15', TRUE),
('John', 'Smith', 'EMP012', 'Administration', 'Clerk', '2024-02-01', TRUE);
```

### Customize Time Zone

Find your timezone from the [PHP timezone list](https://www.php.net/manual/en/timezones.php) and update `config/config.php`:

```php
date_default_timezone_set('America/Los_Angeles');  // Pacific Time
date_default_timezone_set('America/Chicago');      // Central Time
date_default_timezone_set('Europe/London');        // GMT/BST
```

## Troubleshooting

### Database Connection Error

**Error**: "Database connection failed"

**Solutions**:
1. Verify MySQL is running: `sudo systemctl status mysql`
2. Check credentials in `config/config.php`
3. Test database connection:
   ```bash
   mysql -u your_username -p attendance_tracker
   ```

### Blank Page / No Output

**Solutions**:
1. Check PHP error logs
2. Enable error display temporarily in `config/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
3. Verify PHP is installed: `php -v`

### Permission Denied

**Solutions**:
```bash
# Fix file permissions
chmod -R 755 /path/to/T-A

# Fix ownership (Linux)
chown -R www-data:www-data /path/to/T-A
```

### Sessions Not Working

**Solutions**:
1. Check session directory is writable:
   ```bash
   ls -la /var/lib/php/sessions
   ```
2. Verify session settings in `php.ini`:
   ```ini
   session.save_path = "/var/lib/php/sessions"
   session.auto_start = 0
   ```

### Import Schema Failed

**Solutions**:
1. Check SQL syntax compatibility
2. Import manually through phpMyAdmin
3. Split the schema file and import tables individually

## Security Checklist

Before deploying to production:

- [ ] Change all default passwords
- [ ] Disable error display (`display_errors = 0`)
- [ ] Enable HTTPS/SSL
- [ ] Implement user authentication
- [ ] Add CSRF protection
- [ ] Set up database backups
- [ ] Restrict database user permissions
- [ ] Review and set proper file permissions
- [ ] Enable firewall rules
- [ ] Keep PHP and MySQL updated

## Getting Help

If you encounter issues:

1. Check the README.md file
2. Review PHP error logs
3. Check MySQL error logs
4. Verify all configuration settings
5. Test with sample data first

## Next Steps

Once installed:

1. Test the system with sample data
2. Add your real employees
3. Train supervisors on system use
4. Set up regular database backups
5. Plan for future enhancements

---

**Installation Complete!** You're ready to start tracking attendance issues.
