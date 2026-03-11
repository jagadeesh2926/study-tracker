<?php
include 'db.php';

$id = $_GET['id'];

$query = "DELETE FROM subjects WHERE id='$id'";

mysqli_query($conn,$query);

header("Location: view_subjects.php");

?>