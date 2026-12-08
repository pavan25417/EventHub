<?php
// Club head login
session_start();
require_once __DIR__ . "/inc/layout.php";

if (isset($_SESSION['username'])) {
    header("Location: index4.php");
    exit();
}

$error = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        require_once __DIR__ . "/database.php";

        $sql = "SELECT * FROM club_heads WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // prevent session fixation
            $_SESSION['username'] = $user['username'];
            header("Location: index4.php");
            exit();
        }
        $error = "Invalid username or password.";
        $stmt->close();
        $conn->close();
    } else {
        $error = "Enter both your username and password.";
    }
}

page_start("Club head login");
?>
<form class="form" method="POST" action="login2.php">
  <h1>Club head login</h1>
  <p class="muted">For club heads who post events. Students <a href="login.php">log in here</a>.</p>
  <?php notice(($_GET['registered'] ?? '') === '1' ? "Account created. Log in to post your first event." : null); ?>
  <?php notice($error, 'error'); ?>
  <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required></div>
  <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
  <button class="btn" type="submit">Log in</button>
  <p class="after-form">Have an invite code? <a href="signup.php">Create a club head account</a>.</p>
</form>
<?php page_end(); ?>
