<?php
/**
 * Step 8: Protected Leave Indicators
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(8);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step7_impact.php');
    } else {
        // Process checkbox selections
        $protectedLeaveData = [
            'protected_leave_own_illness' => isset($_POST['protected_leave_own_illness']) ? 1 : 0,
            'protected_leave_ongoing_treatment' => isset($_POST['protected_leave_ongoing_treatment']) ? 1 : 0,
            'protected_leave_pregnancy' => isset($_POST['protected_leave_pregnancy']) ? 1 : 0,
            'protected_leave_family_care' => isset($_POST['protected_leave_family_care']) ? 1 : 0,
            'protected_leave_birth_adoption' => isset($_POST['protected_leave_birth_adoption']) ? 1 : 0,
            'protected_leave_mental_health' => isset($_POST['protected_leave_mental_health']) ? 1 : 0,
            'protected_leave_substance_abuse' => isset($_POST['protected_leave_substance_abuse']) ? 1 : 0,
            'protected_leave_disability' => isset($_POST['protected_leave_disability']) ? 1 : 0,
            'protected_leave_accommodation' => isset($_POST['protected_leave_accommodation']) ? 1 : 0,
            'protected_leave_military_deployment' => isset($_POST['protected_leave_military_deployment']) ? 1 : 0,
            'protected_leave_none' => isset($_POST['protected_leave_none']) ? 1 : 0,
        ];

        // Check if any protected leave indicator is checked (except "none")
        $hasProtectedLeave = false;
        foreach ($protectedLeaveData as $key => $value) {
            if ($key !== 'protected_leave_none' && $value == 1) {
                $hasProtectedLeave = true;
                break;
            }
        }

        // Set HR notified flag if protected leave is indicated
        $protectedLeaveData['hr_notified'] = $hasProtectedLeave ? 1 : 0;

        saveFormData($protectedLeaveData);

        // If protected leave is indicated, show warning and stop here
        if ($hasProtectedLeave) {
            $showHRWarning = true;
        } else {
            goToNextStep();
            redirect('step9_action.php');
        }
    }
}

$showHRWarning = $showHRWarning ?? false;
?>

<h2>Protected Leave Indicators</h2>
<p class="subtitle">Select all reasons the employee indicated for this occurrence</p>

<div class="alert alert-warning">
    <strong>Important:</strong> If any protected leave indicator is selected (other than "None of the above"),
    you must notify HR immediately and take no further disciplinary action.
</div>

<?php if ($showHRWarning): ?>
    <div class="alert alert-danger">
        <h3 style="margin-bottom: 10px;">⚠️ HR NOTIFICATION REQUIRED</h3>
        <p><strong>You have indicated that this absence may be related to protected leave.</strong></p>
        <p>You must notify Human Resources immediately before taking any action on this attendance issue.</p>
        <p>Protected leave may include FMLA, ADA, pregnancy disability, or other legally protected absences.</p>
        <p>Click "Continue to Next Step" to proceed with documenting this issue, but remember to contact HR before any disciplinary action.</p>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="checkbox-group">
        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_own_illness" id="pl_own_illness" value="1"
                <?php echo getFormData('protected_leave_own_illness') ? 'checked' : ''; ?>>
            <label for="pl_own_illness">Own serious illness/medical condition</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_ongoing_treatment" id="pl_ongoing_treatment" value="1"
                <?php echo getFormData('protected_leave_ongoing_treatment') ? 'checked' : ''; ?>>
            <label for="pl_ongoing_treatment">Ongoing medical treatment</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_pregnancy" id="pl_pregnancy" value="1"
                <?php echo getFormData('protected_leave_pregnancy') ? 'checked' : ''; ?>>
            <label for="pl_pregnancy">Pregnancy or pregnancy-related issue</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_family_care" id="pl_family_care" value="1"
                <?php echo getFormData('protected_leave_family_care') ? 'checked' : ''; ?>>
            <label for="pl_family_care">Caring for sick family member</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_birth_adoption" id="pl_birth_adoption" value="1"
                <?php echo getFormData('protected_leave_birth_adoption') ? 'checked' : ''; ?>>
            <label for="pl_birth_adoption">Recent birth, adoption, or foster placement</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_mental_health" id="pl_mental_health" value="1"
                <?php echo getFormData('protected_leave_mental_health') ? 'checked' : ''; ?>>
            <label for="pl_mental_health">Mental health treatment</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_substance_abuse" id="pl_substance_abuse" value="1"
                <?php echo getFormData('protected_leave_substance_abuse') ? 'checked' : ''; ?>>
            <label for="pl_substance_abuse">Substance abuse treatment</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_disability" id="pl_disability" value="1"
                <?php echo getFormData('protected_leave_disability') ? 'checked' : ''; ?>>
            <label for="pl_disability">Disability or chronic condition</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_accommodation" id="pl_accommodation" value="1"
                <?php echo getFormData('protected_leave_accommodation') ? 'checked' : ''; ?>>
            <label for="pl_accommodation">Need for medical accommodation</label>
        </div>

        <div class="checkbox-item">
            <input type="checkbox" name="protected_leave_military_deployment" id="pl_military" value="1"
                <?php echo getFormData('protected_leave_military_deployment') ? 'checked' : ''; ?>>
            <label for="pl_military">Family member military deployment</label>
        </div>

        <div class="checkbox-item" style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e0e0e0;">
            <input type="checkbox" name="protected_leave_none" id="pl_none" value="1"
                <?php echo getFormData('protected_leave_none') ? 'checked' : ''; ?>>
            <label for="pl_none"><strong>None of the above</strong></label>
        </div>
    </div>

    <div class="button-group">
        <button type="submit" name="back" class="btn btn-secondary">Previous</button>
        <?php if ($showHRWarning): ?>
            <button type="button" class="btn btn-primary" onclick="window.location.href='step9_action.php';">
                Continue to Next Step (Remember to Contact HR)
            </button>
        <?php else: ?>
            <button type="submit" class="btn btn-primary">Next Step</button>
        <?php endif; ?>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
