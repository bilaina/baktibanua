<?php
$host = "localhost";
$user = "root";
$pass = ""; // Jika pakai Laragon/XAMPP standar, ini kosongkan
$db   = "db_baktibanua";

// Perintah untuk menyambungkan ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>