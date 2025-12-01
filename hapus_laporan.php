<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "db_kelurahan");

$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM laporan WHERE id='$id'")->fetch_assoc();
if ($data && file_exists($data['file_path'])) {
    unlink($data['file_path']);
}

$koneksi->query("DELETE FROM laporan WHERE id='$id'");
header("Location: dashboard_rt.php");
exit();
?>
