<?php
session_start();

function back(string $status): void
{
    header("Location: index4.php?status=" . urlencode($status));
    exit;
}

// Only logged-in club heads may delete events.
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['submit'] ?? '') !== 'Delete Event') {
    back('error');
}

$eventId = filter_var($_POST['event_id'] ?? '', FILTER_VALIDATE_INT);
if ($eventId === false) {
    back('error');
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

back($deleted ? 'deleted' : 'not_found');
