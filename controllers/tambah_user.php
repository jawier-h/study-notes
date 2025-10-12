<?php session_start(); include "koneksi.php";
if(!isset($_SESSION["role"])||$_SESSION["role"]!=="admin"){header("Location: login.php");exit;}
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $nama=$_POST["nama"]; $username=$_POST["username"]; $password=$_POST["password"]; $role=$_POST["role"];
 $cek=$koneksi->prepare("SELECT id FROM users WHERE username=?"); $cek->bind_param("s",$username); $cek->execute();
 if($cek->get_result()->num_rows>0){$pesan="❌ Username sudah digunakan";}
 else{$hash=password_hash($password,PASSWORD_DEFAULT);
   $ins=$koneksi->prepare("INSERT INTO users(nama,username,password,role)VALUES(?,?,?,?)");
   $ins->bind_param("ssss",$nama,$username,$hash,$role);
   $pesan=$ins->execute()?"✅ Akun berhasil dibuat":"❌ Gagal: ".$koneksi->error;}
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Tambah Akun</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container"><h2>Tambah Akun</h2><?php if(!empty($pesan)) echo "<p class='msg'>$pesan</p>"; ?>
<form method="post" class="card small"><input name="nama" placeholder="Nama" required>
<input name="username" placeholder="Username" required><input type="password" name="password" placeholder="Password" required>
<select name="role"><option value="">--Pilih Role--</option><option value="guru">Guru</option><option value="siswa">Siswa</option></select>
<button type="submit">Tambah</button></form><p><a href="dashboard_admin.php">Kembali</a></p></div></body></html>
