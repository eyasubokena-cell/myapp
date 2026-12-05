
<?php
$server = "localhost";
$user_name = "root";
$password = "";
$db_name = "student_management";

// Connect to the database
$conn = new mysqli(
    $server,
    $user_name,
    $password,
    $db_name
);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");
?>
