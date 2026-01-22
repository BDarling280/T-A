<?php
/**
 * Step 4: Category of Absence and Reason
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(4);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step3_type.php');
    } elseif (isset($_POST['category_of_absence']) && isset($_POST['reason_given'])) {
        $errors = [];

        $category = sanitize($_POST['category_of_absence']);
        $reason = sanitize($_POST['reason_given']);

        // Validation
        if (empty($category)) {
            $errors[] = "Please select the category of absence.";
        }
        if (empty($reason)) {
            $errors[] = "Please select the reason given by employee.";
        }

        if (empty($errors)) {
            saveFormData([
                'category_of_absence' => $category,
                'reason_given' => $reason
            ]);
            goToNextStep();
            redirect('step5_explanation.php');
        }
    }
}
?>

<h2>Category and Reason</h2>
<p class="subtitle">Categorize the absence and document the reason provided</p>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="category_of_absence" class="required">Category of Absence</label>
        <select name="category_of_absence" id="category_of_absence" required>
            <option value="">-- Select Category --</option>
            <option value="Planned Absence" <?php echo (getFormData('category_of_absence') == 'Planned Absence') ? 'selected' : ''; ?>>
                Planned Absence - Employee requested and received advance approval
            </option>
            <option value="Unplanned Absence" <?php echo (getFormData('category_of_absence') == 'Unplanned Absence') ? 'selected' : ''; ?>>
                Unplanned Absence - Employee did not provide advance notice
            </option>
            <option value="Emergency" <?php echo (getFormData('category_of_absence') == 'Emergency') ? 'selected' : ''; ?>>
                Emergency - Unforeseeable circumstance requiring immediate absence
            </option>
        </select>
    </div>

    <div class="form-group">
        <label for="reason_given" class="required">Reason Given by Employee</label>
        <select name="reason_given" id="reason_given" required>
            <option value="">-- Select Reason --</option>
            <option value="Personal illness/sick" <?php echo (getFormData('reason_given') == 'Personal illness/sick') ? 'selected' : ''; ?>>
                Personal illness/sick
            </option>
            <option value="Medical appointment" <?php echo (getFormData('reason_given') == 'Medical appointment') ? 'selected' : ''; ?>>
                Medical appointment
            </option>
            <option value="Family member illness/care" <?php echo (getFormData('reason_given') == 'Family member illness/care') ? 'selected' : ''; ?>>
                Family member illness/care
            </option>
            <option value="Child care issue" <?php echo (getFormData('reason_given') == 'Child care issue') ? 'selected' : ''; ?>>
                Child care issue
            </option>
            <option value="Transportation problem" <?php echo (getFormData('reason_given') == 'Transportation problem') ? 'selected' : ''; ?>>
                Transportation problem
            </option>
            <option value="Personal emergency" <?php echo (getFormData('reason_given') == 'Personal emergency') ? 'selected' : ''; ?>>
                Personal emergency
            </option>
            <option value="Bereavement/death in family" <?php echo (getFormData('reason_given') == 'Bereavement/death in family') ? 'selected' : ''; ?>>
                Bereavement/death in family
            </option>
            <option value="Weather/unsafe travel conditions" <?php echo (getFormData('reason_given') == 'Weather/unsafe travel conditions') ? 'selected' : ''; ?>>
                Weather/unsafe travel conditions
            </option>
            <option value="Pre-approved vacation" <?php echo (getFormData('reason_given') == 'Pre-approved vacation') ? 'selected' : ''; ?>>
                Pre-approved vacation
            </option>
            <option value="Pre-approved personal day" <?php echo (getFormData('reason_given') == 'Pre-approved personal day') ? 'selected' : ''; ?>>
                Pre-approved personal day
            </option>
            <option value="No reason provided" <?php echo (getFormData('reason_given') == 'No reason provided') ? 'selected' : ''; ?>>
                No reason provided
            </option>
            <option value="Other" <?php echo (getFormData('reason_given') == 'Other') ? 'selected' : ''; ?>>
                Other
            </option>
        </select>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" class="btn btn-primary">Next Step</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
