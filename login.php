<?php
session_start();
require_once __DIR__ . "/inc/layout.php";

// Redirect if user is already logged in
if (isset($_SESSION["user"])) {
    header("Location: index2.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    require_once __DIR__ . "/database.php";

    // SQL query to fetch user based on email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user["password"])) {
                // Password is correct, start session
                session_regenerate_id(true); // prevent session fixation
                $_SESSION["user"] = $user["email"];
                header("Location: index2.php");
                exit();
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }

        $stmt->close();
    } else {
        $error_message = "Something went wrong. Please try again.";
    }

    $conn->close();
}
?>
<?php page_start("Log in"); ?>
<form class="form" action="login.php" method="post">
  <h1>Log in</h1>
  <p class="muted">Use the email you signed up with.</p>
  <?php notice(($_GET['registered'] ?? '') === '1' ? "Account created. Log in to continue." : null); ?>
  <?php notice($error_message ?? null, 'error'); ?>
  <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" required></div>
  <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
  <button class="btn" type="submit">Log in</button>
  <p class="after-form">New here? <a href="registration.php">Create a student account</a>. Running a club? <a href="login2.php">Club head login</a>.</p>
</form>
<?php page_end(); ?>
