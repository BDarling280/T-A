<?php
/**
 * Step 5: Employee Explanation
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(5);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step4_category.php');
    } elseif (isset($_POST['employee_explanation'])) {
        $explanation = sanitize($_POST['employee_explanation']);

        saveFormData([
            'employee_explanation' => $explanation
        ]);
        goToNextStep();
        redirect('step6_notification.php');
    }
}
?>

<h2>Employee Explanation</h2>
<p class="subtitle">Document the employee's exact words as much as possible</p>

<div class="alert alert-info">
    <strong>Important:</strong> Record the employee's explanation in their own words.
    Use direct quotes when possible (e.g., "Employee stated: 'I had car trouble this morning'").
</div>

<form method="POST" action="">
    <div class="form-group">
        <label for="employee_explanation" class="required">Employee's Explanation</label>
        <textarea name="employee_explanation" id="employee_explanation" rows="6" required><?php echo getFormData('employee_explanation') ?? ''; ?></textarea>
        <p class="small-text">Document what the employee said about the absence. Include direct quotes when possible.</p>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" class="btn btn-primary">Next Step</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
