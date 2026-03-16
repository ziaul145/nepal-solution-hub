<?php
session_start();

$username="admin";
$password="1234";

if(isset($_POST['login'])){

$user=$_POST['username'];
$pass=$_POST['password'];

if($user==$username && $pass==$password){
$_SESSION['admin']=true;
header("Location: dashboard.php");
}else{
echo "Invalid Login";
}

}
?>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>