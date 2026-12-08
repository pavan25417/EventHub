<?php
session_start();

// Only logged-in club heads may create events.
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header("Location: index4.php");
    exit;
}

$eventName        = trim($_POST["event_name"] ?? '');
$eventDescription = trim($_POST["event_description"] ?? '');
$venue            = trim($_POST["venue"] ?? '');
$eventDate        = $_POST["event_date"] ?? '';
$eventTime        = $_POST["event_time"] ?? '';
$clubName         = $_SESSION['username']; // events always belong to the logged-in club

$errors = [];
if ($eventName === '' || $eventDescription === '' || $venue === '' || $eventDate === '' || $eventTime === '') {
    $errors[] = "All fields are required";
}
if ($eventDate !== '' && !DateTime::createFromFormat('Y-m-d', $eventDate)) {
    $errors[] = "Invalid date";
}
if ($eventTime !== '' && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $eventTime)) {
    $errors[] = "Invalid time";
}

if ($errors) {
    header("Location: index4.php?status=invalid");
    exit;
}

require_once __DIR__ . "/database.php";

$stmt = $conn->prepare(
    "INSERT INTO event_registrations (event_name, event_description, venue, event_date, event_time, club_name)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssssss", $eventName, $eventDescription, $venue, $eventDate, $eventTime, $clubName);

if ($stmt->execute()) {
    header("Location: index4.php?status=added");
} else {
    error_log("Insert event failed: " . $stmt->error);
    header("Location: index4.php?status=error");
}

$stmt->close();
$conn->close();
