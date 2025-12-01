<?php
// PHP SCRIPT (TIDAK ADA PERUBAHAN FUNGSIONAL)
$koneksi = new mysqli("localhost", "root", "", "db_kelurahanWK");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $email = $koneksi->real_escape_string($_POST["email"]);
    $pesan = $koneksi->real_escape_string($_POST["pesan"]);
    $nama = isset($_POST["nama"]) ? $koneksi->real_escape_string($_POST["nama"]) : "Anonim";

    // Basic server-side validation 
    if (!empty($email) && !empty($pesan)) {
        // Asumsi tabel 'kontak' memiliki kolom 'nama', 'email', 'pesan'
        $koneksi->query("INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')"); 
        // Redirect to prevent form resubmission and show success
        echo "<script>alert('Pesan berhasil dikirim! Kami akan segera merespon.'); window.location='Kontak.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: Email dan pesan tidak boleh kosong.'); window.location='Kontak.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak – Kelurahan Wirakarya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #198754; /* Success Green */
            --dark-color: #004d1f; /* Darker Green for Footer */
            --light-bg: #f5f5f5; 
            --card-bg: #ffffff;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            padding-top: 75px; 
        }
        
        /* Navbar Styling */
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-brand .subtext {
            font-size: 0.85rem;
            line-height: 1.2;
            display: block;
            color: #6c757d !important;
        }
        .nav-link.active, .nav-link:hover {
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(90deg, #17a2b8 0%, var(--primary-color) 100%);
            color: white;
            padding: 70px 0 50px 0;
            margin-bottom: 50px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Contact Info Card */
        .contact-info-card {
            background: var(--card-bg);
            border: 1px solid rgba(25, 135, 84, 0.1);
            padding: 40px; /* Lebih luas */
            box-shadow: 0 8px 25px rgba(0,0,0,0.1); /* Bayangan lebih tebal */
        }
        .contact-item {
            border-bottom: 1px dashed #eee;
            padding-bottom: 15px;
            margin-bottom: 20px !important;
        }
        .contact-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 0 !important;
        }
        .contact-icon {
            color: var(--primary-color);
            font-size: 2.2rem; /* Ikon lebih besar */
            width: 45px;
            flex-shrink: 0;
            text-align: center;
        }
        .form-card {
            background: var(--card-bg);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        /* Floating WhatsApp Button */
        .wa-button {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1050; 
            background-color: #25D366;
            color: white;
            padding: 12px 22px; 
            border-radius: 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            text-decoration: none;
            box-shadow: 0 6px 12px rgba(0,0,0,0.25);
            transition: all 0.3s ease;
        }
        .wa-button:hover {
            background-color: #1EBE5A;
            color: white;
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        /* Footer Styling */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 40px 0 0 0;
            margin-top: 80px;
        }
        .footer-title {
            color: #ccc;
            font-weight: 700;
        }
        .sosial a i {
            font-size: 26px; /* Ikon sosial lebih besar */
            transition: color 0.3s;
            margin: 0 10px;
        }
        .copy {
            background-color: #003d18;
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
                <li class="nav-item"><a class="nav-link" href="index.html"><i class="bi bi-house-door me-1"></i> Beranda</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-building me-1"></i> Profil
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="profilDropdown">
                        <li><a class="dropdown-item" href="profil_kelurahan.php"><i class="bi bi-images me-2"></i> Galeri</a></li>
                        <li><a class="dropdown-item" href="visi_misi.php"><i class="bi bi-flag-fill me-2"></i> Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="struktur_organisasi.php"><i class="bi bi-diagram-3-fill me-2"></i> Struktur Organisasi</a></li>
                        <li><a class="dropdown-item" href="data_kependudukan.php"><i class="bi bi-people-fill me-2"></i> Data Kependudukan</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="layanan.php" id="layananDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bar-chart me-1"></i> Layanan Publik
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="layananDropdown">
                        <li><a class="dropdown-item fw-bold text-success" href="layanan.php"><i class="bi bi-grid-fill me-2"></i> Semua Layanan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-id-card-fill me-2"></i> Register KTP</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-card-list me-2"></i> Surat Keterangan Usaha</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-journal-text me-2"></i> Pengantar SKCK</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-person-fill me-2"></i> Keterangan Ahli Waris</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="berita_list.php"><i class="bi bi-newspaper me-1"></i> Berita</a></li>
                <li class="nav-item">
                    <a class="nav-link active" href="Kontak.php"><i class="bi bi-info-circle me-1"></i> Kontak</a>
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

<header class="page-header text-center">
    <div class="container">
        <h1 class="display-5 fw-bold"><i class="bi bi-headset me-2"></i> Kontak Kami</h1>
        <p class="lead mb-0">Sampaikan pertanyaan, saran, atau masukan Anda. Kami siap melayani.</p>
    </div>
</header>

<section class="container py-4">
    <div class="row g-5 justify-content-center">
        
        <div class="col-lg-5 col-md-6">
            <div class="rounded-5 contact-info-card h-100 shadow-lg">
                <h4 class="fw-bold text-success mb-5 border-bottom pb-2">Informasi Kontak Kantor</h4>
                
                <div class="d-flex align-items-start contact-item">
                    <i class="bi bi-geo-alt-fill contact-icon me-3"></i>
                    <div>
                        <p class="mb-0 fw-bold text-dark">Alamat Kantor</p>
                        <p class="text-muted small mb-0">Jl. Pelita, Kelurahan Wirakarya, Kecamatan Lubuklinggau Timur II, Kota Lubuklinggau.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start contact-item">
                    <i class="bi bi-telephone-fill contact-icon me-3"></i>
                    <div>
                        <p class="mb-0 fw-bold text-dark">Telepon Resmi</p>
                        <p class="text-muted small mb-0">0821 2402 7953</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start contact-item">
                    <i class="bi bi-envelope-fill contact-icon me-3"></i>
                    <div>
                        <p class="mb-0 fw-bold text-dark">Email Resmi</p>
                        <p class="text-muted small mb-0">Wirakarya@gmail.com</p>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <i class="bi bi-clock-fill contact-icon me-3"></i>
                    <div>
                        <p class="mb-0 fw-bold text-dark">Jam Operasional</p>
                        <p class="text-muted small mb-0">Senin - Jumat: 08.00 - 16.00 WIB</p>
                        <p class="text-danger small mb-0">Sabtu & Minggu: Tutup</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 col-md-6">
            <div class="card rounded-5 p-5 form-card h-100 shadow-lg">
                <h4 class="card-title mb-5 text-primary fw-bold text-center"><i class="bi bi-chat-left-text me-2"></i> Kirim Pesan Cepat</h4>
                <form action="" method="POST" id="contactForm" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-medium">Nama Anda</label>
                        <input type="text" name="nama" id="nama" class="form-control rounded-pill" placeholder="Nama Lengkap">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Email Anda <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control rounded-pill" required placeholder="email@contoh.com">
                        <div class="invalid-feedback">Harap masukkan format email yang valid.</div>
                    </div>
                    <div class="mb-4">
                        <label for="pesan" class="form-label fw-medium">Pesan / Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="pesan" id="pesan" class="form-control rounded-4" rows="5" required placeholder="Tuliskan pesan Anda di sini..."></textarea>
                        <div class="invalid-feedback">Pesan tidak boleh kosong.</div>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-lg shadow rounded-pill">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<a href="https://wa.me/6282124027953?text=Halo%20Admin%20Kelurahan%20Wirakarya%2C%20saya%20ingin%20bertanya%20mengenai%20..." target="_blank" class="wa-button">
    <i class="fab fa-whatsapp me-2"></i> Chat Whatsapp
</a>

<footer>
    <div class="container">
        <div class="row pt-4">
            
            <div class="col-md-4 mb-4">
                <img src="logollg.png" alt="Logo Kelurahan" width="50" height="50" class="mb-2">
                <h5 class="fw-bold text-white mb-2">Kelurahan Wirakarya</h5>
                <p class="small text-muted">Kecamatan Lubuklinggau Timur II</p>
                <p class="small mb-1"><i class="bi bi-geo-alt-fill me-2 text-success"></i>Jl. Pelita, Lubuklinggau</p>
                <p class="small mb-1"><i class="bi bi-telephone-fill me-2 text-success"></i>0821 2402 7953</p>
                <p class="small mb-1"><i class="bi bi-envelope-fill me-2 text-success"></i>Wirakarya@gmail.com</p>
            </div>
            
            <div class="col-md-4 mb-4">
                <h5 class="footer-title mb-3">Tautan Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="visi_misi.php" class="footer-link small"><i class="bi bi-arrow-right-short"></i> Visi & Misi</a></li>
                    <li><a href="struktur_organisasi.php" class="footer-link small"><i class="bi bi-arrow-right-short"></i> Struktur Organisasi</a></li>
                    <li><a href="layanan.php" class="footer-link small"><i class="bi bi-arrow-right-short"></i> Semua Layanan Publik</a></li>
                    <li><a href="berita_list.php" class="footer-link small"><i class="bi bi-arrow-right-short"></i> Berita Terbaru</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4 text-center">
                <h5 class="footer-title mb-3">Ikuti Kami</h5>
                <div class="sosial mb-4">
                    <a href="#" target="_blank"><i class="fab fa-facebook-square"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-instagram-square"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-twitter-square"></i></a>
                    <a href="mailto:Wirakarya@gmail.com" target="_blank"><i class="fas fa-envelope-square"></i></a>
                </div>
                
                <h5 class="footer-title mb-2">Pengembang</h5>
                <p class="small text-muted mb-0">Mahasiswa PKL UNPARI</p>
                <img src="https://i.imgur.com/k2cQ70M.png" alt="Logo UNPARI placeholder" class="img-fluid mt-2" width="100">
            </div>
        </div>
        <hr class="mt-2 mb-3 border-secondary">
    </div>
    <div class="copy text-white">
        <p class="mb-0 small text-center">Copyright &copy; 2025 Kelurahan Wirakarya. Dikelola oleh.....</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // --- Form Validation Script ---
    document.getElementById("contactForm").addEventListener("submit", function(e) {
        const form = e.target;
        const emailInput = document.getElementById("email");
        const pesanInput = document.getElementById("pesan");
        let isValid = true;

        // Reset validation classes
        form.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        // 1. Validasi Email
        if (!emailRegex.test(emailInput.value.trim())) {
            emailInput.classList.add('is-invalid');
            isValid = false;
        }

        // 2. Validasi Pesan
        if (pesanInput.value.trim() === "") {
            pesanInput.classList.add('is-invalid');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault(); // Mencegah pengiriman formulir jika tidak valid
        }
    });
</script>

</body>
</html>