<?php
// Pengaturan bawaan dari XAMPP
$host = "localhost";
$user = "root";     // Username default phpMyAdmin
$pass = "";         // Password default phpMyAdmin (dibiarkan kosong)
$db   = "db_jwp"; // Nama database yang kita buat tadi

// Membuat jembatan koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah jembatan berhasil dibangun
if (!$koneksi) {
    die("Aduh, Koneksi gagal: " . mysqli_connect_error());
}
?>