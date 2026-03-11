<?php
include 'db.php';

$query = "SELECT * FROM subjects";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>

<head>

<title>View Subjects</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="d-flex">

<!-- Sidebar -->

<div class="bg-dark text-white p-3" style="width:220px;height:100vh;">

<h4 class="text-center">📚 Study Tracker</h4>

<hr>

<a href="index.php" class="text-white d-block mb-3">Dashboard</a>

<a href="add_subject.php" class="text-white d-block mb-3">Add Subject</a>

<a href="view_subjects.php" class="text-white d-block mb-3">View Subjects</a>

<a href="upload_notes.php" class="text-white d-block mb-3">Upload Notes</a>

<a href="view_notes.php" class="text-white d-block mb-3">View Notes</a>

<a href="planner.php" class="text-white d-block mb-3">Study Planner</a>

<a href="logout.php" class="text-white d-block">Logout</a>

</div>

<!-- Main Content -->

<div class="container mt-5">

<h2 class="text-center mb-4">Subjects List</h2>

<table class="table table-bordered text-center">

<tr class="table-dark">

<th>ID</th>
<th>Subject</th>
<th>Teacher</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['subject_name']; ?></td>
<td><?php echo $row['teacher']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<a href="edit_subject.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete_subject.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>