<?php
$koneksi = new mysqli("localhost","root","","study_notes");
if($koneksi->connect_error){die("Koneksi gagal: ".$koneksi->connect_error);}
?>
