<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION["user"];

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// The student's name for the greeting
$stmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$stmt->bind_result($name);
$stmt->fetch();
$stmt->close();

// Their upcoming registered events, soonest first
$stmt = $conn->prepare(
    "SELECT e.event_name, e.event_description, e.venue, e.event_date, e.event_time, e.club_name
     FROM registered_events r
     JOIN event_registrations e ON r.event_id = e.id
     WHERE r.user_email = ? AND e.event_date >= CURDATE()
     ORDER BY e.event_date, e.event_time"
);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$mine = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$firstName = explode(" ", trim((string) $name))[0] ?: "there";

page_start("Home", "student");
?>
<div class="page-head">
  <div>
    <h1>Hi <?= e($firstName) ?>.</h1>
    <p class="muted"><?= count($mine) === 1 ? "You're going to 1 event." : "You're going to " . count($mine) . " events." ?></p>
  </div>
  <a class="btn" href="events.php">Find events</a>
</div>

<?php notice(($_GET['sent'] ?? '') === '1' ? "Message sent. A club head will reply by email." : null); ?>
<?php notice(($_GET['sent'] ?? '') === '0' ? "The message wasn't sent. Fill in your name, a valid email and a message, then try again." : null, 'error'); ?>

<section>
  <h2 class="visually-hidden">Your upcoming events</h2>
  <div class="board">
    <?php if ($mine): ?>
      <?php foreach ($mine as $event) { event_row($event); } ?>
    <?php else: ?>
      <p class="empty">Nothing booked yet. <a href="events.php">Browse all events</a> and register for one; it will show up here.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <h2>Ask the organisers</h2>
  <p class="muted">Questions about an event, or an idea for one? Club heads read these.</p>
  <form class="form" action="submit_contact.php" method="POST">
    <div class="field"><label for="c-name">Your name</label><input id="c-name" type="text" name="name" value="<?= e($name) ?>" required></div>
    <div class="field"><label for="c-email">Email for the reply</label><input id="c-email" type="email" name="email" value="<?= e($userEmail) ?>" required></div>
    <div class="field"><label for="c-msg">Message</label><textarea id="c-msg" name="message" rows="4" required></textarea></div>
    <button class="btn" type="submit">Send message</button>
  </form>
</section>
<?php page_end(); ?>
