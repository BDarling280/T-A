# Time and Attendance Issue Tracker

A comprehensive PHP-based web application for documenting and managing employee attendance issues. This system guides supervisors through a step-by-step process to ensure proper documentation, compliance with protected leave requirements, and appropriate supervisory actions.

## Features

### Core Functionality
- **Employee Selection** - Choose from active employees with detailed information
- **Date Verification** - Confirm occurrence date with automatic day-of-week display
- **Comprehensive Documentation** - Capture all relevant details about attendance issues
- **Notification Tracking** - Document how, when, and under what circumstances supervisor was notified
- **Impact Assessment** - Evaluate the operational impact of the absence
- **Protected Leave Detection** - Identify situations requiring HR notification (FMLA, ADA, etc.)
- **Attendance History** - View employee's prior attendance issues for context
- **Guided Actions** - Select appropriate supervisory responses based on circumstances
- **Review & Edit** - Complete review with ability to edit any section before submission

### Types of Occurrences Tracked
- Full-Day Absence
- Partial Absence
- Tardiness
- Early Departure
- Extended Lunch/Break

### Protected Leave Indicators
The system automatically flags cases that may involve:
- FMLA (Family Medical Leave Act)
- ADA (Americans with Disabilities Act)
- Pregnancy-related issues
- Other legally protected absences

## Technology Stack

- **Backend**: PHP 7.4+ (Plain PHP, no framework)
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Session Management**: PHP Sessions
- **Database Access**: PDO (PHP Data Objects)

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache or Nginx web server
- Web server with PHP support (XAMPP, WAMP, MAMP, or production server)

### Step 1: Clone or Download

```bash
git clone https://github.com/yourusername/T-A.git
cd T-A
```

### Step 2: Configure Database

1. Create a MySQL/MariaDB database:
```sql
CREATE DATABASE attendance_tracker;
```

2. Import the database schema:
```bash
mysql -u root -p attendance_tracker < database/schema.sql
```

Or manually execute the SQL file in phpMyAdmin or your preferred MySQL client.

### Step 3: Configure Application

Edit `config/config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'attendance_tracker');
define('DB_USER', 'your_mysql_username');
define('DB_PASS', 'your_mysql_password');
```

Also update the timezone if needed:
```php
date_default_timezone_set('America/New_York'); // Change to your timezone
```

### Step 4: Set Permissions

Ensure the web server has read access to all files:

```bash
chmod -R 755 /path/to/T-A
```

### Step 5: Configure Web Server

#### Apache
Point your document root to the T-A directory or create a virtual host:

