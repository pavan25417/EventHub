<?php
/*
 * Shared database connection.
 *
 * Credentials come from environment variables (set them in Railway/Render,
 * or in a local .env file used by docker compose). Nothing secret is stored
 * in the code. See .env.example.
 */

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli(
    getenv("MYSQLHOST") ?: "127.0.0.1",
    getenv("MYSQLUSER") ?: "root",
    getenv("MYSQLPASSWORD") ?: "",
    getenv("MYSQLDATABASE") ?: "login_register",
    (int) (getenv("MYSQLPORT") ?: 3306)
);

if ($conn->connect_error) {
    // Log the real reason for the developer, show a generic message to users.
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    exit("Service temporarily unavailable. Please try again later.");
}

$conn->set_charset("utf8mb4");
