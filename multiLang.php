<?php
session_start();

// Set default language if not set
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

$lang = $_SESSION['lang'];

// Load translations
$translations = include("translations.php");

// Get messages based on selected language
$messages = $translations[$lang] ?? $translations['en'];

// Return data as JSON if requested
if (isset($_GET['ajax'])) {
    echo json_encode($messages);
    exit;
}
?>
