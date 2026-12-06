<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index2.php");
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
$userEmail = $_SESSION['user'] ?? '';

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Please fill in your name, a valid email and a message.'); history.back();</script>";
    exit;
}

require_once __DIR__ . "/database.php";

// Prepared statement: user input is sent separately from the SQL, so it can
// never change the query (prevents SQL injection).
$stmt = $conn->prepare("INSERT INTO contact_messages (user_email, name, email, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $userEmail, $name, $email, $message);

if ($stmt->execute()) {
    echo "<script>alert('Message sent successfully.'); window.location.href = 'index2.php';</script>";
} else {
    error_log("Contact message failed: " . $stmt->error);
    echo "<script>alert('Could not send your message. Please try again.'); history.back();</script>";
}

$stmt->close();
$conn->close();
