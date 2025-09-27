<?php
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // If admin is still logged in, force logout first
    header("Location: logout.php?redirect=home");
    exit();
} else {
    // Safe to go to home page
    header("Location: jwellery.html");
    exit();
}
?>
