<?php
/**
 * Step 1: Employee Selection
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(1);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['employee_id']) && !empty($_POST['employee_id'])) {
        saveFormData(['employee_id' => sanitize($_POST['employee_id'])]);
        goToNextStep();
        redirect('step2_date.php');
    } else {
        $error = "Please select an employee.";
    }
}

// Get all active employees
$employees = getAllEmployees();
?>

<h2>Select Employee</h2>
<p class="subtitle">Choose the employee for this attendance issue report</p>

<?php if (isset($error)): ?>
    <div class="error-message"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="employee_id" class="required">Employee Name</label>
        <select name="employee_id" id="employee_id" required>
            <option value="">-- Select an Employee --</option>
            <?php foreach ($employees as $employee): ?>
                <option value="<?php echo $employee['id']; ?>"
                    <?php echo (getFormData('employee_id') == $employee['id']) ? 'selected' : ''; ?>>
                    <?php echo sanitize($employee['last_name'] . ', ' . $employee['first_name']); ?>
                    (<?php echo sanitize($employee['employee_id']); ?>)
                    - <?php echo sanitize($employee['department'] . ' - ' . $employee['position']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="small-text">Select the employee who has the attendance issue</p>
    </div>

    <div class="button-group">
        <button type="submit" class="btn btn-primary">Next Step</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
