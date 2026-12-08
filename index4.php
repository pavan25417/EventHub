<?php
// Club head dashboard: post an event and manage the club's events
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit();
}
$club = $_SESSION['username'];

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// This club's events with how many students registered for each
$stmt = $conn->prepare(
    "SELECT e.*, COUNT(r.id) AS signups
     FROM event_registrations e
     LEFT JOIN registered_events r ON r.event_id = e.id
     WHERE e.club_name = ?
     GROUP BY e.id
     ORDER BY e.event_date >= CURDATE() DESC, e.event_date, e.event_time"
);
$stmt->bind_param("s", $club);
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$messages = [
    'added' => ["Event posted. Students can register now.", 'ok'],
    'deleted' => ["Event deleted.", 'ok'],
    'not_found' => ["That event wasn't found, so nothing was deleted.", 'error'],
    'invalid' => ["Check the form: every field is needed, with a real date and time.", 'error'],
    'error' => ["Something went wrong saving that. Try again.", 'error'],
];
[$noticeText, $noticeKind] = $messages[$_GET['status'] ?? ''] ?? [null, 'ok'];

page_start("Dashboard", "club");
?>
<div class="page-head">
  <div>
    <h1><?= e($club) ?></h1>
    <p class="muted"><?= count($events) ?> event<?= count($events) === 1 ? '' : 's' ?> posted</p>
  </div>
</div>
<?php notice($noticeText, $noticeKind); ?>

<div class="dash">
  <section>
    <h2>Post an event</h2>
    <form action="insert_event.php" method="post">
      <div class="field"><label for="event_name">Event name</label><input type="text" id="event_name" name="event_name" required></div>
      <div class="field"><label for="event_description">What happens there</label><textarea id="event_description" name="event_description" rows="4" required></textarea></div>
      <div class="field"><label for="venue">Venue</label><input type="text" id="venue" name="venue" placeholder="e.g. SJT 702" required></div>
      <div class="cols">
        <div class="field"><label for="event_date">Date</label><input type="date" id="event_date" name="event_date" min="<?= date('Y-m-d') ?>" required></div>
        <div class="field"><label for="event_time">Start time</label><input type="time" id="event_time" name="event_time" required></div>
      </div>
      <button class="btn" type="submit" name="submit" value="1">Post event</button>
    </form>
  </section>

  <section>
    <h2>Your events</h2>
    <div class="board">
      <?php if ($events): ?>
        <?php foreach ($events as $event):
            $signups = (int) $event['signups'];
            $action = '<p class="muted" style="margin:0 0 8px">' . $signups . ' registered</p>'
                . '<form action="process_delete_event.php" method="post" onsubmit="return confirm(\'Delete this event? Registrations for it are removed too.\')">'
                . '<input type="hidden" name="event_id" value="' . (int) $event['id'] . '">'
                . '<button class="btn danger" type="submit" name="submit" value="Delete Event">Delete</button></form>';
            unset($event['club_name']);
            event_row($event, $action);
        endforeach; ?>
      <?php else: ?>
        <p class="empty">Nothing posted yet. Your first event will appear here.</p>
      <?php endif; ?>
    </div>
  </section>
</div>
<?php page_end(); ?>
