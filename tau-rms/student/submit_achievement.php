<?php
// 1. ENABLE ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/db.php";
include "sidebar.php";

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

// --- FILE UPLOAD FUNCTION ---
function uploadProof($fileArray)
{
    if (!isset($fileArray['name']) || empty($fileArray['name'])) {
        return NULL; // No file uploaded
    }

    // Create uploads folder if not exists
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_ext = strtolower(pathinfo($fileArray['name'], PATHINFO_EXTENSION));
    // Generate unique name: proof_TIMESTAMP_RANDOM.ext
    $new_name = "proof_" . time() . "_" . rand(1000, 9999) . "." . $file_ext;
    $target_file = $target_dir . $new_name;

    // Allow certain file formats
    $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    if (!in_array($file_ext, $allowed)) {
        throw new Exception("Invalid file type. Only JPG, PNG, PDF, DOC allowed.");
    }

    if (move_uploaded_file($fileArray['tmp_name'], $target_file)) {
        return $target_file; // Return the path to save in DB
    } else {
        throw new Exception("Failed to upload file. Check folder permissions.");
    }
}

// --- HANDLE SUBMISSIONS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['achievement_type'];

    try {
        $success = false;

        // Handle File Upload
        $proof_path = uploadProof($_FILES['proof_file']);
        // Escape the path for DB
        $proof_db = $proof_path ? $conn->real_escape_string($proof_path) : "";

        // 1. RESEARCH PAPER
        if ($type == 'paper_publications') {
            $title = $conn->real_escape_string($_POST['paper_title']);
            $journal = $conn->real_escape_string($_POST['journal_name']);
            $authors = $conn->real_escape_string($_POST['authors']);
            $issn = $conn->real_escape_string($_POST['issn']);
            $idx = $conn->real_escape_string($_POST['indexing']);
            $date = $conn->real_escape_string($_POST['date']);
            $doi = $conn->real_escape_string($_POST['doi']);
            $link = $conn->real_escape_string($_POST['link']);

            $sql = "INSERT INTO paper_publications (user_id, paper_title, journal_name, author_details, issn_isbn, indexing_type, date, doi, link, status, proof_file) 
                    VALUES ('$user_id', '$title', '$journal', '$authors', '$issn', '$idx', '$date', '$doi', '$link', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        // 2. CONFERENCE
        elseif ($type == 'achievement_conferences') {
            $title = $conn->real_escape_string($_POST['title']);
            $org = $conn->real_escape_string($_POST['organized_by']);
            $level = $conn->real_escape_string($_POST['level']);
            $desc = $conn->real_escape_string($_POST['description']);
            $date = $conn->real_escape_string($_POST['date']);

            $sql = "INSERT INTO achievement_conferences (user_id, title, organized_by, level, description, date, status, proof_file) 
                    VALUES ('$user_id', '$title', '$org', '$level', '$desc', '$date', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        // 3. BOOK
        elseif ($type == 'achievement_books') {
            $title = $conn->real_escape_string($_POST['book_title']);
            $pub = $conn->real_escape_string($_POST['publisher']);
            $isbn = $conn->real_escape_string($_POST['isbn']);
            $year = $conn->real_escape_string($_POST['year']);

            $sql = "INSERT INTO achievement_books (user_id, book_title, publisher, isbn, year, status, proof_file) 
                    VALUES ('$user_id', '$title', '$pub', '$isbn', '$year', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        // 4. BOOK CHAPTER
        elseif ($type == 'achievement_book_chapters') {
            $ch_title = $conn->real_escape_string($_POST['chapter_title']);
            $bk_title = $conn->real_escape_string($_POST['book_title']);
            $date = $conn->real_escape_string($_POST['month_year']);

            $sql = "INSERT INTO achievement_book_chapters (user_id, chapter_title, book_title, month_year, status, proof_file) 
                    VALUES ('$user_id', '$ch_title', '$bk_title', '$date', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        // 5. PATENT
        elseif ($type == 'achievement_patents') {
            $name = $conn->real_escape_string($_POST['patent_name']);
            $app_no = $conn->real_escape_string($_POST['application_no']);
            $p_status = $conn->real_escape_string($_POST['patent_status']);
            $date = $conn->real_escape_string($_POST['filing_date']);

            $sql = "INSERT INTO achievement_patents (user_id, patent_name, application_no, patent_status, filing_date, status, proof_file) 
                    VALUES ('$user_id', '$name', '$app_no', '$p_status', '$date', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        // 6. AWARD
        elseif ($type == 'achievement_awards') {
            $name = $conn->real_escape_string($_POST['award_name']);
            $body = $conn->real_escape_string($_POST['awarding_body']);
            $date = $conn->real_escape_string($_POST['date_received']);

            $sql = "INSERT INTO achievement_awards (user_id, award_name, awarding_body, date_received, status, proof_file) 
                    VALUES ('$user_id', '$name', '$body', '$date', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        // 7. CUSTOM
        elseif ($type == 'achievement_custom') {
            $title = $conn->real_escape_string($_POST['title']);
            $desc = $conn->real_escape_string($_POST['description']);
            $date = $conn->real_escape_string($_POST['date']);

            $sql = "INSERT INTO achievement_custom (user_id, title, description, date, status, proof_file) 
                    VALUES ('$user_id', '$title', '$desc', '$date', 'Pending', '$proof_db')";
            if ($conn->query($sql))
                $success = true;
        }

        if ($success) {
            echo "<script>alert('Submission successful!'); window.location.href='manage_submissions.php';</script>";
        } else {
            throw new Exception($conn->error);
        }

    } catch (Exception $e) {
        $error_msg = addslashes($e->getMessage());
        echo "<script>alert('Error: $error_msg');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submit Achievement | TAU RMS</title>
    <style>
        h2 {
            color: #111827;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .tabs {
            display: flex;
            gap: 10px;
            border-bottom: 2px solid #f3f4f6;
            padding-bottom: 15px;
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .tab-btn {
            background: white;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .tab-btn:hover {
            background: #f9fafb;
        }

        .tab-btn.active {
            background: #111827;
            color: white;
            border-color: #111827;
        }

        .form-section {
            display: none;
        }

        .form-section.active {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .col {
            flex: 1;
        }

        .btn-submit {
            background-color: #111827;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #1f2937;
        }

        /* File Input Styling */
        input[type=file] {
            padding: 10px;
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            width: 100%;
        }
    </style>
</head>

<body>
    <?php include "sidebar.php"; ?>
    <div class="main-content">
        <h2>Submit Achievement</h2>
        <div class="form-container">
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('paper')">Journal Paper</button>
                <button class="tab-btn" onclick="openTab('conference')">Conference</button>
                <button class="tab-btn" onclick="openTab('book')">Book</button>
                <button class="tab-btn" onclick="openTab('chapter')">Book Chapter</button>
                <button class="tab-btn" onclick="openTab('patent')">Patent</button>
                <button class="tab-btn" onclick="openTab('award')">Award</button>
                <button class="tab-btn" onclick="openTab('custom')">Custom</button>
            </div>

            <form method="POST" enctype="multipart/form-data" class="form-section active" id="paper">
                <input type="hidden" name="achievement_type" value="paper_publications">
                <div class="form-group"><label class="form-label">Paper Title</label><input type="text"
                        name="paper_title" class="form-control" required></div>
                <div class="row">
                    <div class="col form-group"><label class="form-label">Journal Name</label><input type="text"
                            name="journal_name" class="form-control" required></div>
                    <div class="col form-group"><label class="form-label">Authors</label><input type="text"
                            name="authors" class="form-control"></div>
                </div>
                <div class="row">
                    <div class="col form-group"><label class="form-label">ISSN</label><input type="text" name="issn"
                            class="form-control"></div>
                    <div class="col form-group"><label class="form-label">Indexing</label><select name="indexing"
                            class="form-select">
                            <option>Scopus</option>
                            <option>WoS</option>
                            <option>UGC Care</option>
                            <option>Other</option>
                        </select></div>
                </div>
                <div class="row">
                    <div class="col form-group"><label class="form-label">Date</label><input type="date" name="date"
                            class="form-control" required></div>
                    <div class="col form-group"><label class="form-label">DOI</label><input type="text" name="doi"
                            class="form-control"></div>
                </div>
                <div class="form-group"><label class="form-label">Link</label><input type="url" name="link"
                        class="form-control"></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Paper</button>
            </form>

            <form method="POST" enctype="multipart/form-data" class="form-section" id="conference">
                <input type="hidden" name="achievement_type" value="achievement_conferences">
                <div class="form-group"><label class="form-label">Conference Title</label><input type="text"
                        name="title" class="form-control" required></div>
                <div class="row">
                    <div class="col form-group"><label class="form-label">Organized By</label><input type="text"
                            name="organized_by" class="form-control" required></div>
                    <div class="col form-group"><label class="form-label">Level</label><select name="level"
                            class="form-select">
                            <option>International</option>
                            <option>National</option>
                        </select></div>
                </div>
                <div class="form-group"><label class="form-label">Date</label><input type="date" name="date"
                        class="form-control" required></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Conference</button>
            </form>

            <form method="POST" enctype="multipart/form-data" class="form-section" id="book">
                <input type="hidden" name="achievement_type" value="achievement_books">
                <div class="form-group"><label class="form-label">Book Title</label><input type="text" name="book_title"
                        class="form-control" required></div>
                <div class="row">
                    <div class="col form-group"><label class="form-label">Publisher</label><input type="text"
                            name="publisher" class="form-control" required></div>
                    <div class="col form-group"><label class="form-label">ISBN</label><input type="text" name="isbn"
                            class="form-control"></div>
                </div>
                <div class="form-group"><label class="form-label">Year</label><input type="number" name="year"
                        class="form-control" required></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Book</button>
            </form>

            <form method="POST" enctype="multipart/form-data" class="form-section" id="chapter">
                <input type="hidden" name="achievement_type" value="achievement_book_chapters">
                <div class="form-group"><label class="form-label">Chapter Title</label><input type="text"
                        name="chapter_title" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Book Title</label><input type="text" name="book_title"
                        class="form-control" required></div>
                <div class="form-group"><label class="form-label">Month & Year</label><input type="month"
                        name="month_year" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Chapter</button>
            </form>

            <form method="POST" enctype="multipart/form-data" class="form-section" id="patent">
                <input type="hidden" name="achievement_type" value="achievement_patents">
                <div class="form-group"><label class="form-label">Patent Title</label><input type="text"
                        name="patent_name" class="form-control" required></div>
                <div class="row">
                    <div class="col form-group"><label class="form-label">App No</label><input type="text"
                            name="application_no" class="form-control"></div>
                    <div class="col form-group"><label class="form-label">Status</label><select name="patent_status"
                            class="form-select">
                            <option>Filed</option>
                            <option>Published</option>
                            <option>Granted</option>
                        </select></div>
                </div>
                <div class="form-group"><label class="form-label">Filing Date</label><input type="date"
                        name="filing_date" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Patent</button>
            </form>

            <form method="POST" enctype="multipart/form-data" class="form-section" id="award">
                <input type="hidden" name="achievement_type" value="achievement_awards">
                <div class="form-group"><label class="form-label">Award Name</label><input type="text" name="award_name"
                        class="form-control" required></div>
                <div class="form-group"><label class="form-label">Awarding Body</label><input type="text"
                        name="awarding_body" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Date Received</label><input type="date"
                        name="date_received" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Award</button>
            </form>

            <form method="POST" enctype="multipart/form-data" class="form-section" id="custom">
                <input type="hidden" name="achievement_type" value="achievement_custom">
                <div class="form-group"><label class="form-label">Title</label><input type="text" name="title"
                        class="form-control" required></div>
                <div class="form-group"><label class="form-label">Description</label><textarea name="description"
                        class="form-control" rows="3"></textarea></div>
                <div class="form-group"><label class="form-label">Date</label><input type="date" name="date"
                        class="form-control" required></div>
                <div class="form-group"><label class="form-label">Proof Document (PDF/Image)</label><input type="file"
                        name="proof_file" class="form-control"></div>
                <button type="submit" class="btn-submit">Submit Custom</button>
            </form>

        </div>
    </div>
    <script>
        function openTab(tabName) {
            var forms = document.getElementsByClassName("form-section");
            for (var i = 0; i < forms.length; i++) forms[i].classList.remove("active");
            var buttons = document.getElementsByClassName("tab-btn");
            for (var i = 0; i < buttons.length; i++) buttons[i].classList.remove("active");
            document.getElementById(tabName).classList.add("active");
            event.currentTarget.classList.add("active");
        }
    </script>
</body>

</html>