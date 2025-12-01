<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "db_kelurahanWK");

$username = $_POST['username'];
$password = $_POST['password'];

$query = $koneksi->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$query->bind_param("ss", $username, $password);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // Arahkan ke dashboard sesuai role
    if ($user['role'] === 'kelurahan') {
        header("Location: dashboard_kelurahan.php");
    } elseif ($user['role'] === 'rt') {
        header("Location: dashboard_rt.php");
    } elseif ($user['role'] === 'kecamatan') {
        header("Location: dashboard_kecamatan.php");
    }
    exit;
} else {
    header("Location: login.php?error=Username atau password salah.");
    exit;
}
?>
