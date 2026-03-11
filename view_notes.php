<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM notes");
?>

<!DOCTYPE html>
<html>

<head>

<title>Study Notes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Step 3: Icons Library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

<h2 class="text-center mb-4">Study Notes</h2>

<table class="table table-bordered">

<tr class="table-dark">
<th>Subject</th>
<th>Program / Notes</th>
<th>File</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['subject']; ?></td>

<td>
<?php
if($row['note_text']!=""){
echo "<pre>".$row['note_text']."</pre>";
}else{
echo "No text note";
}
?>
</td>

<td>

<?php if($row['file']!=""){ ?>

<a href="download.php?file=<?php echo $row['file']; ?>" 
class="btn btn-primary btn-sm">
<i class="fa fa-download"></i> Download
</a>

<?php } else { ?>

<span>No file</span>

<?php } ?>

<a href="delete_note.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirmDelete();">
<i class="fa fa-trash"></i> Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="index.php" class="btn btn-secondary">
<i class="fa fa-arrow-left"></i> Back
</a>

<script>

function confirmDelete(){

var pin = prompt("Enter your login PIN to delete:");

if(pin === "1234"){
return true;
}

else{
alert("Wrong PIN");
return false;
}

}

</script>

</body>

</html>