<?php
session_start();

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Default redirect location
$redirectPage = 'jwellery.html'; // fallback

// Check if a redirect query parameter is set
if (isset($_GET['redirect'])) {
    // Sanitize the redirect value
    $redirect = htmlspecialchars($_GET['redirect'], ENT_QUOTES, 'UTF-8');

    // Map allowed redirects
    $allowedRedirects = [
        'home' => 'jwellery.html',
        'login' => 'admin_login.php',
        // add more if needed
    ];

    // If valid redirect key exists, update $redirectPage
    if (array_key_exists($redirect, $allowedRedirects)) {
        $redirectPage = $allowedRedirects[$redirect];
    }
}

// Redirect to the appropriate page
header("Location: $redirectPage");
exit;
?>
