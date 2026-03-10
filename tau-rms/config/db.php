<?php
/* ================================
   Database Configuration - TAU RMS
   (GoogieHost Version)
   ================================ */

$DB_HOST = "localhost";
$DB_USER = "niydyfma_rmstau";  // COPIED FROM YOUR SCREENSHOT
$DB_PASS = "Tr87Jo**%z7%";    // <--- TYPE YOUR REAL DB PASSWORD HERE
$DB_NAME = "niydyfma_rmstau";  // COPIED FROM YOUR SCREENSHOT

/* Create Connection */
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

/* Check Connection */
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* Set Charset */
$conn->set_charset("utf8mb4");
?>