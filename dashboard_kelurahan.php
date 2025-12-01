<?php
session_start();
// PERBAIKAN: Menggunakan require_once agar koneksi database hanya dipanggil sekali
require_once 'koneksi.php'; 

// Cek sesi login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Kelurahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            display: flex;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #198754;
            color: white;
            padding-top: 1rem;
            position: fixed;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #157347;
        }
        .content {
            margin-left: 250px;
            padding: 2rem;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="text-center mb-4">Admin Kelurahan</h5>
    <a href="dashboard_admin.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="tambah_profil.php"><i class="bi bi-building-add me-2"></i>Tambah Profil</a>
    
    
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<div class="content">
    <h3>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></h3>

   
        

</div>

</body>
</html>