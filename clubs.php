<?php
session_start();
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// Clubs are whoever has posted events; count what each has coming up.
$result = $conn->query(
    "SELECT club_name,
            SUM(event_date >= CURDATE()) AS upcoming,
            COUNT(*) AS total
     FROM event_registrations
     GROUP BY club_name
     ORDER BY club_name"
);
$clubs = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

page_start("Clubs", isset($_SESSION["user"]) ? "student" : "public");
?>
<div class="page-head">
  <div>
    <h1>Clubs</h1>
    <p class="muted">Every club that has posted an event here.</p>
  </div>
</div>
<?php if ($clubs): ?>
  <ul class="clubs">
    <?php foreach ($clubs as $club): ?>
      <li>
        <strong><?= e($club['club_name']) ?></strong>
        <span class="muted"><?= (int) $club['upcoming'] ?> coming up, <?= (int) $club['total'] ?> in all</span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php else: ?>
  <p class="empty">No clubs have posted yet.</p>
<?php endif; ?>
<?php page_end(); ?>
