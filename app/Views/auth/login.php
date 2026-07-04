<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TokoKita</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 1.25rem;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        .btn-google {
            background: #ffffff;
            border: 2px solid #e5e7eb;
            color: #374151;
            font-weight: 600;
            padding: 12px;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
        }
        .btn-google:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transform: translateY(-1px);
        }
        .btn-google img {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            color: #9ca3af;
            font-size: 0.85rem;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }
        .input-group-text {
            border-right: none;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:70px; height:70px;">
                                <i class="fas fa-shopping-bag text-primary" style="font-size: 1.8rem;"></i>
                            </div>
                            <h3 class="fw-bold">Selamat Datang Kembali!</h3>
                            <p class="text-muted">Silakan login ke akun Anda</p>
                        </div>
                        
                        <?php if(session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger rounded-3 px-4 text-center border-0" style="background: #fef2f2; color: #dc2626;">
                                <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>
                        <?php if(session()->getFlashdata('success')): ?>
                            <div class="alert alert-success rounded-3 px-4 text-center border-0" style="background: #f0fdf4; color: #16a34a;">
                                <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                            </div>
                        <?php endif; ?>

                        <!-- Google Sign-In Button -->
                        <a href="/auth/google" class="btn btn-google w-100 d-flex align-items-center justify-content-center mb-3" id="btn-google-login">
                            <svg width="20" height="20" viewBox="0 0 48 48" class="me-2">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/>
                            </svg>
                            Masuk dengan Google
                        </a>

                        <div class="divider my-4">atau login dengan email</div>

                        <form action="/cekLogin" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3 position-relative">
                                <label class="form-label text-muted small fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0 py-2" placeholder="Masukkan email" required>
                                </div>
                            </div>
                            <div class="mb-4 position-relative">
                                <label class="form-label text-muted small fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 py-2" placeholder="Masukkan password" required>
                                </div>
                                <div class="text-end mt-2">
                                    <a href="#" class="text-decoration-none small text-primary fw-bold">Lupa Password?</a>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">MASUK SEKARANG</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <span class="text-muted">Belum punya akun?</span>
                            <a href="/register" class="text-primary fw-bold text-decoration-none ms-1">Daftar Sekarang</a>
                        </div>
                        <div class="text-center mt-3">
                            <a href="/" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
