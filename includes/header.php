<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';

// Initialize form session
initFormSession();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo APP_NAME; ?></h1>
            <?php if (getCurrentStep() > 0 && getCurrentStep() <= 10): ?>
            <div class="progress-bar">
                <div class="progress" style="width: <?php echo (getCurrentStep() / 10 * 100); ?>%"></div>
            </div>
            <p class="step-indicator">Step <?php echo getCurrentStep(); ?> of 10</p>
            <?php endif; ?>
        </header>
        <main>
