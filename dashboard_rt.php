<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'rt') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard RT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-success text-white p-3" style="width: 250px; height: 100vh;">
        <h4>RT - <?= htmlspecialchars($_SESSION['username']); ?></h4>
        <ul class="nav flex-column mt-4">
            <li class="nav-item mb-2"><a href="#" class="nav-link text-white">Dashboard</a></li>
            <li class="nav-item mb-2"><a href="#form-lapor" class="nav-link text-white">E-Lapor</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-white">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    

    <div class="p-4 w-100">
        <h2>Dashboard RT</h2>
        <p>Selamat datang, Ketua RT <?= htmlspecialchars($_SESSION['username']); ?></p>
<hr>
<h4>Daftar Laporan Anda</h4>
<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th>Deskripsi</th>
      <th>File</th>
      <th>Tanggal</th>
      <th>Status Tanggapan</th>
    </tr>
  </thead>
  <tbody>
    <?php
    include 'koneksi.php';
    $username = $_SESSION['username'];
    $result = mysqli_query($conn, "SELECT * FROM laporan WHERE email_pengirim = '$username' ORDER BY tanggal_lapor DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        $status = $row['status_ditanggapi'] ? "✅ Sudah Ditanggapi" : "⌛ Menunggu Tanggapan";
        echo "<tr>
                <td>{$row['deskripsi']}</td>
                <td><a href='uploads/{$row['file_laporan']}' target='_blank'>Lihat File</a></td>
                <td>{$row['tanggal_lapor']}</td>
                <td>{$status}</td>
              </tr>";
    }
    ?>
  </tbody>
</table>

        <hr>
        <h4 id="form-lapor">Form E-Lapor</h4>
        <!-- Tambahkan di dalam form RT -->
<form action="proses_lapor.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Nama Pengirim</label>
        <input type="text" name="nama_pengirim" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email Pengirim</label>
        <input type="email" name="email_pengirim" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi Laporan</label>
        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
        <label>Unggah File (PDF, JPG, PNG)</label>
        <input type="file" name="file_laporan" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>
    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
</form>

    </div>
</div>
</body>
</html>
