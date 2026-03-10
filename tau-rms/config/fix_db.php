<?php
// We include your EXISTING db.php to connect
include "db.php";

// Helper function to safely add columns
function addColumn($conn, $table, $col, $type) {
    // Check if column exists
    $check = $conn->query("SHOW COLUMNS FROM $table LIKE '$col'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE $table ADD COLUMN $col $type";
        if ($conn->query($sql)) {
            echo "Added <b>$col</b> to <b>$table</b><br>";
        } else {
            echo "Error adding $col: " . $conn->error . "<br>";
        }
    } else {
        echo "Column <b>$col</b> already exists in <b>$table</b> (Skipped)<br>";
    }
}

echo "<h3>Updating Database Structure...</h3>";

// 1. Update Papers Table
addColumn($conn, "paper_publications", "journal_name", "VARCHAR(255)");
addColumn($conn, "paper_publications", "author_details", "VARCHAR(255)");
addColumn($conn, "paper_publications", "issn_isbn", "VARCHAR(100)");
addColumn($conn, "paper_publications", "indexing_type", "VARCHAR(50)");
addColumn($conn, "paper_publications", "doi", "VARCHAR(255)");
addColumn($conn, "paper_publications", "link", "VARCHAR(255)");
addColumn($conn, "paper_publications", "date", "DATE");

// 2. Update Conferences
addColumn($conn, "achievement_conferences", "organized_by", "VARCHAR(255)");
addColumn($conn, "achievement_conferences", "level", "VARCHAR(50)");
addColumn($conn, "achievement_conferences", "description", "TEXT");
addColumn($conn, "achievement_conferences", "date", "DATE");

// 3. Update Books
addColumn($conn, "achievement_books", "publisher", "VARCHAR(255)");
addColumn($conn, "achievement_books", "isbn", "VARCHAR(100)");
addColumn($conn, "achievement_books", "year", "INT(4)");

// 4. Update Book Chapters
addColumn($conn, "achievement_book_chapters", "book_title", "VARCHAR(255)");
addColumn($conn, "achievement_book_chapters", "month_year", "VARCHAR(50)");

// 5. Update Patents
addColumn($conn, "achievement_patents", "application_no", "VARCHAR(100)");
addColumn($conn, "achievement_patents", "patent_status", "VARCHAR(50)");
addColumn($conn, "achievement_patents", "filing_date", "DATE");

// 6. Update Awards
addColumn($conn, "achievement_awards", "awarding_body", "VARCHAR(255)");
addColumn($conn, "achievement_awards", "date_received", "DATE");

// 7. Update Custom
addColumn($conn, "achievement_custom", "description", "TEXT");
addColumn($conn, "achievement_custom", "date", "DATE");

echo "<br><b>Database Update Complete!</b> You can now submit achievements.";
?>
