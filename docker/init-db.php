<?php
/*
 * Runs once at container start: creates the database (if the host allows it)
 * and any missing tables from db/schema.sql. Every statement uses
 * IF NOT EXISTS, so running it again changes nothing.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv("MYSQLHOST") ?: "127.0.0.1";
$name = getenv("MYSQLDATABASE") ?: "login_register";
$useSsl = in_array(strtolower(getenv("MYSQL_SSL") ?: ""), ["1", "true", "yes"], true);

for ($attempt = 1; $attempt <= 10; $attempt++) {
    try {
        $db = mysqli_init();
        if ($useSsl) {
            $db->ssl_set(null, null, "/etc/ssl/certs/ca-certificates.crt", null, null);
        }
        $db->real_connect(
            $host,
            getenv("MYSQLUSER") ?: "root",
            getenv("MYSQLPASSWORD") ?: "",
            null,
            (int) (getenv("MYSQLPORT") ?: 3306),
            null,
            $useSsl ? MYSQLI_CLIENT_SSL : 0
        );
        break;
    } catch (mysqli_sql_exception $e) {
        fwrite(STDERR, "init-db: waiting for database ($attempt/10): {$e->getMessage()}\n");
        if ($attempt === 10) {
            exit(1);
        }
        sleep(3);
    }
}

$db->query("CREATE DATABASE IF NOT EXISTS `" . $db->real_escape_string($name) . "`");
$db->select_db($name);

$schema = file_get_contents(__DIR__ . "/schema.sql");
$db->multi_query($schema);
do {
    if ($result = $db->store_result()) {
        $result->free();
    }
} while ($db->more_results() && $db->next_result());

$tables = $db->query("SHOW TABLES")->num_rows;
echo "init-db: database `$name` ready with $tables tables\n";
