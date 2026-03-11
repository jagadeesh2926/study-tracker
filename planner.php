<?php
include 'db.php';

if(isset($_POST['add'])){
    
$task = $_POST['task'];
$date = $_POST['date'];

mysqli_query($conn,"INSERT INTO planner(task,date,status) VALUES('$task','$date','Pending')");

}

$result = mysqli_query($conn,"SELECT * FROM planner");
?>

<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<title>Study Planner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">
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

<h2 class="text-center mb-4">📅 Study Planner</h2>

<div class="card p-4 mb-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">Task</label>
<input type="text" name="task" class="form-control" required>

</div>

<div class="mb-3">

<label class="form-label">Date</label>
<input type="date" name="date" class="form-control" required>

</div>

<button type="submit" name="add" class="btn btn-primary">Add Task</button>

<a href="index.php" class="btn btn-secondary">Back</a>

</form>

</div>

<table class="table table-bordered text-center">

<tr class="table-dark">

<th>Task</th>
<th>Date</th>
<th>Status</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['task']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</body>

</html>