<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kependudukan | Kelurahan Wirakarya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

    <style>
        /* CSS Kustom Tambahan */
        :root {
            --color-theme: #0d6efd; /* Blue Theme */
            --color-theme-secondary: #198754; /* Green Aksen */
            --color-background: #f3f7f5;
        }
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 85px;
            background-color: var(--color-background);
        }
        
        /* Navbar */
        .navbar-brand .subtext {
            font-size: 0.75rem !important;
        }
        .nav-link.active {
            color: var(--color-theme) !important;
            font-weight: 600;
        }

        /* Header Section Style */
        .page-header {
            background: linear-gradient(90deg, #17a2b8 0%, var(--color-theme) 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 50px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        /* Chart & Card Style */
        .chart-container {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); /* Shadow lebih lembut */
            margin-bottom: 25px;
            height: auto; 
            min-height: 400px;
        }
        .chart-container h5 {
            font-weight: 700;
            color: var(--color-theme);
            border-bottom: 3px solid var(--color-theme-secondary);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        /* Stat Card */
        .stat-card {
            color: white;
            border-radius: 12px;
            padding: 25px;
            text-align: left;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            overflow: hidden;
            position: relative;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card .icon-bg {
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0.1;
            font-size: 5rem;
        }
        .stat-card .value {
            font-size: 2.8rem;
            font-weight: 700;
            line-height: 1;
        }
        .stat-card .label {
            font-size: 0.9rem;
            margin-top: 10px;
            font-weight: 300;
        }

        /* Specific Card Colors */
        .card-total { background: var(--color-theme); }
        .card-rt { background: var(--color-theme-secondary); }
        .card-productive { 
            background: #ffc107; 
            color: #343a40;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="index.html">
            <img src="logollg.png" alt="Logo" width="40" height="40" class="me-2">
            <div>
                <span class="main-text fw-bold text-primary">Kelurahan Wirakarya</span>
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
                        <li><a class="dropdown-item" href="struktur_organisasi.php"><i class="bi bi-diagram-3-fill me-2"></i> Struktur Organisasi</a></li>
                        <li><a class="dropdown-item active bg-primary text-white" href="data_kependudukan.php"><i class="bi bi-people-fill me-2"></i> Data Kependudukan</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="layananDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bar-chart me-1"></i> Layanan
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="layananDropdown">
                        <li><a class="dropdown-item fw-bold text-primary" href="layanan.php">Semua Layanan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Register KTP</a></li>
                        <li><a class="dropdown-item" href="#">Surat Keterangan Usaha</a></li>
                        <li><a class="dropdown-item" href="#">Pengantar SKCK</a></li>
                    </ul>
                </li>
               
                <li class="nav-item"><a class="nav-link" href="Kontak.php"><i class="bi bi-headset me-1"></i> Kontak</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-primary btn-sm rounded-pill px-3" href="login.php" title="Login Petugas">
                        <i class="bi bi-person-circle me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="page-header">
    <div class="container text-center">
        <h1 class="display-4 fw-bold"><i class="bi bi-people-fill me-2"></i> Data Kependudukan</h1>
        <p class="lead text-white-75">Statistik Demografi Kelurahan Wirakarya Tahun <?= date('Y') ?></p>
    </div>
</header>

<div class="container">
    <div class="row mb-5 g-4">
        <div class="col-md-6 col-lg-4">
            <div class="stat-card card-total">
                <i class="bi bi-person-vcard icon-bg"></i>
                <div class="value">3.260</div>
                <div class="label">Total Jiwa</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="stat-card card-rt">
                <i class="bi bi-house-door-fill icon-bg"></i>
                <div class="value">10</div>
                <div class="label">Jumlah Rukun Tetangga (RT)</div>
            </div>
        </div>
        <div class="col-md-12 col-lg-4">
            <div class="stat-card card-productive">
                <i class="bi bi-person-heart icon-bg"></i>
                <div class="value">1.963</div>
                <div class="label fw-bold">Warga Usia Produktif (15-65 Tahun)</div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-6">
            <div class="chart-container">
                <h5><i class="bi bi-gender-ambiguous me-2"></i> Distribusi Jenis Kelamin</h5>
                <canvas id="genderChart"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="chart-container">
                <h5><i class="bi bi-graph-up-arrow me-2"></i> Distribusi Kelompok Usia</h5>
                <canvas id="ageChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h5><i class="bi bi-mortarboard-fill me-2"></i> Distribusi Tingkat Pendidikan</h5>
                <div style="height: 450px;"> 
                    <canvas id="eduChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-white mt-5" style="background-color: #343a40;">
    <div class="container">
        <p class="mb-0 fw-bold">&copy; <?= date('Y') ?> Kelurahan Wirakarya</p>
        <p class="small mb-0">Pemerintah Kelurahan Lubuklinggau Timur II</p>
    </div>
</footer>

<script>
    // Register Datalabels Plugin
    Chart.register(ChartDataLabels);

    // Data Kependudukan Asumsi (diperbarui)
    const totalPenduduk = 3260;
    const dataGender = [1565, 1695]; // Laki-laki, Perempuan
    // Lansia (65+): 331, Anak (0-15): 966, Produktif (15-65): 1963
    const dataAge = [331, 966, 1963]; 
    // SD: 1374, SMP: 697, SMA: 527, TK: 100, D1-D3: 127, Sarjana: 435
    const dataEdu = [1374, 697, 527, 100, 127, 435]; 
    
    // Warna Kustom Chart
    const customColors = {
        blue: '#0d6efd',
        pink: '#e83e8c',
        green: '#198754',
        yellow: '#ffc107',
        red: '#dc3545',
        cyan: '#0dcaf0',
        purple: '#6f42c1'
    };
    
    // Utility function for setting default chart options
    const defaultChartOptions = {
        responsive: true,
        plugins: {
            legend: { 
                position: 'bottom',
                labels: { usePointStyle: true, padding: 20, font: { family: 'Poppins' } }
            },
            datalabels: {
                color: '#fff', // Default color for labels on bars
                font: { weight: 'bold', family: 'Poppins' },
                formatter: (value, context) => {
                    return value.toLocaleString();
                }
            },
            tooltip: {
                titleFont: { family: 'Poppins' },
                bodyFont: { family: 'Poppins' }
            }
        },
        animation: { duration: 1000 }
    };

    // 1. Jenis Kelamin (Doughnut Chart)
    new Chart(document.getElementById("genderChart"), {
        type: 'doughnut',
        data: {
            labels: ["Laki-laki", "Perempuan"],
            datasets: [{
                data: dataGender,
                backgroundColor: [customColors.blue, customColors.pink],
                hoverOffset: 10,
                borderWidth: 2
            }]
        },
        options: {
            ...defaultChartOptions,
            maintainAspectRatio: false,
            plugins: {
                ...defaultChartOptions.plugins,
                datalabels: {
                    formatter: (value, context) => {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1) + '%';
                        return percentage;
                    },
                    color: '#343a40',
                    textShadowBlur: 5,
                    textShadowColor: 'white'
                },
                title: {
                    display: true,
                    text: 'Total: ' + totalPenduduk.toLocaleString() + ' Jiwa',
                    position: 'bottom',
                    font: { size: 14, weight: 'bold', family: 'Poppins' },
                    padding: { top: 10 }
                }
            }
        }
    });

    // 2. Usia (Vertical Bar Chart)
    new Chart(document.getElementById("ageChart"), {
        type: 'bar',
        data: {
            labels: ["Lansia (65+)", "Anak (0-15)", "Produktif (15-65)"],
            datasets: [{
                label: 'Jumlah Penduduk',
                data: dataAge,
                backgroundColor: [customColors.red, customColors.yellow, customColors.green],
                borderRadius: 5,
            }]
        },
        options: {
            ...defaultChartOptions,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Jumlah Jiwa', font: { family: 'Poppins' } } },
                x: { title: { display: true, text: 'Kelompok Usia', font: { family: 'Poppins' } } }
            },
            plugins: {
                 ...defaultChartOptions.plugins,
                 legend: { display: false },
                 datalabels: { anchor: 'end', align: 'top', color: '#343a40', offset: 5 } // Labels di atas bar
            }
        }
    });

    // 3. Pendidikan (Horizontal Bar Chart)
    new Chart(document.getElementById("eduChart"), {
        type: 'bar',
        data: {
            labels: ["SD", "SMP", "SMA/SMU", "TK", "D1-D3", "Sarjana"],
            datasets: [{
                label: 'Jumlah Penduduk',
                data: dataEdu,
                backgroundColor: [
                    customColors.red, customColors.yellow, customColors.green, 
                    customColors.cyan, customColors.purple, customColors.blue
                ],
                borderRadius: 5,
            }]
        },
        options: {
            ...defaultChartOptions,
            indexAxis: 'y', // Mengubah menjadi horizontal bar
            maintainAspectRatio: false,
            scales: {
                x: { beginAtZero: true, title: { display: true, text: 'Jumlah Jiwa', font: { family: 'Poppins' } } },
                y: { title: { display: true, text: 'Jenjang Pendidikan', font: { family: 'Poppins' } } }
            },
            plugins: {
                 ...defaultChartOptions.plugins,
                 legend: { display: false },
                 datalabels: { anchor: 'end', align: 'right', offset: 5 } // Labels di ujung bar
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>