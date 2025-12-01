<?php
// PHP SCRIPT
// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "db_kelurahanWK");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Proses delete jika ada request
if (isset($_GET['hapus_id'])) {
    // Penggunaan prepared statement (direkomendasikan) atau setidaknya casting (seperti yang sudah ada)
    $id = (int)$_GET['hapus_id'];

    // Ambil nama file gambar supaya bisa dihapus dari folder
    $q = $koneksi->query("SELECT gambar FROM profil_kelurahan WHERE id=$id");
    if ($q && $q->num_rows > 0) {
        $data = $q->fetch_assoc();
        // Path disarankan menggunakan konstanta atau variabel global untuk konsistensi
        $upload_dir = 'uploads/';
        if (!empty($data['gambar']) && file_exists($upload_dir . $data['gambar'])) {
            unlink($upload_dir . $data['gambar']);
        }
    }

    // Hapus data dari database
    $koneksi->query("DELETE FROM profil_kelurahan WHERE id=$id");
    
    // Redirect dengan pesan sukses (menggunakan GET parameter)
    header("Location: tambah_profil.php?status=deleted");
    exit;
}

// Ambil data profil
$result = $koneksi->query("SELECT * FROM profil_kelurahan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil Kelurahan | Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #198754; /* Success Green */
            --light-bg: #f3f4f6;
        }
        body {
            background: var(--light-bg);
            font-family: 'Poppins', sans-serif;
        }
        .card-custom {
            border-radius: 1rem;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
        .table-img {
            width: 100px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            transition: transform 0.2s;
        }
        .table-img:hover {
            transform: scale(1.05);
        }
        .table-berita th, .table-berita td {
            vertical-align: middle;
        }
        .table-berita thead {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>

<header class="bg-white shadow-sm mb-4">
    <div class="container py-3">
        <h5 class="mb-0 text-success fw-bold">
            <i class="bi bi-gear-fill me-2"></i> Dashboard Admin Kelurahan Wirakarya
        </h5>
    </div>
</header>

<div class="container py-3">
    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'deleted'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-trash-fill me-2"></i> Data profil berhasil **dihapus**!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php // Tambahkan notifikasi lain seperti status=success atau status=updated jika ada di proses_tambah_profil.php ?>
    <?php endif; ?>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                <h4 class="text-center mb-4 text-success fw-bold">
                    <i class="bi bi-file-earmark-plus me-2"></i> Tambah Profil Kelurahan
                </h4>
                
                <form action="proses_tambah_profil.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama_kelurahan" class="form-label">Nama Kelurahan</label>
                        <input type="text" name="nama_kelurahan" class="form-control" placeholder="Contoh: Kelurahan Wirakarya" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tulis deskripsi lengkap mengenai kelurahan..." required></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="gambar" class="form-label">Upload Logo / Gambar Kelurahan</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        <small class="form-text text-muted">Hanya file gambar (JPG, PNG) yang diperbolehkan.</small>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                        <button type="submit" class="btn btn-success rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h4 class="mb-4 text-success text-center fw-bold">
                <i class="bi bi-list-columns-reverse me-2"></i> Data Profil yang Tersedia
            </h4>
            
            <div class="table-responsive card-custom p-3 bg-white">
                <table class="table table-hover table-berita mb-0">
                    <thead class="bg-success text-white">
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 20%;">Nama Kelurahan</th>
                            <th style="width: 35%;">Deskripsi Singkat</th>
                            <th style="width: 15%;">Gambar</th>
                            <th style="width: 25%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($row['nama_kelurahan']) ?></td>
                                    <td>
                                        <?= substr(nl2br(htmlspecialchars($row['deskripsi'])), 0, 100) . (strlen($row['deskripsi']) > 100 ? '...' : '') ?>
                                    </td>
                                    <td>
                                        <?php $image_path = 'uploads/' . htmlspecialchars($row['gambar']); ?>
                                        <?php if (!empty($row['gambar']) && file_exists($image_path)): ?>
                                            <a href="<?= $image_path ?>" target="_blank" title="Lihat Gambar Asli">
                                                <img src="<?= $image_path ?>" class="table-img" alt="Gambar Profil">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-danger small"><i class="bi bi-x-circle-fill"></i> Tidak Ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit_profil.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-2 text-white" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="tambah_profil.php?hapus_id=<?= $row['id'] ?>" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus profil <?= htmlspecialchars($row['nama_kelurahan']) ?>? Tindakan ini tidak dapat dibatalkan.');"
                                            title="Hapus">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data profil yang ditambahkan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>