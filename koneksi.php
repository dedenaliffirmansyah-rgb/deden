<?php
$host = "127.0.0.1";
$user = "root";
$pass = "root"; // ← ISI sesuai password MySQL kamu
$db   = "db_peminjaman";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
