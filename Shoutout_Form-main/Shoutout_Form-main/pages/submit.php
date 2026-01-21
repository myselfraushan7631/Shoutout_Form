<?php

header('Content-Type: application/json');

// Manual includes for PHPMailer
require 'PHPMailer-6.9.3/src/Exception.php';
require 'PHPMailer-6.9.3/src/PHPMailer.php';
require 'PHPMailer-6.9.3/src/SMTP.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'shoutout_db');
define('DB_USER', 'shoutout'); //shoutout
define('DB_PASS', '#VDart@12509'); //#VDart@12509
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Email configuration 
define('ADMIN_EMAIL', 'corpcomm@vdartinc.com');
define('SENDER_EMAIL', 'shoutout@vdartinc.com');
define('SENDER_NAME', 'VDart Shoutout System');

// Create upload directory if not exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    exit(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate required fields - added 'subject' to required fields
        $required = ['senderName', 'senderEmail', 'recipientName', 'recipientEmail', 'subject', 'message'];
        $errors = [];
        
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $errors[] = "Missing required field: $field";
            }
        }

        // Modified: Validate email formats for multiple emails
        $emails = [
            'senderEmail' => $_POST['senderEmail'] ?? '',
            'recipientEmail' => $_POST['recipientEmail'] ?? '',
            'ccEmail' => $_POST['ccEmail'] ?? ''
        ];

        foreach ($emails as $field => $value) {
            if ($field !== 'ccEmail' && empty($value)) {
                $errors[] = "$field is required";
            } elseif (!empty($value)) {
                // Split by semicolon and validate each email
                $emailList = array_map('trim', explode(';', $value));
                foreach ($emailList as $email) {
                    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Invalid email format: $email in $field";
                    }
                }
            }
        }

        if (!empty($errors)) {
            throw new Exception(implode("\n", $errors));
        }

        // Handle photo upload
        $photoPath = null;
        if (!empty($_FILES['photoUpload']['name']) && $_FILES['photoUpload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['photoUpload'];
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("File upload error: " . $file['error']);
            }
            
            // Validate file type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif'
            ];
            
            if (!array_key_exists($mime, $allowedTypes)) {
                throw new Exception("Invalid file type. Only JPG, PNG, and GIF are allowed");
            }

            // Validate file size (5MB)
            if ($file['size'] > 5 * 1024 * 1024) {
                throw new Exception("File size exceeds 5MB limit");
            }

            // Generate safe filename
            $extension = $allowedTypes[$mime];
            $filename = sprintf('%s.%s', bin2hex(random_bytes(8)), $extension);
            $photoPath = 'uploads/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename)) {
                throw new Exception("Failed to save uploaded file");
            }
        }

        // Handle Excel file upload
        $excelPath = null;
        if (!empty($_FILES['excelUpload']['name']) && $_FILES['excelUpload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['excelUpload'];
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Excel file upload error: " . $file['error']);
            }
            
            // Validate file type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowedTypes = [
                'application/vnd.ms-excel' => 'xls',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
                'application/octet-stream' => 'xlsx', // Some servers may identify XLSX as octet-stream
                'application/zip' => 'xlsx' // Some servers may identify XLSX as zip (since XLSX is a ZIP archive)
            ];
            
            // Check file extension as a fallback
            $fileExt = strtolower(pathinfo($_FILES['excelUpload']['name'], PATHINFO_EXTENSION));
            if (!array_key_exists($mime, $allowedTypes) && !in_array($fileExt, ['xls', 'xlsx'])) {
                throw new Exception("Invalid Excel file type. Only XLS and XLSX are allowed. Detected MIME: " . $mime);
            }

            // Determine extension (either from MIME or fallback to file extension)
            $extension = array_key_exists($mime, $allowedTypes) ? $allowedTypes[$mime] : $fileExt;

            // Validate file size (10MB)
            if ($file['size'] > 10 * 1024 * 1024) {
                throw new Exception("Excel file size exceeds 10MB limit");
            }

            // Generate safe filename
            $filename = sprintf('%s.%s', bin2hex(random_bytes(8)), $extension);
            $excelPath = 'uploads/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename)) {
                throw new Exception("Failed to save uploaded Excel file");
            }
        }

        // Sanitize input data - keeping the original emails with semicolons
        $senderName = htmlspecialchars($_POST['senderName']);
        $senderEmail = $_POST['senderEmail']; // We'll sanitize each email individually when needed
        $ccEmail = !empty($_POST['ccEmail']) ? $_POST['ccEmail'] : null;
        $recipientName = htmlspecialchars($_POST['recipientName']);
        $recipientEmail = $_POST['recipientEmail']; // We'll sanitize each email individually when needed
        $recipientEmpId = htmlspecialchars($_POST['recipientEmpId'] ?? '');
        $subject = htmlspecialchars($_POST['subject']); // Added subject field
        $message = htmlspecialchars($_POST['message']);

        // First, check if the excel_path column exists in the shoutouts table
        $tableCheck = $pdo->query("SHOW COLUMNS FROM shoutouts LIKE 'excel_path'");
        if ($tableCheck->rowCount() === 0) {
            // Column doesn't exist, add it
            $pdo->exec("ALTER TABLE shoutouts ADD COLUMN excel_path VARCHAR(255) NULL AFTER photo_path");
        }

        // Insert into database - updated to include subject field and excel_path
        $stmt = $pdo->prepare("
            INSERT INTO shoutouts (
                sender_name,
                sender_email,
                cc_email,
                recipient_name,
                recipient_email,
                recipient_emp_id,
                subject,
                message,
                photo_path,
                excel_path
            ) VALUES (
                :senderName, 
                :senderEmail, 
                :ccEmail, 
                :recipientName, 
                :recipientEmail, 
                :recipientEmpId,
                :subject,
                :message, 
                :photoPath,
                :excelPath
            )
        ");

        $stmt->execute([
            ':senderName' => $senderName,
            ':senderEmail' => $senderEmail,
            ':ccEmail' => $ccEmail,
            ':recipientName' => $recipientName,
            ':recipientEmail' => $recipientEmail,
            ':recipientEmpId' => $recipientEmpId,
            ':subject' => $subject,
            ':message' => $message,
            ':photoPath' => $photoPath,
            ':excelPath' => $excelPath
        ]);
        
        // Get the inserted record ID
        $shoutoutId = $pdo->lastInsertId();
        
        // Send email notification to admin - updated to include subject and excel info
        $emailSent = sendAdminNotification([
            'shoutout_id' => $shoutoutId,
            'sender_name' => $senderName,
            'sender_email' => $senderEmail,
            'recipient_name' => $recipientName,
            'recipient_email' => $recipientEmail,
            'recipient_emp_id' => $recipientEmpId,
            'subject' => $subject,
            'message' => $message,
            'has_photo' => !empty($photoPath) ? 'Yes' : 'No',
            'photo_path' => !empty($photoPath) ? $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/' . $photoPath : '',
            'has_excel' => !empty($excelPath) ? 'Yes' : 'No',
            'excel_path' => !empty($excelPath) ? $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/' . $excelPath : '',
            'cc_email' => $ccEmail,
            'date_submitted' => date('Y-m-d H:i:s')
        ]);
        
        // Log email status but continue with success response
        if (!$emailSent) {
            error_log("Admin notification email could not be sent for shoutout #$shoutoutId");
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Shoutout submitted successfully'
        ]);

    } catch (Exception $e) {
        error_log("Submission error: " . $e->getMessage());
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}

