<?php
/* ================================
   Database Configuration - TAU RMS
   ================================ */

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "rmstau";

/* Create Connection */
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

/* Check Connection */
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* Set Charset (Important for UTF-8 support) */
$conn->set_charset("utf8mb4");
?>
