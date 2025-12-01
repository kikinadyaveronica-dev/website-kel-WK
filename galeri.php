<?php
// Koneksi ke Database
$koneksi = new mysqli("localhost", "root", "", "db_kelurahanWK");

if ($koneksi->connect_error) {
    // Jika koneksi gagal, tampilkan pesan error
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$status_message = ''; // Variabel untuk menampung pesan sukses/gagal

// --- Proses Tambah Galeri ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $koneksi->real_escape_string($_POST["judul"]);
    $deskripsi = $koneksi->real_escape_string($_POST["deskripsi"]);
    
    // Penanganan Upload File
    if (isset($_FILES['file_foto']) && $_FILES['file_foto']['error'] == 0) {
        $target_dir = "uploads/galeri/"; // Pastikan folder ini ada di server Anda
        $file_name = time() . "_" . basename($_FILES["file_foto"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Pengecekan dasar (Anda harus memperluas ini)
        $allow_types = array('jpg', 'png', 'jpeg', 'gif');
        if (!in_array($imageFileType, $allow_types)) {
            $status_message = "<div class='alert alert-danger'>Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.</div>";
        } elseif (move_uploaded_file($_FILES["file_foto"]["tmp_name"], $target_file)) {
            // Simpan data ke database
            $sql = "INSERT INTO galeri (judul, deskripsi, nama_file) VALUES ('$judul', '$deskripsi', '$file_name')";
            
            if ($koneksi->query($sql) === TRUE) {
                $status_message = "<div class='alert alert-success'>Foto **" . htmlspecialchars($judul) . "** berhasil diunggah dan disimpan.</div>";
            } else {
                $status_message = "<div class='alert alert-danger'>Error database: " . $koneksi->error . "</div>";
            }
        } else {
            $status_message = "<div class='alert alert-danger'>Maaf, terjadi kesalahan saat mengunggah file.</div>";
        }
    } else {
         $status_message = "<div class='alert alert-warning'>Harap pilih file foto untuk diunggah.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri | Dashboard Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #198754; /* Success Green */
            --sidebar-width: 260px;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--primary-color);
            padding-top: 20px;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 10px 20px;
            border-radius: 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: #146c43;
            color: white;
        }
        .sidebar .nav-link.active {
            background-color: white;
            color: var(--primary-color) !important;
            font-weight: 600;
            border-left: 5px solid #ffc107;
        }
        .sidebar-header {
            padding: 0 20px 20px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px 30px;
            transition: margin-left 0.3s;
        }

        /* Header Bar */
        .top-header {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="sidebar-header">
        <img src="logollg.png" alt="Logo" width="50" height="50" class="mb-2 rounded-circle border border-white">
        <h5 class="mb-0 text-white">ADMIN PANEL</h5>
        <p class="small text-white-50">Kelurahan Wirakarya</p>
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="dashboard_admin.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard Utama</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="manajemen_galeri.php"><i class="bi bi-images me-2"></i> Tambah Galeri</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-chat-dots me-2"></i> Data Kontak (Pesan)</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-person-badge me-2"></i> Data Pegawai</a>
        </li>
        <li class="nav-item mt-auto">
            <hr class="mx-3 text-white-50">
            <a class="nav-link" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>

<div class="main-content">
    
    <div class="top-header">
        <h3 class="fw-bold text-success mb-0">
            <i class="bi bi-images me-2"></i> Manajemen Galeri
        </h3>
        <span class="text-muted small">Halo, **Admin Wirakarya** | <i class="bi bi-calendar"></i> <?php echo date("d M Y"); ?></span>
    </div>

    <div class="content-area">
        <div class="card shadow-lg rounded-4 p-4">
            <h4 class="mb-4 text-primary fw-bold">Unggah Foto Kegiatan Baru</h4>
            
            <?= $status_message ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="judul" class="form-label fw-medium">Judul Foto / Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control rounded-3" id="judul" name="judul" required placeholder="Contoh: Gotong Royong Bersama Warga">
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-medium">Deskripsi Singkat</label>
                    <textarea class="form-control rounded-3" id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan secara singkat kegiatan ini..."></textarea>
                </div>
                <div class="mb-4">
                    <label for="file_foto" class="form-label fw-medium">Pilih File Foto <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="file_foto" name="file_foto" accept="image/*" required>
                    <small class="text-muted">Maksimal ukuran file: 5MB. Format: JPG/PNG.</small>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-success btn-lg shadow-sm">
                        <i class="bi bi-upload me-2"></i> Unggah & Simpan
                    </button>
                    <a href="#" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-list-ul me-2"></i> Kelola Semua Galeri
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>