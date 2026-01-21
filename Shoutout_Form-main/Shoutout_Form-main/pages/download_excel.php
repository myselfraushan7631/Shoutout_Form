<?php
session_start();
require 'db-config.php';

// Authentication check - make sure user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../index.php');
    exit;
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No ID specified");
}

$id = (int)$_GET['id'];

try {
    // Connect to database
    $pdo = new PDO(DSN, DB_USER, DB_PASS, PDO_OPTIONS);
    
    // Get shoutout record with the excel file path
    $stmt = $pdo->prepare("SELECT excel_path FROM shoutouts WHERE id = ?");
    $stmt->execute([$id]);
    $shoutout = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if shoutout exists and has an excel file
    if (!$shoutout || empty($shoutout['excel_path'])) {
        die("Error: No Excel file found for this shoutout");
    }
    
    // Get file path
    $filePath = $shoutout['excel_path'];
    
    // Check if file exists
    if (!file_exists($filePath)) {
        die("Error: File not found");
    }
    
    // Get file information
    $fileName = basename($filePath);
    $fileSize = filesize($filePath);
    
    // Set appropriate headers for file download
    header('Content-Description: File Transfer');
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Content-Length: ' . $fileSize);
    
    // Clear output buffer
    ob_clean();
    flush();
    
    // Read the file and output it to the browser
    readfile($filePath);
    
    // Log the download (optional)
    $stmt = $pdo->prepare("INSERT INTO download_logs (shoutout_id, file_type, downloaded_at) VALUES (?, 'excel', NOW())");
    $stmt->execute([$id]);
    
    exit;

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>