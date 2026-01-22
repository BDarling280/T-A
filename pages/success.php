<?php
/**
 * Success Page - Attendance Issue Submitted
 */

require_once __DIR__ . '/../includes/header.php';

// Get employee ID from query string
$employeeId = $_GET['id'] ?? null;
$employee = null;

if ($employeeId) {
    $employee = getEmployeeById($employeeId);
}
?>

<div style="text-align: center; padding: 40px 0;">
    <div style="font-size: 64px; color: #28a745; margin-bottom: 20px;">✓</div>
    <h2 style="color: #28a745;">Attendance Issue Submitted Successfully</h2>
</div>

<div class="alert alert-success">
    <strong>Thank you!</strong> The attendance issue has been recorded in the system.
    <?php if ($employee): ?>
    <br><br>
    <strong>Employee:</strong> <?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?>
    (<?php echo sanitize($employee['employee_id']); ?>)
    <?php endif; ?>
</div>

<div class="review-section">
    <h3>Next Steps</h3>
    <ul style="line-height: 2; margin-left: 20px;">
        <li>The attendance issue has been documented in the employee's record</li>
        <li>Complete any supervisory action items by the specified date</li>
        <li>If HR notification was required, contact HR as soon as possible</li>
        <li>Follow up with the employee according to your organization's policies</li>
    </ul>
</div>

<div class="button-group" style="margin-top: 30px;">
    <a href="step1_employee.php" class="btn btn-primary">Report Another Attendance Issue</a>
    <a href="../index.php" class="btn btn-secondary">Return to Home</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