```apache
<VirtualHost *:80>
    ServerName attendance-tracker.local
    DocumentRoot /path/to/T-A
    <Directory /path/to/T-A>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name attendance-tracker.local;
    root /path/to/T-A;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Step 6: Access the Application

Open your web browser and navigate to:
- http://localhost/T-A (if using localhost)
- http://attendance-tracker.local (if using virtual host)

## Directory Structure

```
T-A/
├── assets/
│   └── css/
│       └── style.css              # Application styles
├── config/
│   └── config.php                 # Configuration settings
├── database/
│   └── schema.sql                 # Database schema and sample data
├── includes/
│   ├── db.php                     # Database connection
│   ├── functions.php              # Utility functions
│   ├── session.php                # Session management
│   ├── header.php                 # Page header template
│   └── footer.php                 # Page footer template
├── pages/
│   ├── step1_employee.php         # Step 1: Employee Selection
│   ├── step2_date.php             # Step 2: Date of Occurrence
│   ├── step3_type.php             # Step 3: Type and Hours
│   ├── step4_category.php         # Step 4: Category and Reason
│   ├── step5_explanation.php      # Step 5: Employee Explanation
│   ├── step6_notification.php     # Step 6: Notification Details
│   ├── step7_impact.php           # Step 7: Impact on Operations
│   ├── step8_protected_leave.php  # Step 8: Protected Leave
│   ├── step9_action.php           # Step 9: History and Action
│   ├── step10_review.php          # Step 10: Review and Submit
│   └── success.php                # Success confirmation
├── index.php                      # Application home page
└── README.md                      # This file
```

## Database Schema

### Tables

#### `employees`
Stores employee information:
- id, first_name, last_name, employee_id
- department, position, hire_date
- is_active, created_at, updated_at

#### `supervisors`
Stores supervisor login information:
- id, first_name, last_name, username
- password_hash, email, is_active
- created_at, updated_at

#### `attendance_issues`
Stores all attendance issue records:
- Employee and occurrence details
- Notification information
- Impact assessment
- Protected leave indicators
- Supervisory action information
- Timestamps

## Usage Guide

### Reporting an Attendance Issue

1. **Start**: Click "Start New Attendance Issue Report" from the home page

2. **Step 1**: Select the employee from the dropdown list

3. **Step 2**: Enter and confirm the date of occurrence

4. **Step 3**: Select the type of occurrence and enter hours missed

5. **Step 4**: Select the category and reason for the absence

6. **Step 5**: Document the employee's explanation in their own words

7. **Step 6**: Enter all notification details (how, when, date, time)

8. **Step 7**: Assess the impact on operations

9. **Step 8**: Check any protected leave indicators
   - **IMPORTANT**: If any protected leave is indicated, HR must be notified

10. **Step 9**: Review employee's attendance history and select supervisory action

11. **Step 10**: Review all information and submit

### Editing Information

At Step 10 (Review), you can click the "Edit" button next to any section to go back and make changes. Your progress is saved in the session.

### Protected Leave Situations

If any protected leave indicator is checked (except "None of the above"), the system will:
- Display a warning message
- Flag the case for HR notification
- Remind the supervisor to contact HR before taking action

## Security Considerations

### Current Implementation
- PDO prepared statements prevent SQL injection
- Input sanitization with `htmlspecialchars()`
- Session-based form data storage

### Recommended Enhancements for Production
1. **Authentication System**: Add proper login functionality
2. **HTTPS**: Use SSL certificates for encrypted connections
3. **Password Hashing**: Use `password_hash()` and `password_verify()` for supervisor passwords
4. **CSRF Protection**: Implement CSRF tokens for form submissions
5. **Input Validation**: Add server-side validation for all fields
6. **Access Control**: Implement role-based access control
7. **Audit Logging**: Log all system access and modifications
8. **Regular Backups**: Implement automated database backups

## Sample Data

The database schema includes sample data for testing:
- 10 sample employees
- 2 sample supervisors (username: admin, password: supervisor123)
- 2 sample attendance issues

**Note**: Change default passwords before deploying to production!

## Customization

### Adding More Employees
```sql
INSERT INTO employees (first_name, last_name, employee_id, department, position, hire_date)
VALUES ('Jane', 'Doe', 'EMP011', 'Operations', 'Worker', '2024-01-15');
```

### Modifying Dropdown Options
Edit the respective step PHP files to add or modify dropdown options. Ensure the database ENUM fields match the options.

### Changing Styles
Modify `assets/css/style.css` to customize the appearance.

### Timezone Configuration
Update `config/config.php`:
```php
date_default_timezone_set('America/Los_Angeles'); // Your timezone
```

## Troubleshooting

### Database Connection Failed
- Verify MySQL/MariaDB is running
- Check database credentials in `config/config.php`
- Ensure the database exists and schema is imported

### White Screen / Error 500
- Check PHP error logs
- Enable error reporting in `config/config.php` (development only)
- Verify file permissions

### Session Data Not Persisting
- Check that sessions are enabled in PHP
- Verify session directory is writable
- Check session configuration in `php.ini`

### SQL Errors
- Verify database schema matches the application code
- Check that all tables were created successfully
- Ensure ENUM values match dropdown options

## Future Enhancements

Potential features for future versions:
- [ ] User authentication and login system
- [ ] Reporting and analytics dashboard
- [ ] Email notifications to HR
- [ ] Export functionality (PDF, CSV)
- [ ] Advanced search and filtering
- [ ] Bulk operations
- [ ] Mobile-responsive improvements
- [ ] API for integration with other systems
- [ ] Automated reminders for action completion dates
- [ ] Document attachments

## Support

For issues, questions, or contributions:
- Open an issue on GitHub
- Contact the development team
- Review the code comments for inline documentation

## License

This project is provided as-is for internal organizational use.

## Credits

Developed for comprehensive time and attendance issue tracking in compliance with employment law requirements including FMLA, ADA, and other protected leave regulations.

---

**Version**: 1.0.0
**Last Updated**: January 2026
