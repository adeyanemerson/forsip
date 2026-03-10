<?php
session_start();

if(isset($_POST['login'])){
$user=$_POST['user'];
$pass=$_POST['pass'];

if($user=="admin" && $pass=="admin"){
$_SESSION['user']=$user;
header("Location:index.php");
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login ForSip</title>

<style>

body{
background:#020617;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:Arial;
color:white;
}

.box{
background:#1e293b;
padding:40px;
border-radius:10px;
width:300px;
text-align:center;
}

input{
width:100%;
padding:10px;
margin-top:10px;
}

button{
width:100%;
padding:10px;
margin-top:15px;
background:#38bdf8;
border:none;
}

</style>

</head>

<body>

<div class="box">

<h2>ForSip</h2>
<p>Format Arsip BBPOM</p>

<form method="POST">

<input name="user" placeholder="Username">
<input type="password" name="pass" placeholder="Password">

<button name="login">Login</button>

</form>

</div>

</body>
</html>
