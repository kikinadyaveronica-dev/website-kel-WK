<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form E-Lapor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Form E-Lapor</h3>
    <form action="proses_lapor_kelurahan.php" method="POST" enctype="multipart/form-data">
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
        <button type="submit" class="btn btn-success">Kirim Laporan</button>
    </form>
</div>
</body>
</html>
