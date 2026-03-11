<?php
include 'db.php';
session_start();

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

$_SESSION['user']=$username;
header("Location:index.php");

}else{

echo "Invalid Login";

}

}
?>

<h2>Login</h2>

<form method="POST">

Username:<br>
<input type="text" name="username"><br><br>

Password:<br>
<input type="password" name="password"><br><br>

<input type="submit" name="login" value="Login">

</form>