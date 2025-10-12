<?php
// Tampilkan error saat debugging (hapus di production)
error_reporting(E_ALL);
ini_set("display_errors", 1);

// Mulai session
session_start();
include "koneksi.php"; // pastikan koneksi $koneksi aktif

// Cek jika form dikirim dengan POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Ambil data dari form secara aman
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

    // Jika field kosong
    if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi!";
    } else {
        // Query user berdasarkan username
        $stmt = $koneksi->prepare("SELECT id, nama, username, password, role FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        // Cek apakah user ditemukan
        if ($user) {
            // ✅ Jika password di-hash pakai password_hash():
            if (password_verify($password, $user["password"])) {
                $valid = true;
            } 
            // ⚠️ Jika password di database masih plain text (sementara untuk testing):
            elseif ($password === $user["password"]) {
                $valid = true;
            } 
            else {
                $valid = false;
            }

            if ($valid) {
                $_SESSION["id"] = $user["id"];
                $_SESSION["nama"] = $user["nama"];
                $_SESSION["role"] = $user["role"];

                // Arahkan berdasarkan role
                if ($user["role"] == "admin") {
                    header("Location: dashboard_admin.php");
                } elseif ($user["role"] == "guru") {
                    header("Location: dashboard_guru.php");
                } else {
                    header("Location: dashboard_siswa.php");
                }
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login Study Notes</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="center">
    <form class="card" method="POST" action="">
        <h2>Login Study Notes</h2>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div>
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Login</button>
    </form>
</main>
<script src="assets/app.js"></script>
</body>
</html>