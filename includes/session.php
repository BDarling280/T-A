<?php
/**
 * Session Management
 */

require_once __DIR__ . '/../config/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

/**
 * Initialize a new attendance issue form session
 */
function initFormSession() {
    if (!isset($_SESSION['form_data'])) {
        $_SESSION['form_data'] = [];
    }
    if (!isset($_SESSION['current_step'])) {
        $_SESSION['current_step'] = 1;
    }
}

/**
 * Save form data to session
 */
function saveFormData($data) {
    if (!isset($_SESSION['form_data'])) {
        $_SESSION['form_data'] = [];
    }
    $_SESSION['form_data'] = array_merge($_SESSION['form_data'], $data);
}

/**
 * Get form data from session
 */
function getFormData($key = null) {
    if ($key === null) {
        return $_SESSION['form_data'] ?? [];
    }
    return $_SESSION['form_data'][$key] ?? null;
}

/**
 * Clear form session data
 */
function clearFormSession() {
    unset($_SESSION['form_data']);
    unset($_SESSION['current_step']);
}

/**
 * Get current step
 */
function getCurrentStep() {
    return $_SESSION['current_step'] ?? 1;
}

/**
 * Set current step
 */
function setCurrentStep($step) {
    $_SESSION['current_step'] = $step;
}

/**
 * Navigate to next step
 */
function goToNextStep() {
    $_SESSION['current_step'] = ($_SESSION['current_step'] ?? 1) + 1;
}

/**
 * Navigate to previous step
 */
function goToPreviousStep() {
    $_SESSION['current_step'] = max(1, ($_SESSION['current_step'] ?? 1) - 1);
}

/**
 * Check if user is authenticated (basic check - extend as needed)
 */
function isAuthenticated() {
    return isset($_SESSION['supervisor_id']) && $_SESSION['supervisor_id'] > 0;
}

/**
 * Get current supervisor ID
 */
function getCurrentSupervisorId() {
    return $_SESSION['supervisor_id'] ?? null;
}

/**
 * Set supervisor session
 */
function setSupervisorSession($supervisorId, $supervisorName) {
    $_SESSION['supervisor_id'] = $supervisorId;
    $_SESSION['supervisor_name'] = $supervisorName;
}
