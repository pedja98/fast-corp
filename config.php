<?php

declare(strict_types=1);

$DB_HOST = 'localhost';
$DB_NAME = 'fast_corporate';
$DB_USER = 'root';
$DB_PASS = 'root';
$DB_PORT = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
}
