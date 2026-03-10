<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "db.php";

echo "<h1>Database Integrity Check & Repair</h1>";
echo "<p>Checking all tables for required columns...</p><hr>";

// Schema definition matching your project needs
$requirements = [
    'paper_publications' => [
        'journal_name' => 'VARCHAR(255)',
        'author_details' => 'VARCHAR(255)',
        'issn_isbn' => 'VARCHAR(100)',
        'indexing_type' => 'VARCHAR(50)',
        'doi' => 'VARCHAR(255)',
        'link' => 'VARCHAR(255)',
        'date' => 'DATE',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ],
    'achievement_conferences' => [
        'organized_by' => 'VARCHAR(255)',
        'level' => 'VARCHAR(50)',
        'description' => 'TEXT',
        'date' => 'DATE',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ],
    'achievement_books' => [
        'publisher' => 'VARCHAR(255)',
        'isbn' => 'VARCHAR(100)',
        'year' => 'INT(4)',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ],
    'achievement_book_chapters' => [
        'book_title' => 'VARCHAR(255)',
        'month_year' => 'VARCHAR(50)',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ],
    'achievement_patents' => [
        'application_no' => 'VARCHAR(100)',
        'patent_status' => 'VARCHAR(50)',
        'filing_date' => 'DATE',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ],
    'achievement_awards' => [
        'awarding_body' => 'VARCHAR(255)',
        'date_received' => 'DATE',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ],
    'achievement_custom' => [
        'description' => 'TEXT',
        'date' => 'DATE',
        'status' => "VARCHAR(50) DEFAULT 'Pending'",
        'proof_file' => "VARCHAR(255) DEFAULT NULL"
    ]
];

foreach ($requirements as $table => $columns) {
    echo "<h3>Checking Table: <code>$table</code></h3>";

    // Check if table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE '$table'");
    if ($tableCheck->num_rows == 0) {
        echo "<div style='color:red;'>Table <b>$table</b> is MISSING! Creating it...</div>";
        $conn->query("CREATE TABLE $table (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    }

    foreach ($columns as $col => $type) {
        $check = $conn->query("SHOW COLUMNS FROM $table LIKE '$col'");
        if ($check->num_rows == 0) {
            $sql = "ALTER TABLE $table ADD COLUMN $col $type";
            if ($conn->query($sql)) {
                echo "<div style='color:green;'> &nbsp; ✔ Added missing column: <b>$col</b></div>";
            } else {
                echo "<div style='color:red;'> &nbsp; ✘ Failed to add <b>$col</b>: " . $conn->error . "</div>";
            }
        } else {
            echo "<div style='color:blue; font-size:0.9em;'> &nbsp; • Column <b>$col</b> exists.</div>";
        }
    }
    echo "<br>";
}

echo "<hr><h2 style='color:green;'>Check Complete.</h2>";
?>