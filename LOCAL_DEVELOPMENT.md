# Local Development Setup Guide

This guide will help you set up and test the Time and Attendance Issue Tracker on your local machine.

## Quick Start

### Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 7.4 or higher** (PHP 8.x recommended)
- **MariaDB 10.3+ or MySQL 5.7+**
- A terminal/command prompt

### Automated Setup (Recommended)

1. Clone or navigate to the project directory:
   ```bash
   cd T-A
   ```

2. Run the setup script:
   ```bash
   ./setup-local-dev.sh
   ```

3. Start the PHP built-in server:
   ```bash
   php -S localhost:8000
   ```

4. Open your browser to:
   ```
   http://localhost:8000
   ```

That's it! The application should now be running.

---

## Manual Setup

If you prefer to set up manually or the script doesn't work:

### Step 1: Install Dependencies

**On Ubuntu/Debian:**
```bash
sudo apt-get update
sudo apt-get install php php-mysql mariadb-server
```

**On macOS (with Homebrew):**
```bash
brew install php mariadb
brew services start mariadb
```

**On Windows:**
- Download and install [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/)

### Step 2: Create Database

1. Start MariaDB/MySQL:
   ```bash
   # Linux/macOS
   sudo systemctl start mariadb
   # or
   sudo service mysql start
   ```

2. Log in to MariaDB/MySQL:
   ```bash
   mariadb -u root -p
   # or
   mysql -u root -p
   ```

3. Run the following SQL commands:
   ```sql
   CREATE DATABASE attendance_tracker;
   CREATE USER 'attendance_user'@'localhost' IDENTIFIED BY 'attendance_pass';
   GRANT ALL PRIVILEGES ON attendance_tracker.* TO 'attendance_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

### Step 3: Import Database Schema

```bash
mariadb -u attendance_user -p attendance_tracker < database/schema.sql
# or
mysql -u attendance_user -p attendance_tracker < database/schema.sql
```

When prompted, enter password: `attendance_pass`

### Step 4: Configure Database Connection

The `config/config.php` file should already have the correct settings:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'attendance_tracker');
define('DB_USER', 'attendance_user');
define('DB_PASS', 'attendance_pass');
```

If you used different credentials, update this file accordingly.

### Step 5: Start Development Server

#### Option A: PHP Built-in Server (Simplest)

```bash
php -S localhost:8000
```

Then open: http://localhost:8000

#### Option B: Apache/Nginx

**Apache:**
1. Move or symlink the project to your web root:
   ```bash
   sudo ln -s /path/to/T-A /var/www/html/T-A
   ```

2. Access at: http://localhost/T-A

**Nginx:**
1. Configure a server block pointing to the project directory
2. Restart Nginx
3. Access via your configured domain/port

---

## Testing the Application

### Sample Data

The database includes sample data:

- **10 sample employees** with various departments and positions
- **2 sample attendance issues** for demonstration
- **2 sample supervisors** (if authentication is implemented)

### Basic Workflow Test

1. **Home Page**: You should see a welcome screen with a button to start a new report

2. **Step 1 - Employee Selection**: Choose an employee from the dropdown
   - Try: "Smith, John (EMP001)"

3. **Step 2 - Date**: Select a date for the occurrence
   - The day of week will automatically display

4. **Step 3 - Type**: Choose the type of occurrence
   - Example: "Full-Day Absence"

5. **Step 4 - Category**: Select category and reason
   - Example: "No Call, No Show"

6. **Step 5 - Explanation**: Enter employee's explanation

7. **Step 6 - Notification**: Document how you were notified

8. **Step 7 - Impact**: Assess operational impact

9. **Step 8 - Protected Leave**: Check if any protected leave applies
   - **Note**: If you check any box (except "None"), you'll see an HR notification warning

10. **Step 9 - History & Action**: Review employee's history and select action

11. **Step 10 - Review**: Review all information
    - You can edit any section by clicking "Edit"

12. **Submit**: Submit the report and see confirmation

### Database Verification

To verify data was saved:

