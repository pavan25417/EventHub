<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION["user"];

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// Every event this student registered for, upcoming first, then past ones
$stmt = $conn->prepare(
    "SELECT e.event_name, e.event_description, e.venue, e.event_date, e.event_time, e.club_name
     FROM registered_events r
     JOIN event_registrations e ON r.event_id = e.id
     WHERE r.user_email = ?
     ORDER BY e.event_date >= CURDATE() DESC, e.event_date, e.event_time"
);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$today = date('Y-m-d');
$upcoming = array_filter($events, fn($e) => $e['event_date'] >= $today);
$past = array_filter($events, fn($e) => $e['event_date'] < $today);

page_start("My events", "student");
?>
<div class="page-head">
  <div>
    <h1>My events</h1>
    <p class="muted">Everything you've registered for.</p>
  </div>
  <a class="btn quiet" href="events.php">Find more</a>
</div>

<div class="board">
  <?php if ($upcoming): ?>
    <?php foreach ($upcoming as $event) { event_row($event); } ?>
  <?php else: ?>
    <p class="empty">No upcoming events. <a href="events.php">Browse what's on</a>.</p>
  <?php endif; ?>
</div>

<?php if ($past): ?>
<section class="section">
  <h2>Already happened</h2>
  <div class="board">
    <?php foreach ($past as $event) { event_row($event); } ?>
  </div>
</section>
<?php endif; ?>
<?php page_end(); ?>
