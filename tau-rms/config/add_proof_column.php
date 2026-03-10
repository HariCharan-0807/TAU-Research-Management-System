<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure we are connecting to the GoogieHost DB
include "db.php";

echo "<h3>Adding 'proof_file' column to all tables...</h3><hr>";

// These table names match your PHPMyAdmin screenshot exactly
$tables = [
    'paper_publications',
    'achievement_conferences',
    'achievement_books',
    'achievement_book_chapters',
    'achievement_patents',
    'achievement_awards',
    'achievement_custom'
];

foreach ($tables as $table) {
    // 1. Check if table exists first to avoid crashing
    $tableCheck = $conn->query("SHOW TABLES LIKE '$table'");
    if ($tableCheck->num_rows == 0) {
        echo "<div style='color:red;'>⚠ Table <b>$table</b> does not exist. Skipping...</div>";
        continue;
    }

    // 2. Check if column exists
    $check = $conn->query("SHOW COLUMNS FROM $table LIKE 'proof_file'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE $table ADD COLUMN proof_file VARCHAR(255) DEFAULT NULL";
        if ($conn->query($sql)) {
            echo "<div style='color:green;'>✔ Added <b>proof_file</b> to $table</div>";
        } else {
            echo "<div style='color:red;'>✘ Error in $table: " . $conn->error . "</div>";
        }
    } else {
        echo "<div style='color:blue;'>• Column 'proof_file' already exists in $table</div>";
    }
}
echo "<hr><h3>Database Update Complete!</h3>";
?>