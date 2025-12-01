<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "db_kelurahan");
$id = $_GET['id'];

if ($_SESSION['role'] === 'kelurahan') {
    $koneksi->query("UPDATE laporan SET status_kelurahan='Sudah Dibaca' WHERE id=$id");
    header("Location: dashboard_kelurahan.php");
} elseif ($_SESSION['role'] === 'kecamatan') {
    $koneksi->query("UPDATE laporan SET status_kecamatan='Sudah Dibaca' WHERE id=$id");
    header("Location: dashboard_kecamatan.php");
}
?>
