<?php
session_start();
$_SESSION = [];
// Also remove the session cookie from the browser.
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();
// Club heads go back to their own login page
header("Location: " . (isset($_GET["club"]) ? "login2.php" : "login.php"));
exit;
