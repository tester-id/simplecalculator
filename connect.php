<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "calculator";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS calculations (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    n1 FLOAT NOT NULL,
    n2 FLOAT NOT NULL,
    operation VARCHAR(10) NOT NULL,
    result FLOAT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === FALSE) {
    echo "Error creating table: " . $conn->error;
}
?>