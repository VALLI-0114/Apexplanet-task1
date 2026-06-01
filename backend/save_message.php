<?php
// save_message.php
require_once 'db.php';
require_once 'process.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');

    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo "All fields are required.";
        exit;
    }

    if (!validateEmail($email)) {
        echo "Invalid email format.";
        exit;
    }

    // Prepared statement to prevent SQL Injection
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Database error: Could not save message.";
        }
        $stmt->close();
    } else {
        echo "Database error: Could not prepare statement.";
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
