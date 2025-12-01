<?php
$host = "localhost";       // Sesuaikan jika berbeda
$user = "root";            // Username database MySQL kamu
$pass = "";                // Password database MySQL kamu
$db   = "db_kelurahanwk";    // Nama database

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
