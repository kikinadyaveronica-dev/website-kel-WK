<?php
$koneksi = new mysqli("localhost", "root", "", "db_kelurahanWK");

// Buat folder upload jika belum ada
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// === HANDLE DELETE ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $result = $koneksi->query("SELECT file_path FROM berita WHERE id = $id");
    if ($result && $row = $result->fetch_assoc()) {
        $filePath = $row['file_path'];
        if (file_exists($filePath)) unlink($filePath);
    }
    $koneksi->query("DELETE FROM berita WHERE id = $id");
    header("Location: tambah_berita.php");
    exit;
}

// === HANDLE EDIT ===
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $koneksi->query("SELECT * FROM berita WHERE id = $id");
    $editData = $res->fetch_assoc();
}

// === HANDLE SIMPAN / UPDATE ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $tanggal = $_POST['tanggal_posting'];
    $filePath = null;

    // Upload file jika ada
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $namaFile = basename($_FILES['file']['name']);
        $filePath = $uploadDir . time() . '_' . $namaFile;
        move_uploaded_file($_FILES['file']['tmp_name'], $filePath);
    }

    if (!empty($_POST['id'])) {
        // UPDATE
        $id = $_POST['id'];
        if ($filePath) {
            $koneksi->query("UPDATE berita SET judul='$judul', konten='$konten', tanggal_posting='$tanggal', file_path='$filePath' WHERE id=$id");
        } else {
            $koneksi->query("UPDATE berita SET judul='$judul', konten='$konten', tanggal_posting='$tanggal' WHERE id=$id");
        }
    } else {
        // INSERT
        $koneksi->query("INSERT INTO berita (judul, konten, file_path, tanggal_posting) VALUES ('$judul', '$konten', '$filePath', '$tanggal')");
    }

    header("Location: tambah_berita.php");
    exit;
}

// === LOAD SEMUA DATA BERITA ===
$data = $koneksi->query("SELECT * FROM berita ORDER BY tanggal_posting DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3><?= $editData ? 'Edit' : 'Form Tambah' ?> Berita</h3>
    <form action="tambah_berita.php" method="POST" enctype="multipart/form-data">
        <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required value="<?= $editData['judul'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Isi Berita</label>
            <textarea name="konten" class="form-control" rows="5" required><?= $editData['konten'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload File (PDF, DOC, dll)</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
            <?php if (!empty($editData['file_path'])): ?>
                <small>File saat ini: <a href="<?= $editData['file_path'] ?>" target="_blank">Lihat</a></small>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Posting</label>
            <input type="date" name="tanggal_posting" class="form-control" required value="<?= $editData['tanggal_posting'] ?? '' ?>">
        </div>
        <button type="submit" class="btn btn-warning"><?= $editData ? 'Update' : 'Simpan' ?></button>
        <a href="tambah_berita.php" class="btn btn-secondary">Batal</a>
    </form>

    <hr class="my-5">
    <h4>Daftar Berita</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Isi</th>
                <th>File</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['konten'])) ?></td>
                <td>
                    <?php if (!empty($row['file_path'])): ?>
                        <a href="<?= $row['file_path'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                        <a href="<?= $row['file_path'] ?>" download class="btn btn-sm btn-success">Unduh</a>
                    <?php else: ?>
                        <span class="text-muted">Tidak ada</span>
                    <?php endif; ?>
                </td>
                <td><?= $row['tanggal_posting'] ?></td>
                <td>
                    <a href="tambah_berita.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="tambah_berita.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
