<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "db_kelurahan");

$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM laporan WHERE id='$id'")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email_pengirim'];
    $deskripsi = $_POST['deskripsi'];
    $koneksi->query("UPDATE laporan SET email_pengirim='$email', deskripsi='$deskripsi' WHERE id='$id'");
    header("Location: dashboard_rt.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Edit Laporan</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email_pengirim" class="form-control" value="<?= $data['email_pengirim'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?= $data['deskripsi'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="dashboard_rt.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
