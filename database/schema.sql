-- Time and Attendance Issue Tracking System Database Schema
-- MySQL/MariaDB

-- Create database
CREATE DATABASE IF NOT EXISTS attendance_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_tracker;

-- Employees table
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    employee_id VARCHAR(50) UNIQUE NOT NULL,
    department VARCHAR(100),
    position VARCHAR(100),
    hire_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_employee_id (employee_id),
    INDEX idx_active (is_active),
    INDEX idx_last_name (last_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Supervisors table (could be same as employees, but separate for clarity)
CREATE TABLE IF NOT EXISTS supervisors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Attendance issues table
CREATE TABLE IF NOT EXISTS attendance_issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    supervisor_id INT NOT NULL,

    -- Occurrence details
    occurrence_date DATE NOT NULL,
    occurrence_day_of_week VARCHAR(20) NOT NULL,
    type_of_occurrence ENUM(
        'Full-Day Absence',
        'Partial Absence',
        'Tardiness',
        'Early Departure',
        'Extended Lunch/Break'
    ) NOT NULL,
    work_hours_missed DECIMAL(5,2) NOT NULL,

    -- Category and reason
    category_of_absence ENUM(
        'Planned Absence',
        'Unplanned Absence',
        'Emergency'
    ) NOT NULL,
    reason_given ENUM(
        'Personal illness/sick',
        'Medical appointment',
        'Family member illness/care',
        'Child care issue',
        'Transportation problem',
        'Personal emergency',
        'Bereavement/death in family',
        'Weather/unsafe travel conditions',
        'Pre-approved vacation',
        'Pre-approved personal day',
        'No reason provided',
        'Other'
    ) NOT NULL,
    employee_explanation TEXT,

    -- Notification details
    notification_method ENUM(
        'Phone call to supervisor directly',
        'Phone call to office/coverage line',
        'Text message',
        'Email',
        'Message through coworker',
        'No notification provided (No Call/No Show)',
        'Other'
    ) NOT NULL,
    notification_method_other VARCHAR(255),
    notification_timing ENUM(
        'Before scheduled start time',
        'After scheduled start time',
        'During shift',
        'After shift ended',
        'Next business day',
        'No notification'
    ) NOT NULL,
    notification_date DATE,
    notification_time TIME,
    time_elapsed_description VARCHAR(255),

    -- Impact details
    impact_on_operations ENUM(
        'No impact - shift covered',
        'Minimal impact - work redistributed',
        'Moderate impact - some delays/rescheduling required',
        'Significant impact - consumer services disrupted',
        'Critical impact - safety or compliance concern'
    ) NOT NULL,
    impact_details TEXT,

    -- Protected leave indicators (stored as JSON or separate table)
    protected_leave_own_illness BOOLEAN DEFAULT FALSE,
    protected_leave_ongoing_treatment BOOLEAN DEFAULT FALSE,
    protected_leave_pregnancy BOOLEAN DEFAULT FALSE,
    protected_leave_family_care BOOLEAN DEFAULT FALSE,
    protected_leave_birth_adoption BOOLEAN DEFAULT FALSE,
    protected_leave_mental_health BOOLEAN DEFAULT FALSE,
    protected_leave_substance_abuse BOOLEAN DEFAULT FALSE,
    protected_leave_disability BOOLEAN DEFAULT FALSE,
    protected_leave_accommodation BOOLEAN DEFAULT FALSE,
    protected_leave_military_deployment BOOLEAN DEFAULT FALSE,
    protected_leave_none BOOLEAN DEFAULT FALSE,
    hr_notified BOOLEAN DEFAULT FALSE,

    -- Supervisory action
    supervisory_action ENUM(
        'No action - isolated incident, no pattern',
        'Informal verbal reminder - discussed expectations',
        'Documented conversation - attendance discussed in supervision',
        'Attendance Counseling Form',
        'Progressive discipline: Written Warning',
        'Progressive discipline: Final Written Warning',
        'Referred to HR',
        'Leave request form required to be submitted',
        'Medical documentation required to be submitted',
        'Other'
    ),
    supervisory_action_other VARCHAR(255),
    action_completion_date DATE,
    additional_supervisory_notes TEXT,

    -- Metadata
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    submitted_at TIMESTAMP NULL,

    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES supervisors(id) ON DELETE CASCADE,
    INDEX idx_occurrence_date (occurrence_date),
    INDEX idx_employee_id (employee_id),
    INDEX idx_supervisor_id (supervisor_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for testing
-- Insert sample employees
INSERT INTO employees (first_name, last_name, employee_id, department, position, hire_date, is_active) VALUES
('John', 'Smith', 'EMP001', 'Operations', 'Production Worker', '2020-03-15', TRUE),
('Sarah', 'Johnson', 'EMP002', 'Operations', 'Team Lead', '2019-06-01', TRUE),
('Michael', 'Williams', 'EMP003', 'Customer Service', 'Representative', '2021-01-10', TRUE),
('Emily', 'Brown', 'EMP004', 'Operations', 'Production Worker', '2021-08-22', TRUE),
('David', 'Jones', 'EMP005', 'Maintenance', 'Technician', '2018-11-05', TRUE),
('Jessica', 'Garcia', 'EMP006', 'Administration', 'Administrative Assistant', '2022-02-14', TRUE),
('Robert', 'Martinez', 'EMP007', 'Operations', 'Production Worker', '2020-09-30', TRUE),
('Jennifer', 'Rodriguez', 'EMP008', 'Customer Service', 'Representative', '2021-05-18', TRUE),
('William', 'Davis', 'EMP009', 'Operations', 'Production Worker', '2019-12-03', TRUE),
('Amanda', 'Miller', 'EMP010', 'Operations', 'Team Lead', '2018-07-20', TRUE);

-- Insert sample supervisor (password: supervisor123 - hashed with password_hash())
-- Note: In production, passwords should be properly hashed. This is a sample hash.
INSERT INTO supervisors (first_name, last_name, username, password_hash, email, is_active) VALUES
('Admin', 'User', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', TRUE),
('Jane', 'Supervisor', 'jsupervisor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'jane.supervisor@example.com', TRUE);

-- Insert some sample attendance issues for testing history display
INSERT INTO attendance_issues (
    employee_id, supervisor_id, occurrence_date, occurrence_day_of_week,
    type_of_occurrence, work_hours_missed, category_of_absence, reason_given,
    employee_explanation, notification_method, notification_timing,
    notification_date, notification_time, time_elapsed_description,
    impact_on_operations, impact_details,
    protected_leave_none, supervisory_action, action_completion_date,
    additional_supervisory_notes, submitted_at
) VALUES
(1, 1, '2026-01-15', 'Wednesday', 'Tardiness', 0.50, 'Unplanned Absence', 'Transportation problem',
 'Car would not start this morning, had to wait for jump start',
 'Phone call to supervisor directly', 'After scheduled start time',
 '2026-01-15', '08:15:00', '15 minutes after scheduled start',
 'Minimal impact - work redistributed', 'Other team members covered initial tasks',
 TRUE, 'Informal verbal reminder - discussed expectations', '2026-01-16',
 'First occurrence, discussed importance of timely notification and backup transportation plans',
 '2026-01-15 09:30:00'),

(1, 1, '2025-12-10', 'Tuesday', 'Full-Day Absence', 8.00, 'Unplanned Absence', 'Personal illness/sick',
 'Employee stated: "I have the flu and fever, cannot come in today"',
 'Phone call to supervisor directly', 'Before scheduled start time',
 '2025-12-10', '06:45:00', '1 hour 15 minutes before shift',
 'Moderate impact - some delays/rescheduling required', 'Had to reschedule production timeline',
 TRUE, 'No action - isolated incident, no pattern', '2025-12-10',
 'Employee provided timely notice, legitimate illness',
 '2025-12-10 16:00:00');
