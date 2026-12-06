<?php
session_start();

function back(string $message): void
{
    // json_encode makes the message safe to place inside a <script> block.
    $msg = json_encode($message, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    echo "<script>alert($msg); window.location.href = 'index4.php';</script>";
    exit;
}

// Only logged-in club heads may delete events.
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['submit'] ?? '') !== 'Delete Event') {
    back('Invalid request.');
}

$eventId = filter_var($_POST['event_id'] ?? '', FILTER_VALIDATE_INT);
if ($eventId === false) {
    back('Error: Event ID not provided.');
}

require_once __DIR__ . "/database.php";

// The club_name condition means a club head can only delete their OWN events,
// even if they edit the event_id in the form (prevents IDOR).
$stmt = $conn->prepare("DELETE FROM event_registrations WHERE id = ? AND club_name = ?");
$stmt->bind_param("is", $eventId, $_SESSION['username']);
$stmt->execute();
$deleted = $stmt->affected_rows > 0;
$stmt->close();
$conn->close();

back($deleted ? 'Event deleted successfully.' : 'Error: Event not found.');
