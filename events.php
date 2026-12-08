<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
$userEmail = $_SESSION["user"];

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// Upcoming events, soonest first
$result = $conn->query(
    "SELECT * FROM event_registrations WHERE event_date >= CURDATE() ORDER BY event_date, event_time"
);
$events = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Which of them this student already registered for
$stmt = $conn->prepare("SELECT event_id FROM registered_events WHERE user_email = ?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$registered = array_map('intval', array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'event_id'));
$stmt->close();
$conn->close();

$messages = [
    'success' => ["You're registered. It's now in My events.", 'ok'],
    'already_registered' => ["You were already registered for that one.", 'ok'],
    'error' => ["That registration didn't go through. Try again.", 'error'],
];
[$noticeText, $noticeKind] = $messages[$_GET['status'] ?? ''] ?? [null, 'ok'];

page_start("All events", "student");
?>
<div class="page-head">
  <div>
    <h1>All events</h1>
    <p class="muted">Upcoming events from every club, soonest first.</p>
  </div>
</div>

<?php notice($noticeText, $noticeKind); ?>

<?php if ($events): ?>
<div class="toolbar">
  <label class="visually-hidden" for="search">Search events</label>
  <input class="search" id="search" type="search" placeholder="Search by name, venue or club">
</div>
<?php endif; ?>

<div class="board" id="board">
  <?php if ($events): ?>
    <?php foreach ($events as $event):
        $id = (int) $event['id'];
        $action = in_array($id, $registered, true)
            ? '<span class="btn done">Registered</span>'
            : '<form action="register_event.php" method="POST"><input type="hidden" name="event_id" value="' . $id . '"><button class="btn" type="submit">Register</button></form>';
        event_row($event, $action);
    endforeach; ?>
    <p class="empty" id="no-match" hidden>No events match that search.</p>
  <?php else: ?>
    <p class="empty">No upcoming events right now. Check back soon.</p>
  <?php endif; ?>
</div>

<script>
  const search = document.getElementById('search');
  if (search) {
    search.addEventListener('input', () => {
      const q = search.value.trim().toLowerCase();
      let shown = 0;
      document.querySelectorAll('#board .event').forEach((card) => {
        const match = card.textContent.toLowerCase().includes(q);
        card.hidden = !match;
        if (match) shown++;
      });
      document.getElementById('no-match').hidden = shown > 0;
    });
  }
</script>
<?php page_end(); ?>
