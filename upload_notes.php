<?php
include 'db.php';

if(isset($_POST['upload'])){

$subject = $_POST['subject'];
$note_text = $_POST['note_text'];

$fileName = $_FILES['file']['name'];
$tmpName = $_FILES['file']['tmp_name'];

if($fileName != ""){

$fileName = str_replace(" ","_",$fileName);

$target = "uploads/".$fileName;

if(move_uploaded_file($tmpName,$target)){

mysqli_query($conn,"INSERT INTO notes(subject,file,note_text)
VALUES('$subject','$fileName','$note_text')");

echo "<script>alert('Upload Successful');</script>";

}else{

echo "<script>alert('Upload Failed');</script>";

}

}else{

mysqli_query($conn,"INSERT INTO notes(subject,file,note_text)
VALUES('$subject','','$note_text')");

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Notes</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>


<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="index.php">
📚 Study Tracker
</a>

<div>

<a href="index.php" class="btn btn-outline-light btn-sm">Home</a>

<a href="upload_notes.php" class="btn btn-outline-light btn-sm">Upload</a>

<a href="view_notes.php" class="btn btn-outline-light btn-sm">View Notes</a>

<a href="planner.php" class="btn btn-outline-light btn-sm">Planner</a>

</div>

</div>
</nav>

<div class="container mt-4">

<h2>Upload Notes</h2>

<form method="POST" enctype="multipart/form-data">

<label>Subject</label>
<input type="text" name="subject" class="form-control" required>

<br>

<label>Title / Notes</label>
<textarea name="note_text" class="form-control"></textarea>
<small id="charCount">0 characters</small>
<script>
const textarea = document.querySelector("textarea");
const counter = document.getElementById("charCount");

textarea.addEventListener("input", function(){
counter.innerText = textarea.value.length + " characters";
});
</script>

<br>

<label>Upload File (PDF / DOC / PPT / ZIP)</label>
<input type="file" name="file" class="form-control">

<br>

<button type="submit" name="upload" class="btn btn-primary">Upload</button>

</form>

</body>
</html>