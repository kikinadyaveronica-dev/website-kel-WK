<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Kelurahan Wirakarya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #198754; /* Success Green */
            --light-green: #e9f7ef; /* Very light background color */
        }
        body {
            /* Background yang lebih profesional dan lembut */
            background-color: var(--light-green);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            /* Efek bayangan yang lebih halus dan modern */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s;
        }
        .login-card:hover {
            transform: translateY(-3px);
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, #104c2e 100%);
            color: white;
            padding: 3rem 1rem 2rem 1rem;
            border-radius: 20px 20px 0 0;
            position: relative;
        }
        
        .header-icon {
            font-size: 4rem;
            margin-bottom: 0.5rem;
            color: #d1e7dd; /* Warna ikon lebih terang dari background */
        }
        
        .btn-success {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            background-color: #157347;
            border-color: #157347;
        }
        
        .input-group-text {
            background-color: #fff;
            color: var(--primary-color);
            border-right: none;
            border-color: #ced4da;
        }
        .form-control {
            border-left: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="card login-card">
                
                <div class="card-header-custom text-center">
                    <i class="bi bi-person-lock header-icon"></i>
                    <h4 class="fw-bold mb-0">Portal Login Petugas</h4>
                    <p class="small text-white-50 mb-0">Kelurahan Wirakarya</p>
                </div>
                
                <div class="card-body p-4">
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <?php echo htmlspecialchars($_GET['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="proses_login.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-bold text-muted">Username</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control rounded-end-3" name="username" id="username" placeholder="Masukkan Username Anda" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label small fw-bold text-muted">Kata Sandi</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan Kata Sandi Anda" required>
                                <button class="btn btn-outline-secondary rounded-end-3" type="button" id="togglePassword" style="border-left: none; border-color: #ced4da;">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold rounded-pill mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i> MASUK
                        </button>
                        
                        <a href="index.html" class="btn btn-outline-secondary w-100 rounded-pill small">
                            <i class="bi bi-house-door-fill me-2"></i> Kembali ke Beranda
                        </a>
                        
                    </form>
                </div>
                
                <div class="card-footer text-muted text-center small py-3" style="background-color: #f0f0f0; border-top: 1px solid #ddd;">
                    <p class="mb-0">&copy; <?= date('Y') ?> Kelurahan Wirakarya. Dikelola oleh Tim IT.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // JavaScript untuk Toggle Password Visibility
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function (e) {
            // Toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle the eye icon
            if (icon.classList.contains('bi-eye-fill')) {
                icon.classList.remove('bi-eye-fill');
                icon.classList.add('bi-eye-slash-fill');
            } else {
                icon.classList.remove('bi-eye-slash-fill');
                icon.classList.add('bi-eye-fill');
            }
        });
    });
</script>

</body>
</html>