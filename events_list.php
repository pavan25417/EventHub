<?php
// Only logged-in club heads may see this page (it contains users' personal data).
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit;
}

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

// Students registered for THIS club's events only
$stmt = $conn->prepare(
    "SELECT e.event_name, e.event_date, u.name, r.user_email, r.registration_time
     FROM registered_events r
     JOIN event_registrations e ON r.event_id = e.id
     LEFT JOIN users u ON u.email = r.user_email
     WHERE e.club_name = ?
     ORDER BY e.event_date, e.event_name, r.registration_time"
);
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

page_start("Registrations", "club");
?>
<div class="page-head">
  <div>
    <h1>Who's coming</h1>
    <p class="muted">Students registered for your club's events.</p>
  </div>
</div>
<?php if ($rows): ?>
<div class="table-scroll">
  <table>
    <thead><tr><th>Event</th><th>Student</th><th>Email</th><th>Registered</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['event_name']) ?><br><span class="muted"><?= e(date('j M', strtotime($r['event_date']))) ?></span></td>
        <td><?= e($r['name'] ?? '') ?></td>
        <td><a href="mailto:<?= e($r['user_email']) ?>"><?= e($r['user_email']) ?></a></td>
        <td style="white-space:nowrap"><?= e(date('j M, g:i a', strtotime($r['registration_time']))) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <p class="empty">No one has registered for your events yet.</p>
<?php endif; ?>
<?php page_end(); ?>
