<?php
// Only logged-in club heads may see this page (it contains users' personal data).
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit;
}

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

$result = $conn->query("SELECT name, email, message, submitted_at FROM contact_messages ORDER BY submitted_at DESC");
$messages = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

page_start("Messages", "club");
?>
<div class="page-head">
  <div>
    <h1>Messages from students</h1>
    <p class="muted">Sent from the students' home page. Reply by email.</p>
  </div>
</div>
<?php if ($messages): ?>
<div class="table-scroll">
  <table>
    <thead><tr><th>From</th><th>Message</th><th>Sent</th></tr></thead>
    <tbody>
      <?php foreach ($messages as $m): ?>
      <tr>
        <td><?= e($m['name']) ?><br><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></td>
        <td><?= nl2br(e($m['message'])) ?></td>
        <td style="white-space:nowrap"><?= e(date('j M, g:i a', strtotime($m['submitted_at']))) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <p class="empty">No messages yet.</p>
<?php endif; ?>
<?php page_end(); ?>
