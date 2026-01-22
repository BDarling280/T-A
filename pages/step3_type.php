<?php
/**
 * Step 3: Type of Occurrence and Work Hours Missed
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(3);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step2_date.php');
    } elseif (isset($_POST['type_of_occurrence']) && isset($_POST['work_hours_missed'])) {
        $errors = [];

        $typeOfOccurrence = sanitize($_POST['type_of_occurrence']);
        $workHoursMissed = sanitize($_POST['work_hours_missed']);

        // Validation
        if (empty($typeOfOccurrence)) {
            $errors[] = "Please select the type of occurrence.";
        }
        if (empty($workHoursMissed) || $workHoursMissed < 0) {
            $errors[] = "Please enter valid work hours missed.";
        }

        if (empty($errors)) {
            saveFormData([
                'type_of_occurrence' => $typeOfOccurrence,
                'work_hours_missed' => $workHoursMissed
            ]);
            goToNextStep();
            redirect('step4_category.php');
        }
    }
}
?>

<h2>Type of Occurrence</h2>
<p class="subtitle">Select the type of attendance issue and hours missed</p>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="type_of_occurrence" class="required">Type of Occurrence</label>
        <select name="type_of_occurrence" id="type_of_occurrence" required>
            <option value="">-- Select Type --</option>
            <option value="Full-Day Absence" <?php echo (getFormData('type_of_occurrence') == 'Full-Day Absence') ? 'selected' : ''; ?>>
                Full-Day Absence - Employee did not report to work at all
            </option>
            <option value="Partial Absence" <?php echo (getFormData('type_of_occurrence') == 'Partial Absence') ? 'selected' : ''; ?>>
                Partial Absence - Employee missed part of scheduled shift
            </option>
            <option value="Tardiness" <?php echo (getFormData('type_of_occurrence') == 'Tardiness') ? 'selected' : ''; ?>>
                Tardiness - Employee arrived late but worked rest of shift
            </option>
            <option value="Early Departure" <?php echo (getFormData('type_of_occurrence') == 'Early Departure') ? 'selected' : ''; ?>>
                Early Departure - Employee left before end of scheduled shift
            </option>
            <option value="Extended Lunch/Break" <?php echo (getFormData('type_of_occurrence') == 'Extended Lunch/Break') ? 'selected' : ''; ?>>
                Extended Lunch/Break - Employee exceeded authorized break time
            </option>
        </select>
    </div>

    <div class="form-group">
        <label for="work_hours_missed" class="required">Work Hours Missed</label>
        <input type="number" name="work_hours_missed" id="work_hours_missed"
               step="0.25" min="0" max="24"
               value="<?php echo getFormData('work_hours_missed') ?? ''; ?>" required>
        <p class="small-text">Enter the number of work hours missed (e.g., 8 for full day, 0.5 for 30 minutes)</p>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" class="btn btn-primary">Next Step</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
