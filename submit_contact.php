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
    header("Location: index2.php?sent=0");
    exit;
}

require_once __DIR__ . "/database.php";

// Prepared statement: user input is sent separately from the SQL, so it can
// never change the query (prevents SQL injection).
$stmt = $conn->prepare("INSERT INTO contact_messages (user_email, name, email, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $userEmail, $name, $email, $message);

if ($stmt->execute()) {
    header("Location: index2.php?sent=1");
} else {
    error_log("Contact message failed: " . $stmt->error);
    header("Location: index2.php?sent=0");
}

$stmt->close();
$conn->close();
