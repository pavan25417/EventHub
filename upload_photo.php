<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: profile.php");
    exit();
}

$userEmail = $_SESSION["user"];
require_once __DIR__ . "/database.php";

$uploadDir = __DIR__ . "/uploads/";
$publicDir = "uploads/";
$maxBytes = 2 * 1024 * 1024; // 2 MB

// Only real images are accepted. The extension is decided by us from the
// detected file type, never taken from the user's file name.
$allowedTypes = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/gif"  => "gif",
    "image/webp" => "webp",
];

function current_photo(mysqli $conn, string $email): ?string
{
    $stmt = $conn->prepare("SELECT profile_photo FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($photo);
    $stmt->fetch();
    $stmt->close();
    return $photo ?: null;
}

function delete_photo_file(?string $path): void
{
    // Only delete files inside uploads/ (never follow a path from the DB elsewhere).
    if ($path && preg_match('#^uploads/[a-f0-9]{32}\.(jpg|png|gif|webp)$#', $path)) {
        $full = __DIR__ . "/" . $path;
        if (is_file($full)) {
            unlink($full);
        }
    }
}

function fail(string $message): void
{
    header("Location: profile.php?upload_error=" . urlencode($message));
    exit();
}

// --- Remove photo -----------------------------------------------------------
if (isset($_POST["remove"])) {
    delete_photo_file(current_photo($conn, $userEmail));
    $stmt = $conn->prepare("UPDATE users SET profile_photo = NULL WHERE email = ?");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $stmt->close();
    header("Location: profile.php");
    exit();
}

// --- Upload photo -----------------------------------------------------------
if (!isset($_FILES["profile_photo"]) || $_FILES["profile_photo"]["error"] === UPLOAD_ERR_NO_FILE) {
    fail("Please choose a file.");
}

$file = $_FILES["profile_photo"];
if ($file["error"] !== UPLOAD_ERR_OK) {
    fail("Upload failed. Please try again.");
}
if ($file["size"] > $maxBytes) {
    fail("Image must be 2 MB or smaller.");
}

// Check the real content of the file, not the browser-supplied type.
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
if (!isset($allowedTypes[$mime]) || @getimagesize($file["tmp_name"]) === false) {
    fail("Only JPG, PNG, GIF or WebP images are allowed.");
}

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Random, unguessable file name with an extension we control.
$newName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mime];
if (!move_uploaded_file($file["tmp_name"], $uploadDir . $newName)) {
    fail("Could not save the image.");
}

$old = current_photo($conn, $userEmail);
$publicPath = $publicDir . $newName;
$stmt = $conn->prepare("UPDATE users SET profile_photo = ? WHERE email = ?");
$stmt->bind_param("ss", $publicPath, $userEmail);
$stmt->execute();
$stmt->close();
delete_photo_file($old);

$conn->close();
header("Location: profile.php?uploaded=1");
exit();
