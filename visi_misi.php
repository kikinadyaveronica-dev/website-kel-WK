<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Visi dan Misi | Kelurahan Wirakarya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <style>
        /* CSS Kustom yang Diperbarui */
        :root {
            --primary-green: #198754; /* Bootstrap Success */
            --light-green: #28a745; /* Aksen Hijau */
            --background-color: #f3f7f5; /* Background sangat lembut */
            --text-color: #495057;
        }
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 85px;
            background-color: var(--background-color);
        }
        
        /* Navbar */
        .navbar-brand .subtext {
            font-size: 0.75rem !important;
        }
        .nav-link.active {
            color: var(--primary-green) !important;
            font-weight: 600;
        }

        /* Header Section Style */
        .page-header {
            /* Gradien Hijau yang Lebih Dinamis */
            background: linear-gradient(90deg, var(--primary-green) 0%, #38a565 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 50px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }
        .page-header h1 {
            font-weight: 700;
        }

        /* Card Visi Style */
        .visi-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px 50px;
            /* Shadow dengan sedikit glow hijau */
            box-shadow: 0 0 25px rgba(25, 135, 84, 0.15);
            border-top: 6px solid var(--light-green); 
            margin-bottom: 50px;
            transition: transform 0.3s;
        }
        .visi-card:hover {
            transform: translateY(-3px);
        }
        .visi-card h2 {
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 25px;
        }
        .visi-card p {
            font-size: 1.4rem;
            font-style: italic;
            line-height: 1.7;
            color: var(--text-color);
            text-align: center;
            border: 1px solid var(--primary-green); /* Garis hijau yang tegas */
            background-color: #e6faee; /* Background sangat terang */
            padding: 30px;
            border-radius: 10px;
        }

        /* Misi Timeline Style */
        .misi-timeline {
            position: relative;
            padding: 0;
        }
        .misi-timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 4px; /* Garis lebih tebal */
            background: var(--primary-green); /* Garis warna hijau */
            border-radius: 2px;
        }
        .misi-timeline li {
            margin-bottom: 30px;
            position: relative;
            padding-left: 70px; /* Jarak lebih besar */
        }
        .misi-timeline li .icon-circle {
            position: absolute;
            left: 0;
            top: 0;
            width: 45px;
            height: 45px;
            background: var(--primary-green);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.4rem;
            z-index: 10;
            border: 6px solid var(--background-color); /* Memastikan lingkaran menonjol dari garis */
            box-shadow: 0 0 0 3px var(--light-green); /* Ringan di sekitar ikon */
        }
        .misi-timeline li h5 {
            font-weight: 600;
            color: var(--primary-green);
            margin-bottom: 5px;
        }
        .misi-timeline li p {
            color: var(--text-color);
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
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
                        <li><a class="dropdown-item active bg-success text-white" href="visi_misi.php"><i class="bi bi-flag-fill me-2"></i> Visi & Misi</a></li>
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
        <h1 class="display-4 fw-bold">Visi dan Misi</h1>
        <p class="lead text-white-75">Landasan dan Tujuan Pembangunan Kelurahan Wirakarya</p>
    </div>
</header>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="visi-card text-center">
                <i class="bi bi-flag-fill display-3 text-success mb-3"></i>
                <h2>Visi Kelurahan</h2>
                <p>
                    **“Mewujudkan Kelurahan Wirakarya yang Bersih, Tertib, Aman, Sejahtera, dan Berdaya Saing berbasis Pelayanan Publik yang Prima dan Partisipatif.”**
                </p>
                <small class="text-muted fst-italic">Visi ini merupakan komitmen dan cita-cita jangka panjang pemerintah kelurahan.</small>
            </div>
        </div>
    </div>
    
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <h3 class="text-center mb-5 text-success fw-bold">
                <i class="bi bi-list-task me-2"></i> Misi Kelurahan Wirakarya
            </h3>

            <ul class="misi-timeline">
                <li data-aos="fade-right" data-aos-delay="100">
                    <div class="icon-circle"><i class="bi bi-speedometer2"></i></div>
                    <h5>Meningkatkan Pelayanan Publik Prima</h5>
                    <p>Mewujudkan pelayanan yang cepat, tepat, dan transparan melalui digitalisasi untuk memenuhi kebutuhan masyarakat secara efisien dan akuntabel.</p>
                </li>
                <li data-aos="fade-right" data-aos-delay="200">
                    <div class="icon-circle"><i class="bi bi-people-fill"></i></div>
                    <h5>Mendorong Partisipasi Aktif Masyarakat</h5>
                    <p>Melibatkan masyarakat dan tokoh komunitas secara aktif dalam setiap tahapan pembangunan kelurahan, dari perencanaan hingga evaluasi (Musrenbangkel).</p>
                </li>
                <li data-aos="fade-right" data-aos-delay="300">
                    <div class="icon-circle"><i class="bi bi-tree-fill"></i></div>
                    <h5>Menjaga Kelestarian Lingkungan yang Bersih</h5>
                    <p>Komitmen terhadap program kebersihan, penghijauan, dan ketertiban lingkungan yang berkelanjutan untuk kenyamanan dan kesehatan bersama.</p>
                </li>
                <li data-aos="fade-right" data-aos-delay="400">
                    <div class="icon-circle"><i class="bi bi-cash-stack"></i></div>
                    <h5>Meningkatkan Kesejahteraan Ekonomi & Sosial</h5>
                    <p>Melaksanakan program pemberdayaan UMKM dan pelatihan keterampilan untuk menaikkan taraf hidup dan daya saing ekonomi warga.</p>
                </li>
                <li data-aos="fade-right" data-aos-delay="500">
                    <div class="icon-circle"><i class="bi bi-clipboard-check-fill"></i></div>
                    <h5>Membangun Tata Kelola Pemerintahan Akuntabel</h5>
                    <p>Menciptakan birokrasi kelurahan yang profesional, transparan, dan dapat dipertanggungjawabkan sesuai peraturan perundang-undangan.</p>
                </li>
            </ul>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-white mt-5" style="background-color: var(--primary-green);">
    <div class="container">
        <p class="mb-0 fw-bold">&copy; <?= date('Y') ?> Kelurahan Wirakarya</p>
        <p class="small mb-0">Pemerintah Kelurahan Lubuklinggau Timur II</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
    });
</script>
</body>
</html>