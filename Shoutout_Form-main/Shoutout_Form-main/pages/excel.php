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
    $stmt = $pdo->prepare("SELECT sender_name, recipient_name, subject, excel_path 
                           FROM shoutouts 
                           WHERE id = ?");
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
    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
    
    // Display download page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excel File Download</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2a61b0;
            --danger-color: #dc3545;
            --success-color: #28a745;
            --shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding: 2rem;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .download-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 2.5rem;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        
        .excel-icon {
            font-size: 4rem;
            color: #1D6F42; /* Excel green color */
            margin-bottom: 1.5rem;
        }
        
        h1 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }
        
        .file-info {
            background-color: #f5f5f5;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            text-align: left;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.75rem;
        }
        
        .info-row:last-child {
            margin-bottom: 0;
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .info-label {
            font-weight: 500;
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .btn {
            padding: 0.85rem 2rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 14px rgba(42, 97, 176, 0.3);
        }
        
        .btn-primary:hover {
            background-color: #1a4a8f;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(42, 97, 176, 0.4);
        }
        
        .btn-secondary {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background-color: #e5e5e5;
            transform: translateY(-3px);
        }
        
        .actions {
            margin-top: 2rem;
        }
        
        .shoutout-details {
            margin-bottom: 1rem;
            color: #666;
        }

        @media (max-width: 768px) {
            .download-container {
                padding: 1.5rem;
            }
            
            .btn {
                width: 100%;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="download-container">
        <i class="fas fa-file-excel excel-icon"></i>
        <h1>Excel File Download</h1>
        
        <div class="shoutout-details">
            From <strong><?= htmlspecialchars($shoutout['sender_name']) ?></strong> 
            to <strong><?= htmlspecialchars($shoutout['recipient_name']) ?></strong>
            <br>
            Subject: <?= htmlspecialchars($shoutout['subject']) ?>
        </div>
        
        <div class="file-info">
            <div class="info-row">
                <span class="info-label">File Name:</span>
                <span class="info-value"><?= htmlspecialchars($fileName) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">File Type:</span>
                <span class="info-value"><?= strtoupper(htmlspecialchars($fileExtension)) ?> Document</span>
            </div>
            <div class="info-row">
                <span class="info-label">File Size:</span>
                <span class="info-value"><?= formatFileSize($fileSize) ?></span>
            </div>
        </div>
        
        <div class="actions">
            <a href="download_excel.php?id=<?= $id ?>" class="btn btn-primary">
                <i class="fas fa-download"></i> Download Now
            </a>
            <a href="admin.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Admin
            </a>
        </div>
    </div>
    
    <!-- <script>
        // Auto-trigger download after 1 second
        window.onload = function() {
            setTimeout(function() {
                window.location.href = "download_excel.php?id=<?= $id ?>";
            }, 1000);
        };
    </script> -->
</body>
</html>
<?php
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Function to format file size
function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>