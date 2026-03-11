<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
header("Location: login.php");
}

# Total Subjects
$totalQuery = mysqli_query($conn,"SELECT COUNT(*) as total FROM subjects");
$totalData = mysqli_fetch_assoc($totalQuery);
$totalSubjects = $totalData['total'];

# Completed Subjects
$completedQuery = mysqli_query($conn,"SELECT COUNT(*) as total FROM subjects WHERE status='Completed'");
$completedData = mysqli_fetch_assoc($completedQuery);
$completedSubjects = $completedData['total'];

# Ongoing Subjects
$ongoingQuery = mysqli_query($conn,"SELECT COUNT(*) as total FROM subjects WHERE status='Ongoing'");
$ongoingData = mysqli_fetch_assoc($ongoingQuery);
$ongoingSubjects = $ongoingData['total'];
?>

<!DOCTYPE html>
<html>

<head>

<title>Study Tracker</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

<div class="container text-center mt-5" style="flex:1;">

<h1>Jagadeesh Study Tracker</h1>
<div class="row text-center mt-4">

<div class="col-md-4">
<div class="card shadow">
<div class="card-body">

<h5>Total Subjects</h5>
<h2>3</h2>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow">
<div class="card-body">

<h5>Total Notes</h5>
<h2>10</h2>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow">
<div class="card-body">

<h5>Programs</h5>
<h2>20</h2>

</div>
</div>
</div>

</div>

<br>

<!-- Dashboard Cards -->

<div class="row justify-content-center mt-4">

<div class="col-md-3">
<div class="card text-center p-3">
<h5>Total Subjects</h5>
<h2><?php echo $totalSubjects; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card text-center p-3">
<h5>Completed</h5>
<h2><?php echo $completedSubjects; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card text-center p-3">
<h5>Ongoing</h5>
<h2><?php echo $ongoingSubjects; ?></h2>
</div>
</div>

</div>

<br><br>

<a href="add_subject.php" class="btn btn-primary btn-lg">Add Subject</a>

<a href="view_subjects.php" class="btn btn-success btn-lg">View Subjects</a>

<br><br>

<!-- Chart -->

<div class="row justify-content-center mt-5">
<div class="col-md-6">
<canvas id="progressChart"></canvas>
</div>
</div>

<br>

<footer>
<p>© 2026 Jagadeesh Study Tracker</p>
</footer>

</div>

</div>

<script>

var completed = <?php echo $completedSubjects; ?>;
var ongoing = <?php echo $ongoingSubjects; ?>;

var ctx = document.getElementById('progressChart').getContext('2d');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['Completed Subjects', 'Ongoing Subjects'],
datasets: [{
label: 'Study Progress',
data: [completed, ongoing],
backgroundColor: [
'#28a745',
'#007bff'
],
borderRadius: 8
}]
},
options: {
responsive: true,
plugins: {
legend: {
display: false
}
},
scales: {
y: {
beginAtZero: true,
ticks: {
stepSize: 1
}
}
}
}
});

</script>

</body>

</html>