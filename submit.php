<?php
include 'db_connect.php';

// Sanitize input
$name = $conn->real_escape_string($_POST['name'] ?? '');
$mobile = $conn->real_escape_string($_POST['mobile'] ?? '');
$purpose = $conn->real_escape_string($_POST['purpose'] ?? '');

// Validate required fields
if ($name === '' || $mobile === '' || $purpose === '') {
    http_response_code(400);
    echo "All fields are required!";
    exit;
}

// Insert into database
$sql = "INSERT INTO users (name, mobile, purpose, status) VALUES ('$name', '$mobile', '$purpose', 0)";
if ($conn->query($sql) === TRUE) {
    echo "success";
} else {
    http_response_code(500);
    echo "Error: " . $conn->error;
}

$conn->close();
?>
