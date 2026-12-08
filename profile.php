<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION["user"];
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/inc/layout.php";

$stmt = $conn->prepare("SELECT name, email, registration_number, phone_number, profile_photo FROM users WHERE email = ?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$stmt->bind_result($name, $email, $regno, $phno, $profile_photo);
$found = $stmt->fetch();
$stmt->close();
$conn->close();

if (!$found) {
    header("Location: logout.php");
    exit();
}

page_start("Profile", "student");
?>
<h1>Your profile</h1>
<?php notice(($_GET['uploaded'] ?? '') === '1' ? "Photo updated." : null); ?>
<?php notice(isset($_GET['upload_error']) ? (string) $_GET['upload_error'] : null, 'error'); ?>

<div class="profile">
  <form action="upload_photo.php" method="post" enctype="multipart/form-data">
    <?php if ($profile_photo): ?>
      <img class="photo" src="<?= e($profile_photo) ?>" alt="Your profile photo">
    <?php else: ?>
      <div class="photo" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) $name, 0, 1))) ?></div>
    <?php endif; ?>
    <div class="photo-actions">
      <label for="photo-upload"><?= $profile_photo ? "Change photo" : "Add a photo" ?></label>
      <input type="file" id="photo-upload" name="profile_photo" accept="image/jpeg,image/png,image/gif,image/webp" onchange="this.form.submit()">
      <span class="muted" style="font-size:.88rem">JPG, PNG, GIF or WebP, up to 2 MB.</span>
      <?php if ($profile_photo): ?>
        <button class="btn danger" type="submit" name="remove" value="1">Remove photo</button>
      <?php endif; ?>
    </div>
  </form>

  <dl class="facts">
    <div><dt>Name</dt><dd><?= e($name) ?></dd></div>
    <div><dt>Email</dt><dd><?= e($email) ?></dd></div>
    <div><dt>Registration number</dt><dd><?= e($regno) ?></dd></div>
    <div><dt>Phone</dt><dd><?= e($phno) ?></dd></div>
  </dl>
</div>
<?php page_end(); ?>
