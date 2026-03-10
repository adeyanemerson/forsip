<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>ForSip</title>
<style>
body{
font-family:Arial;
background:#0f172a;
color:white;
margin:0;
}

.sidebar{
width:220px;
height:100vh;
background:#1e293b;
position:fixed;
padding:20px;
}

.sidebar h2{
color:#38bdf8;
}

.content{
margin-left:240px;
padding:40px;
}

.card{
background:#1e293b;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}
</style>
</head>

<body>

<div class="sidebar">
<h2>ForSip</h2>

<p>Dashboard</p>
<p>Buat Surat</p>
<p>Data Surat</p>
<p>Pengaturan</p>
</div>

<div class="content">

<div class="card">
<h1>Dashboard ForSip</h1>
<p>Sistem Format Arsip BBPOM Pangkalpinang</p>
</div>

</div>

</body>
</html>
