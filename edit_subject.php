<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM subjects WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$subject = $_POST['subject'];
$teacher = $_POST['teacher'];
$status = $_POST['status'];

mysqli_query($conn,"UPDATE subjects SET subject_name='$subject', teacher='$teacher', status='$status' WHERE id='$id'");

header("Location: view_subjects.php");

}

?>

<form method="POST">

Subject:<br>
<input type="text" name="subject" value="<?php echo $row['subject_name']; ?>"><br><br>

Teacher:<br>
<input type="text" name="teacher" value="<?php echo $row['teacher']; ?>"><br><br>

Status:<br>
<input type="text" name="status" value="<?php echo $row['status']; ?>"><br><br>

<input type="submit" name="update" value="Update">

</form>