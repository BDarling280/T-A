<?php
/**
 * Step 6: Notification Details
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(6);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step5_explanation.php');
    } elseif (isset($_POST['notification_method'])) {
        $errors = [];

        $notificationMethod = sanitize($_POST['notification_method']);
        $notificationMethodOther = sanitize($_POST['notification_method_other'] ?? '');
        $notificationTiming = sanitize($_POST['notification_timing']);
        $notificationDate = sanitize($_POST['notification_date'] ?? '');
        $notificationTime = sanitize($_POST['notification_time'] ?? '');
        $timeElapsed = sanitize($_POST['time_elapsed_description'] ?? '');

        // Validation
        if (empty($notificationMethod)) {
            $errors[] = "Please select how the supervisor was notified.";
        }
        if ($notificationMethod === 'Other' && empty($notificationMethodOther)) {
            $errors[] = "Please describe the notification method.";
        }
        if (empty($notificationTiming)) {
            $errors[] = "Please select when the supervisor was notified.";
        }

        if (empty($errors)) {
            saveFormData([
                'notification_method' => $notificationMethod,
                'notification_method_other' => $notificationMethodOther,
                'notification_timing' => $notificationTiming,
                'notification_date' => $notificationDate,
                'notification_time' => $notificationTime,
                'time_elapsed_description' => $timeElapsed
            ]);
            goToNextStep();
            redirect('step7_impact.php');
        }
    }
}
?>

<h2>Notification Details</h2>
<p class="subtitle">Document how and when the supervisor was notified</p>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="" id="notificationForm">
    <div class="form-group">
        <label for="notification_method" class="required">How was supervisor notified?</label>
        <select name="notification_method" id="notification_method" required onchange="toggleOtherField()">
            <option value="">-- Select Method --</option>
            <option value="Phone call to supervisor directly" <?php echo (getFormData('notification_method') == 'Phone call to supervisor directly') ? 'selected' : ''; ?>>
                Phone call to supervisor directly
            </option>
            <option value="Phone call to office/coverage line" <?php echo (getFormData('notification_method') == 'Phone call to office/coverage line') ? 'selected' : ''; ?>>
                Phone call to office/coverage line
            </option>
            <option value="Text message" <?php echo (getFormData('notification_method') == 'Text message') ? 'selected' : ''; ?>>
                Text message
            </option>
            <option value="Email" <?php echo (getFormData('notification_method') == 'Email') ? 'selected' : ''; ?>>
                Email
            </option>
            <option value="Message through coworker" <?php echo (getFormData('notification_method') == 'Message through coworker') ? 'selected' : ''; ?>>
                Message through coworker
            </option>
            <option value="No notification provided (No Call/No Show)" <?php echo (getFormData('notification_method') == 'No notification provided (No Call/No Show)') ? 'selected' : ''; ?>>
                No notification provided (No Call/No Show)
            </option>
            <option value="Other" <?php echo (getFormData('notification_method') == 'Other') ? 'selected' : ''; ?>>
                Other
            </option>
        </select>
    </div>

    <div class="form-group" id="otherMethodDiv" style="display: none;">
        <label for="notification_method_other">Describe how you were notified</label>
        <input type="text" name="notification_method_other" id="notification_method_other"
               value="<?php echo getFormData('notification_method_other') ?? ''; ?>">
    </div>

    <div class="form-group">
        <label for="notification_timing" class="required">When was supervisor notified?</label>
        <select name="notification_timing" id="notification_timing" required>
            <option value="">-- Select Timing --</option>
            <option value="Before scheduled start time" <?php echo (getFormData('notification_timing') == 'Before scheduled start time') ? 'selected' : ''; ?>>
                Before scheduled start time
            </option>
            <option value="After scheduled start time" <?php echo (getFormData('notification_timing') == 'After scheduled start time') ? 'selected' : ''; ?>>
                After scheduled start time
            </option>
            <option value="During shift" <?php echo (getFormData('notification_timing') == 'During shift') ? 'selected' : ''; ?>>
                During shift
            </option>
            <option value="After shift ended" <?php echo (getFormData('notification_timing') == 'After shift ended') ? 'selected' : ''; ?>>
                After shift ended
            </option>
            <option value="Next business day" <?php echo (getFormData('notification_timing') == 'Next business day') ? 'selected' : ''; ?>>
                Next business day
            </option>
            <option value="No notification" <?php echo (getFormData('notification_timing') == 'No notification') ? 'selected' : ''; ?>>
                No notification
            </option>
        </select>
    </div>

    <div class="form-group">
        <label for="notification_date">Date of notification</label>
        <input type="date" name="notification_date" id="notification_date"
               value="<?php echo getFormData('notification_date') ?? ''; ?>">
        <p class="small-text">Enter the date when you were notified (if known)</p>
    </div>

    <div class="form-group">
        <label for="notification_time">Time of notification</label>
        <input type="time" name="notification_time" id="notification_time"
               value="<?php echo getFormData('notification_time') ?? ''; ?>">
        <p class="small-text">Enter the time when you were notified (if known)</p>
    </div>

    <div class="form-group">
        <label for="time_elapsed_description">Time elapsed between scheduled work and notification</label>
        <input type="text" name="time_elapsed_description" id="time_elapsed_description"
               value="<?php echo getFormData('time_elapsed_description') ?? ''; ?>"
               placeholder="e.g., 2 hours after scheduled start">
        <p class="small-text">Describe how much time passed between when work was scheduled and when you were notified</p>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" class="btn btn-primary">Next Step</button>
    </div>
</form>

<script>
function toggleOtherField() {
    var select = document.getElementById('notification_method');
    var otherDiv = document.getElementById('otherMethodDiv');
    var otherInput = document.getElementById('notification_method_other');

    if (select.value === 'Other') {
        otherDiv.style.display = 'block';
        otherInput.required = true;
    } else {
        otherDiv.style.display = 'none';
        otherInput.required = false;
    }
}

// Call on page load to show/hide based on saved value
window.onload = function() {
    toggleOtherField();
};
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
