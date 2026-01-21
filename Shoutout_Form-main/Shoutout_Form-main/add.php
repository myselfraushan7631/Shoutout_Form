<?php
$servername = "localhost";
$username = "shoutout";
$password = "#VDart@12509";
$dbname = "shoutout_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add subject column if it doesn't exist
$checkColumnSQL = "SHOW COLUMNS FROM shoutouts LIKE 'subject'";
$result = $conn->query($checkColumnSQL);

if ($result->num_rows == 0) {
    // Subject column doesn't exist, add it
    $alterSQL = "ALTER TABLE shoutouts ADD COLUMN excel_path VARCHAR(255) NULL AFTER photo_path;";
    
    if ($conn->query($alterSQL) === TRUE) {
        echo "Subject column added successfully to the shoutouts table.";
    } else {
        echo "Error adding subject column: " . $conn->error;
    }
} else {
    echo "Subject column already exists in the shoutouts table.";
}

$conn->close();
?>