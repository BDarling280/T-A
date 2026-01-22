<?php
/**
 * Step 7: Impact on Operations
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(7);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step6_notification.php');
    } elseif (isset($_POST['impact_on_operations'])) {
        $errors = [];

        $impact = sanitize($_POST['impact_on_operations']);
        $impactDetails = sanitize($_POST['impact_details'] ?? '');

        // Validation
        if (empty($impact)) {
            $errors[] = "Please select the impact on operations.";
        }

        if (empty($errors)) {
            saveFormData([
                'impact_on_operations' => $impact,
                'impact_details' => $impactDetails
            ]);
            goToNextStep();
            redirect('step8_protected_leave.php');
        }
    }
}
?>

<h2>Impact on Operations</h2>
<p class="subtitle">Assess the impact this absence had on operations</p>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="impact_on_operations" class="required">Impact on Operations</label>
        <select name="impact_on_operations" id="impact_on_operations" required>
            <option value="">-- Select Impact Level --</option>
            <option value="No impact - shift covered" <?php echo (getFormData('impact_on_operations') == 'No impact - shift covered') ? 'selected' : ''; ?>>
                No impact - shift covered
            </option>
            <option value="Minimal impact - work redistributed" <?php echo (getFormData('impact_on_operations') == 'Minimal impact - work redistributed') ? 'selected' : ''; ?>>
                Minimal impact - work redistributed
            </option>
            <option value="Moderate impact - some delays/rescheduling required" <?php echo (getFormData('impact_on_operations') == 'Moderate impact - some delays/rescheduling required') ? 'selected' : ''; ?>>
                Moderate impact - some delays/rescheduling required
            </option>
            <option value="Significant impact - consumer services disrupted" <?php echo (getFormData('impact_on_operations') == 'Significant impact - consumer services disrupted') ? 'selected' : ''; ?>>
                Significant impact - consumer services disrupted
            </option>
            <option value="Critical impact - safety or compliance concern" <?php echo (getFormData('impact_on_operations') == 'Critical impact - safety or compliance concern') ? 'selected' : ''; ?>>
                Critical impact - safety or compliance concern
            </option>
        </select>
    </div>

    <div class="form-group">
        <label for="impact_details">Details of the Impact</label>
        <textarea name="impact_details" id="impact_details" rows="5"><?php echo getFormData('impact_details') ?? ''; ?></textarea>
        <p class="small-text">Describe the specific impact this absence had on operations, services, or other staff</p>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <button type="submit" class="btn btn-primary">Next Step</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
