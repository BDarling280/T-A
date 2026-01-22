<?php
/**
 * Home Page - Time and Attendance Issue Tracker
 */

require_once __DIR__ . '/includes/header.php';

// Reset session for new form
clearFormSession();
?>

<div style="text-align: center; padding: 20px 0;">
    <h2>Welcome to the Time and Attendance Issue Tracker</h2>
    <p class="subtitle" style="font-size: 16px;">
        A comprehensive system for documenting and managing employee attendance issues
    </p>
</div>

<div class="alert alert-info">
    <strong>About This System</strong><br>
    This tool guides supervisors through a step-by-step process to document attendance issues,
    including absences, tardiness, early departures, and extended breaks. The system ensures
    proper documentation, compliance with protected leave requirements, and appropriate
    supervisory actions.
</div>

<div class="review-section">
    <h3>What This System Does</h3>
    <ul style="line-height: 2; margin-left: 20px;">
        <li>Documents all types of attendance occurrences (absences, tardiness, early departures, etc.)</li>
        <li>Captures detailed information about notification timing and methods</li>
        <li>Assesses impact on operations and service delivery</li>
        <li>Identifies protected leave situations and triggers HR notification</li>
        <li>Displays employee attendance history for informed decision-making</li>
        <li>Guides supervisors to appropriate corrective actions</li>
        <li>Creates a permanent, searchable record for future reference</li>
    </ul>
</div>

<div class="review-section">
    <h3>Before You Begin</h3>
    <ul style="line-height: 2; margin-left: 20px;">
        <li>Have all relevant information about the attendance issue ready</li>
        <li>Know the date and time of the occurrence</li>
        <li>Have details about how and when you were notified</li>
        <li>Be prepared to document the employee's explanation</li>
        <li>Consider the impact on operations and services</li>
        <li>Review the employee's attendance history if available</li>
    </ul>
</div>

<div class="alert alert-warning">
    <strong>Important Reminders:</strong>
    <ul style="margin: 10px 0 0 20px;">
        <li>Document the employee's explanation using their exact words when possible</li>
        <li>Be alert for protected leave indicators that require HR notification</li>
        <li>Consider the full context and employee history when selecting actions</li>
        <li>Complete all required fields accurately and thoroughly</li>
    </ul>
</div>

<div class="button-group" style="margin-top: 40px; justify-content: center;">
    <a href="pages/step1_employee.php" class="btn btn-primary" style="font-size: 18px; padding: 15px 40px;">
        Start New Attendance Issue Report
    </a>
</div>

<div style="margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
    <h3>System Features</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
        <div>
            <strong>📋 Step-by-Step Guidance</strong>
            <p style="margin: 10px 0; font-size: 14px; color: #666;">
                10 clear steps ensure nothing is missed
            </p>
        </div>
        <div>
            <strong>📅 Date Verification</strong>
            <p style="margin: 10px 0; font-size: 14px; color: #666;">
                Confirm occurrence date with day of week
            </p>
        </div>
        <div>
            <strong>🔍 History Display</strong>
            <p style="margin: 10px 0; font-size: 14px; color: #666;">
                View employee's prior attendance issues
            </p>
        </div>
        <div>
            <strong>⚖️ Protected Leave Detection</strong>
            <p style="margin: 10px 0; font-size: 14px; color: #666;">
                Automatic HR notification for protected situations
            </p>
        </div>
        <div>
            <strong>✅ Review Before Submit</strong>
            <p style="margin: 10px 0; font-size: 14px; color: #666;">
                Complete review with edit options
            </p>
        </div>
        <div>
            <strong>💾 Permanent Records</strong>
            <p style="margin: 10px 0; font-size: 14px; color: #666;">
                All data securely stored in database
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
