# Quick Start Guide

Get the Time and Attendance Tracker running in 3 simple steps!

## The Fastest Way to Test

### Prerequisites
- PHP 7.4+ installed
- MariaDB or MySQL installed

### 3-Step Setup

```bash
# Step 1: Run the automated setup script
./setup-local-dev.sh

# Step 2: Start the server
php -S localhost:8000

# Step 3: Open your browser
# Go to: http://localhost:8000
```

That's it! The application should now be running with sample data.

---

## What You Get

After setup, you'll have:

- ✓ A fully functional web application
- ✓ Database with 10 sample employees
- ✓ Sample attendance records for testing
- ✓ A 10-step guided workflow for documenting attendance issues

---

## First Time Using the App?

1. **Start a new report** - Click "Start New Attendance Issue Report" on the home page

2. **Select an employee** - Choose from the dropdown (try "Smith, John")

3. **Follow the steps** - The application guides you through each step:
   - Date of occurrence
   - Type of absence
   - Category and reason
   - Employee explanation
   - How you were notified
   - Impact on operations
   - Protected leave indicators
   - Employee history and action
   - Final review

4. **Submit** - Review everything and submit!

---

## Testing Different Scenarios

### Test Protected Leave Detection

At Step 8, select "FMLA" or "ADA related" to see the HR notification warning.

### Test Edit Functionality

At Step 10 (Review), click "Edit" next to any section to modify information.

### View Employee History

When reporting on an employee with prior issues, Step 9 will show their history.

---

## Troubleshooting

**Setup script asks for password?**
- Enter your MySQL/MariaDB root password

**Port 8000 already in use?**
```bash
php -S localhost:8001  # Use a different port
```

**Database connection error?**
- Make sure MariaDB/MySQL is running: `sudo systemctl start mariadb`
- Check credentials in `config/config.php`

**Need more help?**
- See [LOCAL_DEVELOPMENT.md](LOCAL_DEVELOPMENT.md) for detailed setup instructions
- See [README.md](README.md) for complete documentation

---

## What's Next?

- Customize the application for your organization
- Add more employees via the database
- Review security settings for production deployment
- Set up proper web server (Apache/Nginx) for production

---

## Database Access

**Connection Details:**
- Database: `attendance_tracker`
- Username: `attendance_user`
- Password: `attendance_pass`

**Quick DB access:**
```bash
mariadb -u attendance_user -p attendance_tracker
```

**View all records:**
```sql
SELECT * FROM attendance_issues;
SELECT * FROM employees;
```

---

**Need to start over?**

Drop and recreate the database:
```bash
mariadb -u root -p -e "DROP DATABASE attendance_tracker;"
./setup-local-dev.sh
```

---

Enjoy testing your Time and Attendance Issue Tracker!
