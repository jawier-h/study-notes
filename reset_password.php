<?php include "koneksi.php"; $new=password_hash("123",PASSWORD_DEFAULT);
$koneksi->query("UPDATE users SET password=\'".$koneksi->real_escape_string($new)."\'"); echo "✅ Password direset ke 123"; ?>
