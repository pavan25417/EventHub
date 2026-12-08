<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location: index2.php");
    exit();
}

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// The next few events, soonest first
$result = $conn->query(
    "SELECT event_name, event_description, venue, event_date, event_time, club_name
     FROM event_registrations
     WHERE event_date >= CURDATE()
     ORDER BY event_date, event_time
     LIMIT 5"
);
$events = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

page_start("Club events at college");
?>
<section class="hero">
  <div>
    <h1>What's on around campus this week.</h1>
    <p class="lede">Every club posts its workshops, talks and meet-ups here. Sign up once, then register for any event in one click and keep them all in one list.</p>
    <div class="hero-actions">
      <a class="btn" href="registration.php">Create a student account</a>
      <a class="btn quiet" href="login.php">Log in</a>
    </div>
  </div>
  <img class="hero-art" src="assets/noticeboard.svg" alt="A campus notice board with club event posters pinned to it" width="560" height="440">
</section>

<section class="section">
  <h2>Coming up</h2>
  <div class="board">
    <?php if ($events): ?>
      <?php foreach ($events as $event) { event_row($event, '<a class="btn quiet" href="login.php">Log in to register</a>'); } ?>
    <?php else: ?>
      <p class="empty">No events are posted yet. Club heads can <a href="login2.php">log in</a> and add the first one.</p>
    <?php endif; ?>
  </div>
</section>
<?php page_end(); ?>