/**
 * Send admin notification email using PHPMailer
 * 
 * @param array $shoutoutData The shoutout data to include in the email
 * @return bool Success status
 */

function sendAdminNotification($shoutoutData) {
    try {
        // Create a new PHPMailer instance
        $mail = new PHPMailer(true);

        // Server settings - using PHP's mail() function
        $mail->isMail();
        
        // Set sender and recipients
        $mail->setFrom(SENDER_EMAIL, SENDER_NAME);
        
        // FIXED: Only send to the admin email, not to all entered emails
        $mail->addAddress(ADMIN_EMAIL);
        
        // REMOVED: We no longer add CC from form data to admin notifications
        // This ensures only corpcomm@vdartinc.com gets the email
        
        // Email subject - Updated to include the subject field from shoutout
        $subject = 'New Shoutout #' . $shoutoutData['shoutout_id'] . ' - ' . 
                   $shoutoutData['sender_name'] . ' to ' . $shoutoutData['recipient_name'] . 
                   ' - ' . $shoutoutData['subject'];
        $mail->Subject = $subject;
        
        // Prepare email content (HTML version) - Updated to include subject and excel info
        $htmlContent = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; }
                h2 { color: #005298; }
                .info-block { background-color: #f9f9f9; padding: 15px; margin-bottom: 20px; border-left: 4px solid #005298; }
                .label { font-weight: bold; }
                .message-content { background-color: #f5f5f5; padding: 15px; border-radius: 5px; margin-top: 15px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>New Shoutout Notification</h2>
                <p>A new shoutout has been submitted with the following details:</p>
                
                <div class='info-block'>
                    <p><span class='label'>Shoutout ID:</span> {$shoutoutData['shoutout_id']}</p>
                    <p><span class='label'>Date Submitted:</span> {$shoutoutData['date_submitted']}</p>
                    <p><span class='label'>From:</span> {$shoutoutData['sender_name']} ({$shoutoutData['sender_email']})</p>
                    <p><span class='label'>To:</span> {$shoutoutData['recipient_name']} ({$shoutoutData['recipient_email']})</p>
                    <p><span class='label'>Employee ID:</span> {$shoutoutData['recipient_emp_id']}</p>
                    <p><span class='label'>CC:</span> {$shoutoutData['cc_email']}</p>
                    <p><span class='label'>Subject:</span> {$shoutoutData['subject']}</p>
                    <p><span class='label'>Has Photo:</span> {$shoutoutData['has_photo']}</p>
                    " . (!empty($shoutoutData['photo_path']) ? "<p><span class='label'>Photo URL:</span> {$shoutoutData['photo_path']}</p>" : "") . "
                    <p><span class='label'>Has Excel:</span> {$shoutoutData['has_excel']}</p>
                    " . (!empty($shoutoutData['excel_path']) ? "<p><span class='label'>Excel URL:</span> {$shoutoutData['excel_path']}</p>" : "") . "
                </div>
                
                <h3>Message:</h3>
                <div class='message-content'>
                    " . nl2br($shoutoutData['message']) . "
                </div>
            </div>
        </body>
        </html>";
        
        // Prepare plain text version - Updated to include subject and excel info
        $plainContent = "NEW SHOUTOUT NOTIFICATION\n\n" .
                       "A new shoutout has been submitted with the following details:\n\n" .
                       "Shoutout ID: {$shoutoutData['shoutout_id']}\n" .
                       "Date Submitted: {$shoutoutData['date_submitted']}\n" .
                       "From: {$shoutoutData['sender_name']} ({$shoutoutData['sender_email']})\n" .
                       "To: {$shoutoutData['recipient_name']} ({$shoutoutData['recipient_email']})\n" .
                       "Employee ID: {$shoutoutData['recipient_emp_id']}\n" .
                       "CC: {$shoutoutData['cc_email']}\n" .
                       "Subject: {$shoutoutData['subject']}\n" .
                       "Has Photo: {$shoutoutData['has_photo']}\n" .
                       (!empty($shoutoutData['photo_path']) ? "Photo URL: {$shoutoutData['photo_path']}\n" : "") .
                       "Has Excel: {$shoutoutData['has_excel']}\n" .
                       (!empty($shoutoutData['excel_path']) ? "Excel URL: {$shoutoutData['excel_path']}\n" : "") .
                       "\nMESSAGE:\n\n{$shoutoutData['message']}\n";
        
        // Set email content
        $mail->isHTML(true);
        $mail->Body = $htmlContent;
        $mail->AltBody = $plainContent;
        
        // Send the email
        $mail->send();
        
        return true;
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
        return false;
    }
}
?>