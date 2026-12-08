<?php
require_once __DIR__ . "/inc/layout.php";
// Get DB connection info from environment variables (provided by Railway or Render)
$host = getenv("MYSQLHOST") ?: "127.0.0.1";
$port = getenv("MYSQLPORT") ?: 3306;                      // Default to MySQL port 3306
$db   = getenv("MYSQLDATABASE") ?: "login_register";                           // Database name (from environment)
$user = getenv("MYSQLUSER") ?: "root";                               // MySQL username (from environment)
$pass = getenv("MYSQLPASSWORD") ?: "";                           // MySQL password (from environment)
$charset = 'utf8mb4';                                      // Character set for the connection

// Set DSN string for PDO connection
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

// PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Enable exceptions for errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch data as associative arrays
];
// Encrypted connection for cloud MySQL hosts (same setting as database.php)
if (in_array(strtolower(getenv("MYSQL_SSL") ?: ""), ["1", "true", "yes"], true)) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = "/etc/ssl/certs/ca-certificates.crt";
}

// Registration logic
$registration_success = false;
$registration_error = "";

try {
    // Attempt to establish a connection to the database
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Handle registration process
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $registration_number = $_POST['registration_number'];
        $phone_number = $_POST['phone_number'];
        $username_input = $_POST['username'];
        $password_raw = $_POST['password'];
        $hashed_password = password_hash($password_raw, PASSWORD_DEFAULT); // Hash password

        // Check if email or username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username_input]);

        if ($stmt->rowCount() > 0) {
            $registration_error = "That email or username already has an account. Try logging in.";
        } else {
            // Insert new user into database
            $stmt = $pdo->prepare("INSERT INTO users (name, email, registration_number, phone_number, username, password)
                                   VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $registration_number, $phone_number, $username_input, $hashed_password]);
            $registration_success = true;
            header("Location: login.php?registered=1");
            exit();
        }
    }
} catch (PDOException $e) {
    // Catch and display database errors
    error_log("Registration failed: " . $e->getMessage());
    $registration_error = "Something went wrong. Please try again.";
}
?>
<?php page_start("Sign up"); ?>
<form class="form form-wide" action="registration.php" method="POST">
  <h1>Create a student account</h1>
  <p class="muted">You'll use your email and password to log in and register for events.</p>
  <?php notice($registration_error ?: null, 'error'); ?>
  <div class="cols">
    <div class="field"><label for="name">Full name</label><input type="text" id="name" name="name" value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name" required></div>
    <div class="field"><label for="mail">College email</label><input type="email" id="mail" name="email" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" required></div>
    <div class="field"><label for="regno">Registration number</label><input type="text" id="regno" name="registration_number" value="<?= e($_POST['registration_number'] ?? '') ?>" required></div>
    <div class="field"><label for="phno">Phone number</label><input type="tel" id="phno" name="phone_number" value="<?= e($_POST['phone_number'] ?? '') ?>" autocomplete="tel" required></div>
    <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required></div>
    <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required><span class="hint">At least 8 characters.</span></div>
  </div>
  <button class="btn" type="submit" name="submit">Create account</button>
  <p class="after-form">Already have one? <a href="login.php">Log in</a>.</p>
</form>
<?php page_end(); ?>
