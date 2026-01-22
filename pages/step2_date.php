<?php
/**
 * Step 2: Date of Occurrence with Confirmation
 */

require_once __DIR__ . '/../includes/header.php';

// Set current step
setCurrentStep(2);

// Initialize variables
$showConfirmation = false;
$dateEntered = getFormData('occurrence_date_temp');

// Handle date entry
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['occurrence_date']) && !empty($_POST['occurrence_date'])) {
        $date = sanitize($_POST['occurrence_date']);
        $dayOfWeek = getDayOfWeek($date);

        // Save to temporary field for confirmation
        saveFormData([
            'occurrence_date_temp' => $date,
            'occurrence_day_of_week' => $dayOfWeek
        ]);

        $showConfirmation = true;
        $dateEntered = $date;
    } elseif (isset($_POST['confirm_date'])) {
        // User confirmed the date
        if ($_POST['confirm_date'] === 'yes') {
            saveFormData([
                'occurrence_date' => getFormData('occurrence_date_temp')
            ]);
            goToNextStep();
            redirect('step3_type.php');
        } else {
            // User wants to change the date
            $showConfirmation = false;
            saveFormData([
                'occurrence_date_temp' => null,
                'occurrence_day_of_week' => null
            ]);
        }
    } elseif (isset($_POST['back'])) {
        goToPreviousStep();
        redirect('step1_employee.php');
    }
}
?>

<h2>Date of Occurrence</h2>
<p class="subtitle">Enter the date when the attendance issue occurred</p>

<?php if (!$showConfirmation): ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="occurrence_date" class="required">Date of Occurrence</label>
            <input type="date" name="occurrence_date" id="occurrence_date"
                   value="<?php echo $dateEntered ?? ''; ?>"
                   max="<?php echo date('Y-m-d'); ?>" required>
            <p class="small-text">Select the date when the attendance issue occurred</p>
        </div>

        <div class="button-group">
            <button type="submit" name="back" class="btn btn-secondary">Previous</button>
            <button type="submit" class="btn btn-primary">Check Date</button>
        </div>
    </form>
<?php else: ?>
    <?php
    $date = getFormData('occurrence_date_temp');
    $dayOfWeek = getFormData('occurrence_day_of_week');
    ?>

    <div class="date-confirmation">
        <h3>Please Confirm Date</h3>
        <div class="date-display"><?php echo formatDate($date); ?></div>
        <div class="day-display"><?php echo $dayOfWeek; ?></div>
        <p style="margin-top: 15px;">Is this the correct date for the attendance issue?</p>
    </div>

    <form method="POST" action="">
        <div class="button-group">
            <button type="submit" name="confirm_date" value="no" class="btn btn-secondary">
                No, Change Date
            </button>
            <button type="submit" name="confirm_date" value="yes" class="btn btn-primary">
                Yes, This is Correct
            </button>
        </div>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
