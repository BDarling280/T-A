<?php
/**
 * Step 9: History Display and Supervisory Action
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(9);

// Get employee ID and history
$employeeId = getFormData('employee_id');
$employee = getEmployeeById($employeeId);
$attendanceHistory = getEmployeeAttendanceHistory($employeeId, 10);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step8_protected_leave.php');
    } elseif (isset($_POST['supervisory_action'])) {
        $errors = [];

        $supervisoryAction = sanitize($_POST['supervisory_action']);
        $supervisoryActionOther = sanitize($_POST['supervisory_action_other'] ?? '');
        $actionCompletionDate = sanitize($_POST['action_completion_date'] ?? '');
        $additionalNotes = sanitize($_POST['additional_supervisory_notes'] ?? '');

        // Validation
        if (empty($supervisoryAction)) {
            $errors[] = "Please select a supervisory action.";
        }
        if ($supervisoryAction === 'Other' && empty($supervisoryActionOther)) {
            $errors[] = "Please describe the supervisory action.";
        }

        if (empty($errors)) {
            saveFormData([
                'supervisory_action' => $supervisoryAction,
                'supervisory_action_other' => $supervisoryActionOther,
                'action_completion_date' => $actionCompletionDate,
                'additional_supervisory_notes' => $additionalNotes
            ]);
            goToNextStep();
            redirect('step10_review.php');
        }
    }
}
?>

<h2>Employee History and Supervisory Action</h2>
<p class="subtitle">Review prior occurrences and select appropriate action</p>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="alert alert-info">
    <strong>Employee:</strong> <?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?>
    (<?php echo sanitize($employee['employee_id']); ?>)
</div>

<h3>Prior Attendance Occurrences</h3>
<div class="history-container">
    <?php if (empty($attendanceHistory)): ?>
        <div class="no-history">No prior attendance issues on record for this employee.</div>
    <?php else: ?>
        <?php foreach ($attendanceHistory as $history): ?>
            <div class="history-item">
                <h4><?php echo formatDate($history['occurrence_date']); ?> - <?php echo sanitize($history['type_of_occurrence']); ?></h4>

                <div class="history-detail">
                    <strong>Day:</strong>
                    <span><?php echo sanitize($history['occurrence_day_of_week']); ?></span>
                </div>

                <div class="history-detail">
                    <strong>Hours Missed:</strong>
                    <span><?php echo sanitize($history['work_hours_missed']); ?> hours</span>
                </div>

                <div class="history-detail">
                    <strong>Category:</strong>
                    <span><?php echo sanitize($history['category_of_absence']); ?></span>
                </div>

                <div class="history-detail">
                    <strong>Reason:</strong>
                    <span><?php echo sanitize($history['reason_given']); ?></span>
                </div>

                <div class="history-detail">
                    <strong>Notification:</strong>
                    <span><?php echo sanitize($history['notification_method']); ?> - <?php echo sanitize($history['notification_timing']); ?></span>
                </div>

                <div class="history-detail">
                    <strong>Impact:</strong>
                    <span><?php echo sanitize($history['impact_on_operations']); ?></span>
                </div>

                <div class="history-detail">
                    <strong>Action Taken:</strong>
                    <span><?php echo sanitize($history['supervisory_action'] ?? 'Not specified'); ?></span>
                </div>

                <?php if (!empty($history['additional_supervisory_notes'])): ?>
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #ddd;">
                        <strong>Notes:</strong>
                        <p style="margin-top: 5px;"><?php echo nl2br(sanitize($history['additional_supervisory_notes'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<form method="POST" action="" id="actionForm">
    <h3 style="margin-top: 30px;">Select Supervisory Action</h3>

    <div class="form-group">
        <label for="supervisory_action" class="required">Action to be taken</label>
        <select name="supervisory_action" id="supervisory_action" required onchange="toggleActionOther()">
            <option value="">-- Select Action --</option>
            <option value="No action - isolated incident, no pattern" <?php echo (getFormData('supervisory_action') == 'No action - isolated incident, no pattern') ? 'selected' : ''; ?>>
                No action - isolated incident, no pattern
            </option>
            <option value="Informal verbal reminder - discussed expectations" <?php echo (getFormData('supervisory_action') == 'Informal verbal reminder - discussed expectations') ? 'selected' : ''; ?>>
                Informal verbal reminder - discussed expectations
            </option>
            <option value="Documented conversation - attendance discussed in supervision" <?php echo (getFormData('supervisory_action') == 'Documented conversation - attendance discussed in supervision') ? 'selected' : ''; ?>>
                Documented conversation - attendance discussed in supervision
            </option>
            <option value="Attendance Counseling Form" <?php echo (getFormData('supervisory_action') == 'Attendance Counseling Form') ? 'selected' : ''; ?>>
                Attendance Counseling Form
            </option>
            <option value="Progressive discipline: Written Warning" <?php echo (getFormData('supervisory_action') == 'Progressive discipline: Written Warning') ? 'selected' : ''; ?>>
                Progressive discipline: Written Warning
            </option>
            <option value="Progressive discipline: Final Written Warning" <?php echo (getFormData('supervisory_action') == 'Progressive discipline: Final Written Warning') ? 'selected' : ''; ?>>
                Progressive discipline: Final Written Warning
            </option>
            <option value="Referred to HR" <?php echo (getFormData('supervisory_action') == 'Referred to HR') ? 'selected' : ''; ?>>
                Referred to HR
            </option>
            <option value="Leave request form required to be submitted" <?php echo (getFormData('supervisory_action') == 'Leave request form required to be submitted') ? 'selected' : ''; ?>>
                Leave request form required to be submitted
            </option>
            <option value="Medical documentation required to be submitted" <?php echo (getFormData('supervisory_action') == 'Medical documentation required to be submitted') ? 'selected' : ''; ?>>
                Medical documentation required to be submitted
            </option>
            <option value="Other" <?php echo (getFormData('supervisory_action') == 'Other') ? 'selected' : ''; ?>>
                Other
            </option>
        </select>
    </div>

    <div class="form-group" id="actionOtherDiv" style="display: none;">
        <label for="supervisory_action_other">Describe the action to be taken</label>
        <input type="text" name="supervisory_action_other" id="supervisory_action_other"
               value="<?php echo getFormData('supervisory_action_other') ?? ''; ?>">
    </div>

    <div class="form-group">
        <label for="action_completion_date">Date by which action will be completed</label>
        <input type="date" name="action_completion_date" id="action_completion_date"
               value="<?php echo getFormData('action_completion_date') ?? ''; ?>"
               min="<?php echo date('Y-m-d'); ?>">
        <p class="small-text">Select the date by which you will complete this action</p>
    </div>

    <div class="form-group">
        <label for="additional_supervisory_notes">Additional Supervisory Notes</label>
        <textarea name="additional_supervisory_notes" id="additional_supervisory_notes" rows="5"><?php echo getFormData('additional_supervisory_notes') ?? ''; ?></textarea>
        <p class="small-text">Include any relevant context, employee's demeanor, previous discussions, or other pertinent information</p>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" class="btn btn-primary">Review Submission</button>
    </div>
</form>

<script>
function toggleActionOther() {
    var select = document.getElementById('supervisory_action');
    var otherDiv = document.getElementById('actionOtherDiv');
    var otherInput = document.getElementById('supervisory_action_other');

    if (select.value === 'Other') {
        otherDiv.style.display = 'block';
        otherInput.required = true;
    } else {
        otherDiv.style.display = 'none';
        otherInput.required = false;
    }
}

// Call on page load
window.onload = function() {
    toggleActionOther();
};
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
