<?php session_start(); if(!isset($_SESSION["role"])||$_SESSION["role"]!=="guru"){header("Location: login.php");exit;}?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Dashboard Guru</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container"><h1>Halo, <?php echo $_SESSION["nama"]; ?> (Guru)</h1><a class="btn outline" href="logout.php">Logout</a></div></body></html>
