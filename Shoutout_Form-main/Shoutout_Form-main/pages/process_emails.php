<?php
/**
 * Process Pending Emails Script
 * 
 * This script should be set up as a cron job to run periodically (e.g., every 15 minutes)
 * Run it with: php process_emails.php
 * 
 * Cron setup example (every 15 minutes):
 * */15 * * * * /usr/bin/php /path/to/process_emails.php >> /path/to/cron_log.txt 2>&1
 */

// Log function
function logMessage($message, $type = 'INFO') {
    $logfile = __DIR__ . '/email_processor_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$type] $message" . PHP_EOL;
    file_put_contents($logfile, $logMessage, FILE_APPEND);
    
    // Also output to console for cron logs
    echo $logMessage;
}

// Define the path to the pending emails file
$pendingEmailsFile = __DIR__ . '/pending_emails.txt';

// Check if the file exists
if (!file_exists($pendingEmailsFile)) {
    logMessage("No pending emails file found.", 'INFO');
    exit(0);
}

// Read the file
$pendingEmails = file($pendingEmailsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (empty($pendingEmails)) {
    logMessage("No pending emails to process.", 'INFO');
    exit(0);
}

logMessage("Found " . count($pendingEmails) . " pending emails to process.");

// Define email configuration
define('ADMIN_EMAIL', 'vigneshg463@gmail.com');
define('EMAIL_FROM', 'noreply@vdart.com');
define('EMAIL_SUBJECT', 'New Shoutout Notification');

// Track which emails were successfully sent
$successfulEmails = [];
$failedEmails = [];

// Process each pending email
foreach ($pendingEmails as $index => $emailJson) {
    try {
        $emailData = json_decode($emailJson, true);
        
        if (!$emailData || !isset($emailData['data'])) {
            logMessage("Invalid email data at index $index", 'ERROR');
            $failedEmails[] = $index;
            continue;
        }
        
        $data = $emailData['data'];
        
        // Create email body
        $body = "
New Shoutout Notification

A new shoutout has been submitted (ID: {$data['shoutoutId']})

MESSAGE:
\"{$data['message']}\"

DETAILS:
From: {$data['senderName']} ({$data['senderEmail']})
To: {$data['recipientName']} ({$data['recipientEmail']})
Employee ID: {$data['recipientEmpId']}
Timestamp: {$emailData['timestamp']}

This is an automated message from the Shoutout System.
";
        
        // Basic headers
        $headers = "From: " . EMAIL_FROM . "\r\n";
        
        // Attempt to send the email
        logMessage("Attempting to send email for shoutout #{$data['shoutoutId']}");
        $mailSent = @mail(ADMIN_EMAIL, EMAIL_SUBJECT, $body, $headers);
        
        if ($mailSent) {
            logMessage("Successfully sent email for shoutout #{$data['shoutoutId']}");
            $successfulEmails[] = $index;
        } else {
            logMessage("Failed to send email for shoutout #{$data['shoutoutId']}", 'WARNING');
            $failedEmails[] = $index;
        }
    } catch (Exception $e) {
        logMessage("Error processing email at index $index: " . $e->getMessage(), 'ERROR');
        $failedEmails[] = $index;
    }
    
    // Add a small delay to prevent overwhelming the mail server
    usleep(500000); // 0.5 seconds
}

// Remove successful emails from the pending list
if (!empty($successfulEmails)) {
    $newPendingEmails = [];
    foreach ($pendingEmails as $index => $email) {
        if (!in_array($index, $successfulEmails)) {
            $newPendingEmails[] = $email;
        }
    }
    
    // Write the remaining pending emails back to the file
    file_put_contents($pendingEmailsFile, implode(PHP_EOL, $newPendingEmails));
    
    logMessage("Removed " . count($successfulEmails) . " successfully sent emails from pending list.");
}

// Summary
logMessage("Email processing completed. Success: " . count($successfulEmails) . ", Failed: " . count($failedEmails));

exit(0);