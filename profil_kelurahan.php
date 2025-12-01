<?php
// PHP SCRIPT
// Asumsi koneksi.php berisi: $conn = new mysqli("localhost", "root", "", "db_kelurahanWK");
include 'koneksi.php'; 

// Cek koneksi (penting)
if (mysqli_connect_error()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$query = "SELECT * FROM profil_kelurahan ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Profil Kelurahan | Wirakarya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #198754; /* Success Green */
            --dark-color: #004d1f; /* Darker Green for Footer */
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            padding-top: 75px; /* Adjust for fixed-top navbar */
        }
        .navbar {
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-brand span.subtext {
            display: block;
            font-size: 0.85rem;
            color: #6c757d;
            line-height: 1.2;
        }
        .nav-link.active {
            font-weight: 600;
            color: var(--primary-color) !important;
        }

        /* Content Styling */
        .section-title {
            font-weight: 700;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 10px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            height: 3px;
            width: 80px;
            background-color: var(--primary-color);
            border-radius: 5px;
        }

        /* Card & Carousel */
        .card-profile {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card-profile:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        .card-profile .carousel-inner {
            border-radius: 1rem 1rem 0 0;
            overflow: hidden;
        }
        .carousel-item img {
            height: 280px; /* Diperbesar sedikit */
            object-fit: cover;
            width: 100%;
        }
        .card-title {
            font-weight: 600;
            color: #333;
        }

        /* Footer Styling (Added) */
        footer {
            background-color: var(--dark-color);
        }
        .footer-link, .footer-link:hover {
            color: #ddd;
            text-decoration: none;
        }
        .footer-link:hover {
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-success d-flex align-items-center" href="index.html">
            <img src="logollg.png" alt="Logo" width="40" height="40" class="me-2">
            <div>
                <span class="main-text fw-bold text-success">Kelurahan Wirakarya</span>
                <span class="subtext">Kecamatan Lubuklinggau Timur II</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.html"><i class="bi bi-house-door me-1"></i> Beranda</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-building me-1"></i> Profil Kelurahan
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="profilDropdown">
                        <li><a class="dropdown-item active bg-success text-white" href="profil_kelurahan.php"><i class="bi bi-images me-2"></i> Galeri</a></li>
                        <li><a class="dropdown-item" href="visi_misi.php"><i class="bi bi-flag-fill me-2"></i> Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="struktur_organisasi.php"><i class="bi bi-diagram-3-fill me-2"></i> Struktur Organisasi</a></li>
                        <li><a class="dropdown-item" href="data_kependudukan.php"><i class="bi bi-people-fill me-2"></i> Data Kependudukan</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="layananDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bar-chart me-1"></i> Layanan
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="layananDropdown">
                        <li><a class="dropdown-item fw-bold text-success" href="layanan.php">Semua Layanan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Register KTP</a></li>
                        <li><a class="dropdown-item" href="#">Surat Keterangan Usaha</a></li>
                        <li><a class="dropdown-item" href="#">Pengantar SKCK</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="berita_list.php"><i class="bi bi-newspaper me-1"></i> Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Kontak.php"><i class="bi bi-headset me-1"></i> Kontak</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-success btn-sm rounded-pill px-3" href="login.php" title="Login Petugas">
                        <i class="bi bi-person-circle me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-navbar-space py-5">
    <h2 class="section-title text-center mb-5" data-aos="fade-down">
        <i class="bi bi-images me-2"></i> Galeri Profil Kelurahan Wirakarya
    </h2>

    <div class="row g-4">
        <?php 
        $index = 0;
        if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)): 
                // Pastikan kolom 'gambar' ada dan tidak kosong
                $gambarList = !empty($row['gambar']) ? explode(',', $row['gambar']) : [];
        ?>
                <div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                    <div class="card card-profile h-100">
                        
                        <?php if (!empty($gambarList)): ?>
                        <div id="carousel<?= $index ?>" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($gambarList as $i => $gambar): 
                                    $path = 'uploads/' . trim($gambar);
                                ?>
                                    <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                                        <img src="<?= $path ?>" class="d-block w-100" alt="Gambar <?= $i + 1 ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (count($gambarList) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $index ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $index ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                            <div class="p-5 text-center bg-light text-muted" style="min-height: 280px; display: flex; align-items: center; justify-content: center; border-radius: 1rem 1rem 0 0;">
                                <i class="bi bi-image-fill fs-3 me-2"></i> Tidak Ada Gambar Tersedia
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title text-success"><?= htmlspecialchars($row['nama_kelurahan']) ?></h5>
                            <p class="card-text text-muted small"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                        </div>
                    </div>
                </div>
        <?php 
            $index++;
            endwhile; 
        else:
        ?>
        <div class="col-12 text-center py-5">
            <div class="alert alert-info" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i> Maaf, belum ada data profil kelurahan yang tersedia saat ini.
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
---

<footer class="text-white mt-5 pt-5" style="background-color: var(--dark-color);">
    <div class="container pb-4">
        <div class="row">
            
            <div class="col-md-4 mb-4">
                <img src="logollg.png" alt="Logo Kelurahan" width="50" height="50" class="mb-2">
                <h5 class="fw-bold text-white mb-2">Kelurahan Wirakarya</h5>
                <p class="small text-muted">Kecamatan Lubuklinggau Timur II</p>
                <p class="small mb-1"><i class="bi bi-geo-alt-fill me-2 text-success"></i>Jalan Pelita No.0000</p>
                <p class="small mb-1"><i class="bi bi-telephone-fill me-2 text-success"></i>0821 2402 7953</p>
                <p class="small mb-1"><i class="bi bi-envelope-fill me-2 text-success"></i>Wirakarya@gmail.com</p>
            </div>
            
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-success mb-3">Tautan Cepat</h5>
                <ul class="list-unstyled small">
                    <li><a href="visi_misi.php" class="footer-link">Visi & Misi</a></li>
                    <li><a href="struktur_organisasi.php" class="footer-link">Struktur Organisasi</a></li>
                    <li><a href="layanan.php" class="footer-link">Layanan Publik</a></li>
                    <li><a href="Kontak.php" class="footer-link">Hubungi Kami</a></li>
                </ul>
            </div>
            
            <div class="col-md-4 mb-4 text-md-end">
                <h5 class="fw-bold text-success mb-3">Ikuti Kami</h5>
                <div class="d-flex justify-content-md-end justify-content-start mb-4">
                    <a href="#" class="text-white me-3 fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-4"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-4"><i class="bi bi-twitter"></i></a>
                </div>
                
                <h6 class="fw-bold text-white mb-2">Dikembangkan oleh</h6>
                <img src="aaac.png" alt="Logo UNPARI" width="100" class="img-fluid">
            </div>
        </div>
    </div>
    <div class="text-center py-3" style="background-color: #003d18;">
        <div class="container d-flex justify-content-between align-items-center flex-column flex-md-row">
            <span class="small text-muted">&copy; <?= date('Y') ?> Pemerintah Kota Lubuklinggau.</span>
            <a href="https://wa.me/6282124027953?text=Halo%20Admin%20Kelurahan%20Wirakarya" class="btn btn-outline-light btn-sm rounded-pill mt-2 mt-md-0" target="_blank">
                <i class="bi bi-whatsapp me-2"></i> Chat Admin
            </a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 800, // Durasi animasi
        once: true,    // Hanya dijalankan sekali
    });
</script>

</body>
</html>