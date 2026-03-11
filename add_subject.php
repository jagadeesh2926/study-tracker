<?php
include 'db.php';

if(isset($_POST['submit'])){

$subject = $_POST['subject'];
$teacher = $_POST['teacher'];
$status = $_POST['status'];

$query = "INSERT INTO subjects(subject_name, teacher, status)
VALUES('$subject','$teacher','$status')";

mysqli_query($conn,$query);

echo "Subject Added Successfully!";

}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Add Subject</title>
</head>

<body>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">
📚 Study Tracker
</a>

<div>

<a href="index.php" class="btn btn-outline-light btn-sm">Home</a>

<a href="add_subject.php" class="btn btn-outline-light btn-sm">Add Subject</a>

<a href="view_subjects.php" class="btn btn-outline-light btn-sm">Subjects</a>

<a href="upload_notes.php" class="btn btn-outline-light btn-sm">Upload Notes</a>

<a href="view_notes.php" class="btn btn-outline-light btn-sm">View Notes</a>

<a href="planner.php" class="btn btn-outline-light btn-sm">Planner</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</div>

</nav>

<div class="container mt-4">
<h2>Add Subject</h2>

<form method="POST">

Subject Name:<br>
<input type="text" name="subject"><br><br>

Teacher Name:<br>
<input type="text" name="teacher"><br><br>

Status:<br>
<select name="status">
<option>Completed</option>
<option>Ongoing</option>
<option>Not Started</option>
</select>

<br><br>

<input type="submit" name="submit" value="Add Subject">

</form>

</body>
</html>