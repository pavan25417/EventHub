<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login2.php");
    exit;
}
$username = $_SESSION['username'];

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

$stmt = $conn->prepare("SELECT email, created_at FROM club_heads WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

page_start("Account", "club");
?>
<h1>Account</h1>
<dl class="facts form-wide">
  <div><dt>Club name</dt><dd><?= e($username) ?></dd></div>
  <div><dt>Email</dt><dd><?= e($user['email'] ?? '') ?></dd></div>
  <?php if (!empty($user['created_at'])): ?>
  <div><dt>Joined</dt><dd><?= e(date('j M Y', strtotime($user['created_at']))) ?></dd></div>
  <?php endif; ?>
</dl>
<p style="margin-top:24px"><a class="btn quiet" href="logout.php?club=1">Log out</a></p>
<?php page_end(); ?>