```bash
mariadb -u attendance_user -p attendance_tracker
```

```sql
-- View all attendance issues
SELECT * FROM attendance_issues ORDER BY created_at DESC;

-- View employee information
SELECT * FROM employees WHERE is_active = 1;

-- Count total issues by employee
SELECT e.first_name, e.last_name, COUNT(ai.id) as issue_count
FROM employees e
LEFT JOIN attendance_issues ai ON e.id = ai.employee_id
GROUP BY e.id
ORDER BY issue_count DESC;
```

---

## Troubleshooting

### Database Connection Errors

**Error**: "Connection refused" or "Access denied"

**Solution**:
1. Check that MariaDB/MySQL is running:
   ```bash
   sudo systemctl status mariadb
   ```

2. Verify database credentials in `config/config.php`

3. Test connection manually:
   ```bash
   mariadb -u attendance_user -p attendance_tracker
   ```

### PHP Errors

**Error**: "Call to undefined function mysqli_connect"

**Solution**: Install PHP MySQL extension:
```bash
sudo apt-get install php-mysql
# or
sudo apt-get install php8.1-mysql  # Replace with your PHP version
```

**Error**: "Permission denied" when accessing files

**Solution**: Ensure correct file permissions:
```bash
chmod -R 755 /path/to/T-A
```

### Port Already in Use

**Error**: "Address already in use"

**Solution**: Use a different port:
```bash
php -S localhost:8001
```

### Session Issues

**Error**: Session data not persisting

**Solution**:
1. Check PHP session directory is writable:
   ```bash
   php -i | grep session.save_path
   ```

2. Ensure `session.php` is being included

3. Clear browser cookies and try again

---

## Development Tips

### Enabling Debug Mode

The application already has error reporting enabled in `config/config.php`:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**For production**, set these to:
```php
error_reporting(0);
ini_set('display_errors', 0);
```

### Viewing PHP Errors

Check PHP error logs:
```bash
# Find PHP error log location
php -i | grep error_log

# View recent errors
tail -f /var/log/php_errors.log
```

### Database Schema Changes

After modifying `database/schema.sql`:

1. Drop and recreate the database:
   ```sql
   DROP DATABASE attendance_tracker;
   CREATE DATABASE attendance_tracker;
   ```

2. Re-import:
   ```bash
   mariadb -u attendance_user -p attendance_tracker < database/schema.sql
   ```

### Adding More Sample Data

Edit `database/schema.sql` and add INSERT statements at the end, then re-import.

---

## Different Testing Scenarios

### Test Case 1: Protected Leave Situation

1. Select an employee
2. Progress through steps normally
3. At Step 8, check "FMLA" or "ADA related"
4. Observe the HR notification warning
5. Complete the report

### Test Case 2: Multiple Absences

1. Create several issues for the same employee
2. When creating a new issue for that employee
3. At Step 9, observe the attendance history display

### Test Case 3: Editing Information

1. Complete all steps up to Step 10 (Review)
2. Click "Edit" next to any section
3. Modify the information
4. Return to review and confirm changes were saved

---

## Alternative: Using Docker

If you prefer to use Docker:

```bash
# Create a docker-compose.yml (example)
docker-compose up -d
```

(You would need to create the Docker configuration files)

---

## Next Steps

Once your local environment is working:

1. **Test all features** thoroughly
2. **Customize** the application for your needs
3. **Review security settings** before deploying to production
4. **Set up HTTPS** for production deployment
5. **Implement authentication** if needed
6. **Configure automated backups**

---

## Getting Help

If you encounter issues:

1. Check the main [README.md](README.md) for general information
2. Review the [INSTALLATION.md](INSTALLATION.md) for detailed setup instructions
3. Check the troubleshooting section above
4. Review PHP and MariaDB error logs
5. Ensure all prerequisites are correctly installed

---

## Security Note

The default database credentials (`attendance_user` / `attendance_pass`) are suitable for local development only. **Never use these in production!** Change them to strong, unique credentials before deploying.

---

**Happy Testing!**
