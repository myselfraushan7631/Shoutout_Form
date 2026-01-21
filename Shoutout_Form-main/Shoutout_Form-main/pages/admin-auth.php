<?php
session_start();

// Define the correct password (in a real app, this would be hashed and stored in a database)
define('ADMIN_PASSWORD', 'admin123');

// Check if this is a POST request with password data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        // Set session variable to indicate user is logged in
        $_SESSION['admin_logged_in'] = true;
        
        // Redirect to admin page
        header('Location: admin.php');
        exit;
    } else {
        // Password is incorrect - redirect back with error flag
        header('Location: index.html?error=1');
        exit;
    }
}

// If accessed directly without POST, redirect to index
header('Location: index.html');
exit;
?>