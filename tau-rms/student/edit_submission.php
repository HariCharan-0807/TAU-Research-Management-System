<?php
include "../config/db.php";
include "../includes/faculty_header.php";

$uid = $_SESSION['user_id'];
$id = intval($_GET['id']);

/* Fetch submission */
$res = mysqli_query($conn,"SELECT * FROM achievements WHERE id='$id' AND user_id='$uid'");
if(mysqli_num_rows($res)!=1){
    die("Unauthorized access");
}
$data = mysqli_fetch_assoc($res);

/* Update */
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $type = $_POST['type'];

    mysqli_query($conn,"UPDATE achievements 
                        SET title='$title', type='$type' 
                        WHERE id='$id' AND user_id='$uid'");
    header("Location: manage_submissions.php");
}
?>

<div class="container mt-4">
<h4>Edit Submission</h4>

<form method="post" class="card p-4 mt-3">
<label>Title</label>
<input type="text" name="title" class="form-control mb-3" value="<?= $data['title'] ?>" required>

<label>Type</label>
<select name="type" class="form-select mb-3">
<option <?= $data['type']=="Journal"?'selected':'' ?>>Journal</option>
<option <?= $data['type']=="Conference"?'selected':'' ?>>Conference</option>
<option <?= $data['type']=="Patent"?'selected':'' ?>>Patent</option>
<option <?= $data['type']=="Book"?'selected':'' ?>>Book</option>
<option <?= $data['type']=="Award"?'selected':'' ?>>Award</option>
</select>

<button name="update" class="btn btn-success">Update Submission</button>
<a href="manage_submissions.php" class="btn btn-secondary ms-2">Cancel</a>
</form>
</div>

</body>
</html>
