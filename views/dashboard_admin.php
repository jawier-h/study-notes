<?php session_start(); if(!isset($_SESSION["role"])||$_SESSION["role"]!=="admin"){header("Location: login.php");exit;}?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Dashboard Admin</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container"><h1>Halo, <?php echo $_SESSION["nama"]; ?> (Admin)</h1>
<a class="btn" href="tambah_user.php">Tambah Akun</a> <a class="btn outline" href="logout.php">Logout</a></div></body></html>
