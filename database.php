<?php
/*
 * Shared database connection.
 *
 * Credentials come from environment variables (set them in Railway/Render,
 * or in a local .env file used by docker compose). Nothing secret is stored
 * in the code. See .env.example.
 */

mysqli_report(MYSQLI_REPORT_OFF);

// Cloud MySQL hosts (TiDB Cloud, Aiven...) require an encrypted connection.
// Set MYSQL_SSL=true there; the server certificate is checked against the
// system's trusted certificate authorities.
$useSsl = in_array(strtolower(getenv("MYSQL_SSL") ?: ""), ["1", "true", "yes"], true);

$conn = mysqli_init();
if ($useSsl) {
    $conn->ssl_set(null, null, "/etc/ssl/certs/ca-certificates.crt", null, null);
}
$conn->real_connect(
    getenv("MYSQLHOST") ?: "127.0.0.1",
    getenv("MYSQLUSER") ?: "root",
    getenv("MYSQLPASSWORD") ?: "",
    getenv("MYSQLDATABASE") ?: "login_register",
    (int) (getenv("MYSQLPORT") ?: 3306),
    null,
    $useSsl ? MYSQLI_CLIENT_SSL : 0
);

if ($conn->connect_error) {
    // Log the real reason for the developer, show a generic message to users.
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    exit("Service temporarily unavailable. Please try again later.");
}

$conn->set_charset("utf8mb4");
