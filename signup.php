<?php
// Club-head accounts can create and delete events, so sign-up needs an invite
// code set by the admin in the CLUB_HEAD_INVITE_CODE environment variable.
require_once __DIR__ . "/inc/layout.php";

$inviteCode = getenv("CLUB_HEAD_INVITE_CODE") ?: "";
$signupMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    ($inviteCode === "" || !hash_equals($inviteCode, (string) ($_POST['invite_code'] ?? "")))) {
    $signupMessage = "That invite code isn't right. Ask the EventHub admin for one.";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $email = $_POST['email'];

    require_once __DIR__ . "/database.php";

    $sql = "INSERT INTO club_heads (username, password, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $username, $password, $email);
    if ($stmt->execute()) {
        header("Location: login2.php?registered=1");
        exit();
    }
    error_log("Club head signup failed: " . $conn->error);
    $signupMessage = "That username or email already has an account.";
    $stmt->close();
    $conn->close();
}

page_start("Club head sign-up");
?>
<form class="form" method="POST" action="signup.php">
  <h1>Club head account</h1>
  <p class="muted">Your username is shown as the club name on every event you post, so use the club's name.</p>
  <?php notice($signupMessage ?: null, 'error'); ?>
  <div class="field"><label for="username">Club name (username)</label><input type="text" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></div>
  <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" required></div>
  <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required></div>
  <div class="field"><label for="invite_code">Invite code</label><input type="password" id="invite_code" name="invite_code" required></div>
  <button class="btn" type="submit">Create account</button>
  <p class="after-form">Already set up? <a href="login2.php">Log in</a>.</p>
</form>
<?php page_end(); ?>
