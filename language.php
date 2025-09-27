<?php

/*
// Check if 'lang' parameter is set in URL
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang']; // Update session with selected language
}

// Redirect back to the homepage
header("Location: jwellery.html");
exit();


if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang']; // Store selected language
}

 //echo "Current Language: " . ($_SESSION['lang'] ?? 'Not Set'); // Debugging line
*/

session_start();

session_start(); // Start session

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang']; // Set the selected language
}

// Redirect back to the previous page (jwellery.html)
header("Location: jwellery.html");
exit();
?>

?>


