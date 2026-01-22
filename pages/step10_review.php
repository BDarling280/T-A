<?php
/**
 * Step 10: Review and Submit
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(10);

// Get all form data
$formData = getFormData();

// Get employee information
$employee = getEmployeeById($formData['employee_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step9_action.php');
    } elseif (isset($_POST['edit_step'])) {
        // Allow user to go back to specific step to edit
        $stepToEdit = (int)$_POST['edit_step'];
        setCurrentStep($stepToEdit);
        redirect(getStepUrl($stepToEdit));
    } elseif (isset($_POST['submit'])) {
        // Prepare data for database insertion
        // Set supervisor ID (in a real application, this would come from login)
        $supervisorId = 1; // Default to first supervisor for demo purposes

        $dbData = [
            'employee_id' => $formData['employee_id'],
            'supervisor_id' => $supervisorId,
            'occurrence_date' => $formData['occurrence_date'],
            'occurrence_day_of_week' => $formData['occurrence_day_of_week'],
            'type_of_occurrence' => $formData['type_of_occurrence'],
            'work_hours_missed' => $formData['work_hours_missed'],
            'category_of_absence' => $formData['category_of_absence'],
            'reason_given' => $formData['reason_given'],
            'employee_explanation' => $formData['employee_explanation'],
            'notification_method' => $formData['notification_method'],
            'notification_method_other' => $formData['notification_method_other'] ?? null,
            'notification_timing' => $formData['notification_timing'],
            'notification_date' => $formData['notification_date'] ?? null,
            'notification_time' => $formData['notification_time'] ?? null,
            'time_elapsed_description' => $formData['time_elapsed_description'] ?? null,
            'impact_on_operations' => $formData['impact_on_operations'],
            'impact_details' => $formData['impact_details'] ?? null,
            'protected_leave_own_illness' => $formData['protected_leave_own_illness'] ?? 0,
            'protected_leave_ongoing_treatment' => $formData['protected_leave_ongoing_treatment'] ?? 0,
            'protected_leave_pregnancy' => $formData['protected_leave_pregnancy'] ?? 0,
            'protected_leave_family_care' => $formData['protected_leave_family_care'] ?? 0,
            'protected_leave_birth_adoption' => $formData['protected_leave_birth_adoption'] ?? 0,
            'protected_leave_mental_health' => $formData['protected_leave_mental_health'] ?? 0,
            'protected_leave_substance_abuse' => $formData['protected_leave_substance_abuse'] ?? 0,
            'protected_leave_disability' => $formData['protected_leave_disability'] ?? 0,
            'protected_leave_accommodation' => $formData['protected_leave_accommodation'] ?? 0,
            'protected_leave_military_deployment' => $formData['protected_leave_military_deployment'] ?? 0,
            'protected_leave_none' => $formData['protected_leave_none'] ?? 0,
            'hr_notified' => $formData['hr_notified'] ?? 0,
            'supervisory_action' => $formData['supervisory_action'],
            'supervisory_action_other' => $formData['supervisory_action_other'] ?? null,
            'action_completion_date' => $formData['action_completion_date'] ?? null,
            'additional_supervisory_notes' => $formData['additional_supervisory_notes'] ?? null
        ];

        // Insert into database
        try {
            if (insertAttendanceIssue($dbData)) {
                // Clear form session
                clearFormSession();
                // Redirect to success page
                redirect('success.php?id=' . $employee['id']);
            } else {
                $error = "Failed to submit attendance issue. Please try again.";
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Get protected leave indicators
$protectedLeaveIndicators = [];
if ($formData['protected_leave_own_illness'] ?? 0) $protectedLeaveIndicators[] = "Own serious illness/medical condition";
if ($formData['protected_leave_ongoing_treatment'] ?? 0) $protectedLeaveIndicators[] = "Ongoing medical treatment";
if ($formData['protected_leave_pregnancy'] ?? 0) $protectedLeaveIndicators[] = "Pregnancy or pregnancy-related issue";
if ($formData['protected_leave_family_care'] ?? 0) $protectedLeaveIndicators[] = "Caring for sick family member";
if ($formData['protected_leave_birth_adoption'] ?? 0) $protectedLeaveIndicators[] = "Recent birth, adoption, or foster placement";
if ($formData['protected_leave_mental_health'] ?? 0) $protectedLeaveIndicators[] = "Mental health treatment";
if ($formData['protected_leave_substance_abuse'] ?? 0) $protectedLeaveIndicators[] = "Substance abuse treatment";
if ($formData['protected_leave_disability'] ?? 0) $protectedLeaveIndicators[] = "Disability or chronic condition";
if ($formData['protected_leave_accommodation'] ?? 0) $protectedLeaveIndicators[] = "Need for medical accommodation";
if ($formData['protected_leave_military_deployment'] ?? 0) $protectedLeaveIndicators[] = "Family member military deployment";
if ($formData['protected_leave_none'] ?? 0) $protectedLeaveIndicators[] = "None of the above";
?>

<h2>Review and Submit</h2>
<p class="subtitle">Please review all information before submitting</p>

<?php if (isset($error)): ?>
    <div class="error-message"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($formData['hr_notified'] ?? 0): ?>
    <div class="alert alert-danger">
        <strong>⚠️ REMINDER: HR Notification Required</strong><br>
        This case has been flagged for HR review due to protected leave indicators.
    </div>
<?php endif; ?>

<!-- Employee Information -->
<div class="review-section">
    <h3>Employee Information</h3>
    <div class="review-item">
        <div class="review-label">Employee Name:</div>
        <div class="review-value"><?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?></div>
    </div>
    <div class="review-item">
        <div class="review-label">Employee ID:</div>
        <div class="review-value"><?php echo sanitize($employee['employee_id']); ?></div>
    </div>
    <div class="review-item">
        <div class="review-label">Department:</div>
        <div class="review-value"><?php echo sanitize($employee['department']); ?></div>
    </div>
    <div class="review-item">
        <div class="review-label">Position:</div>
        <div class="review-value"><?php echo sanitize($employee['position']); ?></div>
    </div>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="1" class="btn btn-secondary" style="margin-top: 10px;">Edit</button>
    </form>
</div>

<!-- Occurrence Details -->
<div class="review-section">
    <h3>Occurrence Details</h3>
    <div class="review-item">
        <div class="review-label">Date of Occurrence:</div>
        <div class="review-value"><?php echo formatDate($formData['occurrence_date']); ?> (<?php echo $formData['occurrence_day_of_week']; ?>)</div>
    </div>
    <div class="review-item">
        <div class="review-label">Type of Occurrence:</div>
        <div class="review-value"><?php echo sanitize($formData['type_of_occurrence']); ?></div>
    </div>
    <div class="review-item">
        <div class="review-label">Work Hours Missed:</div>
        <div class="review-value"><?php echo sanitize($formData['work_hours_missed']); ?> hours</div>
    </div>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="2" class="btn btn-secondary" style="margin-top: 10px; margin-right: 5px;">Edit Date</button>
        <button type="submit" name="edit_step" value="3" class="btn btn-secondary" style="margin-top: 10px;">Edit Type</button>
    </form>
</div>

<!-- Category and Reason -->
<div class="review-section">
    <h3>Category and Reason</h3>
    <div class="review-item">
        <div class="review-label">Category of Absence:</div>
        <div class="review-value"><?php echo sanitize($formData['category_of_absence']); ?></div>
    </div>
    <div class="review-item">
        <div class="review-label">Reason Given:</div>
        <div class="review-value"><?php echo sanitize($formData['reason_given']); ?></div>
    </div>
    <div class="review-item">
        <div class="review-label">Employee Explanation:</div>
        <div class="review-value"><?php echo nl2br(sanitize($formData['employee_explanation'])); ?></div>
    </div>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="4" class="btn btn-secondary" style="margin-top: 10px; margin-right: 5px;">Edit Category</button>
        <button type="submit" name="edit_step" value="5" class="btn btn-secondary" style="margin-top: 10px;">Edit Explanation</button>
    </form>
</div>

<!-- Notification Details -->
<div class="review-section">
    <h3>Notification Details</h3>
    <div class="review-item">
        <div class="review-label">Notification Method:</div>
        <div class="review-value">
            <?php echo sanitize($formData['notification_method']); ?>
            <?php if ($formData['notification_method'] === 'Other' && !empty($formData['notification_method_other'])): ?>
                (<?php echo sanitize($formData['notification_method_other']); ?>)
            <?php endif; ?>
        </div>
    </div>
    <div class="review-item">
        <div class="review-label">Notification Timing:</div>
        <div class="review-value"><?php echo sanitize($formData['notification_timing']); ?></div>
    </div>
    <?php if (!empty($formData['notification_date'])): ?>
    <div class="review-item">
        <div class="review-label">Notification Date:</div>
        <div class="review-value"><?php echo formatDate($formData['notification_date']); ?></div>
    </div>
    <?php endif; ?>
    <?php if (!empty($formData['notification_time'])): ?>
    <div class="review-item">
        <div class="review-label">Notification Time:</div>
        <div class="review-value"><?php echo formatTime($formData['notification_time']); ?></div>
    </div>
    <?php endif; ?>
    <?php if (!empty($formData['time_elapsed_description'])): ?>
    <div class="review-item">
        <div class="review-label">Time Elapsed:</div>
        <div class="review-value"><?php echo sanitize($formData['time_elapsed_description']); ?></div>
    </div>
    <?php endif; ?>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="6" class="btn btn-secondary" style="margin-top: 10px;">Edit</button>
    </form>
</div>

<!-- Impact on Operations -->
<div class="review-section">
    <h3>Impact on Operations</h3>
    <div class="review-item">
        <div class="review-label">Impact Level:</div>
        <div class="review-value"><?php echo sanitize($formData['impact_on_operations']); ?></div>
    </div>
    <?php if (!empty($formData['impact_details'])): ?>
    <div class="review-item">
        <div class="review-label">Impact Details:</div>
        <div class="review-value"><?php echo nl2br(sanitize($formData['impact_details'])); ?></div>
    </div>
    <?php endif; ?>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="7" class="btn btn-secondary" style="margin-top: 10px;">Edit</button>
    </form>
</div>

<!-- Protected Leave Indicators -->
<div class="review-section">
    <h3>Protected Leave Indicators</h3>
    <div class="review-item">
        <div class="review-label">Indicators:</div>
        <div class="review-value">
            <?php if (empty($protectedLeaveIndicators)): ?>
                None selected
            <?php else: ?>
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($protectedLeaveIndicators as $indicator): ?>
                        <li><?php echo sanitize($indicator); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="8" class="btn btn-secondary" style="margin-top: 10px;">Edit</button>
    </form>
</div>

<!-- Supervisory Action -->
<div class="review-section">
    <h3>Supervisory Action</h3>
    <div class="review-item">
        <div class="review-label">Action to be Taken:</div>
        <div class="review-value">
            <?php echo sanitize($formData['supervisory_action']); ?>
            <?php if ($formData['supervisory_action'] === 'Other' && !empty($formData['supervisory_action_other'])): ?>
                (<?php echo sanitize($formData['supervisory_action_other']); ?>)
            <?php endif; ?>
        </div>
    </div>
    <?php if (!empty($formData['action_completion_date'])): ?>
    <div class="review-item">
        <div class="review-label">Completion Date:</div>
        <div class="review-value"><?php echo formatDate($formData['action_completion_date']); ?></div>
    </div>
    <?php endif; ?>
    <?php if (!empty($formData['additional_supervisory_notes'])): ?>
    <div class="review-item">
        <div class="review-label">Additional Notes:</div>
        <div class="review-value"><?php echo nl2br(sanitize($formData['additional_supervisory_notes'])); ?></div>
    </div>
    <?php endif; ?>
    <form method="POST" style="display: inline;">
        <button type="submit" name="edit_step" value="9" class="btn btn-secondary" style="margin-top: 10px;">Edit</button>
    </form>
</div>

<div class="alert alert-info" style="margin-top: 30px;">
    <strong>Ready to Submit?</strong><br>
    Please review all information above. Once submitted, this attendance issue will be recorded in the system.
</div>

<form method="POST" action="">
    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" name="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to submit this attendance issue? This action cannot be undone.');">
            Submit Attendance Issue
        </button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
