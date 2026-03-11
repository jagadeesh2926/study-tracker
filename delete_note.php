<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT file FROM notes WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$file = $row['file'];

if($file != ""){
unlink("uploads/".$file);
}

mysqli_query($conn,"DELETE FROM notes WHERE id='$id'");

header("Location:view_notes.php");
?>