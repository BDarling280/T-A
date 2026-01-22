<?php
/**
 * Utility Functions
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a page
 */
function redirect($page) {
    header("Location: " . $page);
    exit;
}

/**
 * Get day of week from date
 */
function getDayOfWeek($date) {
    return date('l', strtotime($date));
}

/**
 * Format date for display
 */
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

/**
 * Format time for display
 */
function formatTime($time) {
    return date('g:i A', strtotime($time));
}

/**
 * Calculate time elapsed between scheduled work and notification
 */
function calculateTimeElapsed($scheduledTime, $notificationDate, $notificationTime) {
    $scheduled = strtotime($scheduledTime);
    $notification = strtotime($notificationDate . ' ' . $notificationTime);

    $diff = $notification - $scheduled;

    if ($diff < 0) {
        $diff = abs($diff);
        $hours = floor($diff / 3600);
        $minutes = floor(($diff % 3600) / 60);
        return sprintf("%d hours %d minutes before scheduled start", $hours, $minutes);
    } else {
        $hours = floor($diff / 3600);
        $minutes = floor(($diff % 3600) / 60);
        return sprintf("%d hours %d minutes after scheduled start", $hours, $minutes);
    }
}

/**
 * Get all active employees
 */
function getAllEmployees() {
    $db = getDB();
    $stmt = $db->query("SELECT id, first_name, last_name, employee_id, department, position
                        FROM employees
                        WHERE is_active = TRUE
                        ORDER BY last_name, first_name");
    return $stmt->fetchAll();
}

/**
 * Get employee by ID
 */
function getEmployeeById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Get attendance history for an employee
 */
function getEmployeeAttendanceHistory($employeeId, $limit = 10) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM attendance_issues
                          WHERE employee_id = ? AND submitted_at IS NOT NULL
                          ORDER BY occurrence_date DESC
                          LIMIT ?");
    $stmt->execute([$employeeId, $limit]);
    return $stmt->fetchAll();
}

/**
 * Insert new attendance issue
 */
function insertAttendanceIssue($data) {
    $db = getDB();

    $sql = "INSERT INTO attendance_issues (
        employee_id, supervisor_id, occurrence_date, occurrence_day_of_week,
        type_of_occurrence, work_hours_missed, category_of_absence, reason_given,
        employee_explanation, notification_method, notification_method_other,
        notification_timing, notification_date, notification_time, time_elapsed_description,
        impact_on_operations, impact_details,
        protected_leave_own_illness, protected_leave_ongoing_treatment,
        protected_leave_pregnancy, protected_leave_family_care,
        protected_leave_birth_adoption, protected_leave_mental_health,
        protected_leave_substance_abuse, protected_leave_disability,
        protected_leave_accommodation, protected_leave_military_deployment,
        protected_leave_none, hr_notified,
        supervisory_action, supervisory_action_other, action_completion_date,
        additional_supervisory_notes, submitted_at
    ) VALUES (
        :employee_id, :supervisor_id, :occurrence_date, :occurrence_day_of_week,
        :type_of_occurrence, :work_hours_missed, :category_of_absence, :reason_given,
        :employee_explanation, :notification_method, :notification_method_other,
        :notification_timing, :notification_date, :notification_time, :time_elapsed_description,
        :impact_on_operations, :impact_details,
        :protected_leave_own_illness, :protected_leave_ongoing_treatment,
        :protected_leave_pregnancy, :protected_leave_family_care,
        :protected_leave_birth_adoption, :protected_leave_mental_health,
        :protected_leave_substance_abuse, :protected_leave_disability,
        :protected_leave_accommodation, :protected_leave_military_deployment,
        :protected_leave_none, :hr_notified,
        :supervisory_action, :supervisory_action_other, :action_completion_date,
        :additional_supervisory_notes, NOW()
    )";

    $stmt = $db->prepare($sql);
    return $stmt->execute($data);
}

/**
 * Display error message
 */
function showError($message) {
    return '<div class="error-message">' . sanitize($message) . '</div>';
}

/**
 * Display success message
 */
function showSuccess($message) {
    return '<div class="success-message">' . sanitize($message) . '</div>';
}

/**
 * Get page URL for step
 */
function getStepUrl($step) {
    $pages = [
        1 => 'step1_employee.php',
        2 => 'step2_date.php',
        3 => 'step3_type.php',
        4 => 'step4_category.php',
        5 => 'step5_explanation.php',
        6 => 'step6_notification.php',
        7 => 'step7_impact.php',
        8 => 'step8_protected_leave.php',
        9 => 'step9_action.php',
        10 => 'step10_review.php'
    ];

    return $pages[$step] ?? 'step1_employee.php';
}
