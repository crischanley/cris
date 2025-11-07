<?php
session_start();
include '../connect.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['contact_error'] = "All fields are required.";
        header('Location: contact.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contact_error'] = "Please enter a valid email address.";
        header('Location: contact.php');
        exit;
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        $_SESSION['contact_success'] = "Thank you! Your message has been sent.";
        $_SESSION['animate_panel'] = true; // Trigger animation
    } else {
        $_SESSION['contact_error'] = "Sorry, something went wrong. Please try again.";
    }

    $stmt->close();
    $conn->close();

    header('Location: contact.php');
    exit;
} else {
    header('Location: contact.php');
    exit;
}
