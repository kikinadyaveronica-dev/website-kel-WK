<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struktur Organisasi | Kelurahan Wirakarya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <style>
        /* CSS Kustom untuk Struktur Organisasi yang Diperbarui */
        :root {
            --primary-color: #198754; /* Green: Main Kelurahan theme */
            --secondary-color: #0d6efd; /* Blue: Lurah/Chief level */
            --tertiary-color: #ffc107; /* Yellow: Secretariat level */
            --section-color: #28a745; /* Dark Green: Section level */
            --background-color: #f3f7f5;
            --line-color: #adb5bd;
            --footer-bg: #111;
        }
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 85px;
            background-color: var(--background-color);
        }

        /* Navbar & Header (Consistent Styling) */
        .navbar-brand .subtext {
            font-size: 0.75rem !important;
        }
        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }
        .page-header {
            background: linear-gradient(90deg, var(--secondary-color) 0%, #00a4d8 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 50px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        /* Organisasi Chart Styling */
        .org-chart {
            text-align: center;
        }

        /* Card Node */
        .org-node {
            display: inline-block;
            margin: 15px 10px;
            padding: 15px 25px;
            min-width: 200px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            background-color: white;
            text-decoration: none;
            color: var(--text-color);
            border: 2px solid transparent;
        }
        .org-node:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        /* Node Colors */
        .chief {
            border-color: var(--secondary-color);
            background-color: #eaf3ff;
            color: var(--secondary-color);
        }
        .secretary {
            border-color: var(--tertiary-color);
            background-color: #fffbe6;
            color: #d8a000;
        }
        .section-head {
            border-color: var(--section-color);
            background-color: #ebf5ee;
            color: var(--section-color);
        }
        
        /* Text Styling */
        .org-node .position {
            font-weight: 700;
            font-size: 1.15rem;
            line-height: 1.2;
        }
        .org-node .name {
            font-size: 0.85rem;
            margin-top: 5px;
            opacity: 0.9;
        }

        /* Connector Lines */
        .connector-v {
            width: 3px;
            height: 30px;
            background-color: var(--line-color);
            margin: 0 auto;
        }
        .connector-v-short {
            width: 3px;
            height: 20px;
            background-color: var(--line-color);
            margin: 0 auto;
        }

        /* Horizontal Level Container */
        #section-level {
            position: relative;
            padding-top: 30px; /* Space for lines */
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        
        /* Horizontal Line at Section Level */
        #section-level::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20%; /* Sesuaikan sesuai kebutuhan layout */
            right: 20%; /* Sesuaikan sesuai kebutuhan layout */
            height: 3px;
            background-color: var(--line-color);
            z-index: 1;
        }

        /* Vertical lines connecting to horizontal line */
        #section-level .col-lg-3 {
            position: relative;
        }
        #section-level .col-lg-3::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 30px; /* Dari garis horizontal ke node */
            background-color: var(--line-color);
            z-index: 1;
        }
        #section-level .org-node {
            margin-top: 30px; /* Jarak dari garis ke node */
            z-index: 2;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-success d-flex align-items-center" href="index.html">
            <img src="logollg.png" alt="Logo" width="40" height="40" class="me-2">
            <div>
                <span class="main-text fw-bold text-success">Kelurahan Wirakarya</span>
                <span class="subtext small text-muted">Kecamatan Lubuklinggau Timur II</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.html"><i class="bi bi-house-door me-1"></i> Beranda</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link active dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-building me-1"></i> Profil Kelurahan
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="profilDropdown">
                        <li><a class="dropdown-item" href="profil_kelurahan.php"><i class="bi bi-images me-2"></i> Galeri</a></li>
                        <li><a class="dropdown-item" href="visi_misi.php"><i class="bi bi-flag-fill me-2"></i> Visi & Misi</a></li>
                        <li><a class="dropdown-item active bg-success text-white" href="struktur_organisasi.php"><i class="bi bi-diagram-3-fill me-2"></i> Struktur Organisasi</a></li>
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
                <li class="nav-item"><a class="nav-link" href="berita_list.php"><i class="bi bi-newspaper me-1"></i> Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="Kontak.php"><i class="bi bi-headset me-1"></i> Kontak</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-success btn-sm rounded-pill px-3" href="login.php" title="Login Petugas">
                        <i class="bi bi-person-circle me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="page-header">
    <div class="container text-center">
        <h1 class="display-4 fw-bold"><i class="bi bi-diagram-3-fill me-2"></i> Struktur Organisasi</h1>
        <p class="lead text-white-75">Kelurahan Wirakarya - Tata Kelola Pemerintahan</p>
    </div>
</header>

<div class="container org-chart">
    <h2 class="text-center mb-5 text-secondary fw-bold">Diagram Struktur Organisasi Kelurahan Wirakarya</h2>
    
    <div class="row justify-content-center">
        <div class="col-12">
            <a href="biodata_lurah.php" class="org-node chief">
                <i class="bi bi-person-workspace fs-3 text-secondary mb-2"></i>
                <div class="position">LURAH</div>
                <div class="name">Kepala Pemerintahan Kelurahan</div>
            </a>
        </div>
    </div>

    <div class="connector-v"></div>

    <div class="row justify-content-center">
        <div class="col-12">
            <a href="biodata_sekretaris.php" class="org-node secretary">
                <i class="bi bi-file-earmark-text fs-3 text-warning mb-2"></i>
                <div class="position">SEKRETARIS KELURAHAN</div>
                <div class="name">Pelaksana Administrasi & Keuangan</div>
            </a>
        </div>
    </div>

    <div class="connector-v-short"></div>
    
    <div class="row justify-content-center" id="section-level">
        
        <div class="col-lg-3 col-md-6 col-sm-12">
            <a href="biodata_kasi_pemerintahan.php" class="org-node section-head">
                <i class="bi bi-patch-check fs-3 text-success mb-2"></i>
                <div class="position">KASI PEMERINTAHAN</div>
                <div class="name">Tugas Umum & Tata Ruang</div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12">
            <a href="biodata_kasi_kesejahteraan.php" class="org-node section-head">
                <i class="bi bi-heart-pulse fs-3 text-success mb-2"></i>
                <div class="position">KASI KESEJAHTERAAN</div>
                <div class="name">Sosial & Pelayanan Publik</div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12">
            <a href="biodata_kasi_pemberdayaan.php" class="org-node section-head">
                <i class="bi bi-cash-coin fs-3 text-success mb-2"></i>
                <div class="position">KASI PEMBERDAYAAN</div>
                <div class="name">Ekonomi & Kemasyarakatan</div>
            </a>
        </div>

    </div>
    
    <div class="row justify-content-center mt-5">
        <div class="col-lg-8">
            <p class="small text-muted border-top pt-3">
                *Struktur ini menggambarkan alur komando dan koordinasi. Klik pada setiap jabatan untuk melihat biodata atau deskripsi tugas utama yang bersangkutan.
            </p>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-white mt-5" style="background-color: #343a40;">
    <div class="container">
        <p class="mb-0 fw-bold">&copy; <?= date('Y') ?> Kelurahan Wirakarya</p>
        <p class="small mb-0">Pemerintah Kelurahan Lubuklinggau Timur II</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>