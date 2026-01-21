<?php
// Start the session
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../index.php");
    exit();
}

// Include database configuration
require 'db-config.php';

// Check if IDs are provided in POST request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['selected_ids']) && !empty($_POST['selected_ids'])) {
    
    try {
        // Create database connection using PDO
        $pdo = new PDO(DSN, DB_USER, DB_PASS, PDO_OPTIONS);

        // Get the selected IDs
        $selectedIds = $_POST['selected_ids'];
        
        // Count how many items will be deleted
        $deleteCount = count($selectedIds);
        
        // Create placeholders for the SQL query
        $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
        
        // First, get the photo paths to delete the files if they exist
        $stmt = $pdo->prepare("SELECT id, photo_path FROM shoutouts WHERE id IN ($placeholders)");
        $stmt->execute($selectedIds);
        $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Delete photo files if they exist
        foreach ($photos as $photo) {
            if (!empty($photo['photo_path']) && file_exists($photo['photo_path'])) {
                unlink($photo['photo_path']); // Delete the photo file
            }
        }
        
        // Delete the selected records
        $deleteStmt = $pdo->prepare("DELETE FROM shoutouts WHERE id IN ($placeholders)");
        $deleteStmt->execute($selectedIds);
        
        // Check if deletion was successful
        if ($deleteStmt->rowCount() > 0) {
            // Redirect back to admin page with success message
            header("Location: admin.php?deleted=1&count=" . $deleteCount);
            exit();
        } else {
            // Redirect with error if no rows were affected
            header("Location: admin.php?error=delete_failed");
            exit();
        }
        
    } catch (PDOException $e) {
        // Handle database errors
        die("Database error: " . $e->getMessage());
    }
    
} else {
    // If no IDs were selected, redirect back with error
    header("Location: admin.php?error=no_selection");
    exit();
}
?>