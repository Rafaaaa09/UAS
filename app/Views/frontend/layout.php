<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoKita - Belanja Online Terpercaya</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SwiperJS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<!-- Top Bar -->
<div class="bg-primary text-white py-1">
    <div class="container d-flex justify-content-between align-items-center" style="font-size: 0.85rem;">
        <div>
            <i class="fas fa-phone-alt me-2"></i> +62 812 3456 7890
            <span class="mx-3">|</span>
            <i class="fas fa-envelope me-2"></i> support@tokokita.com
        </div>
        <div>
            <a href="#" class="text-white text-decoration-none me-3"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-white text-decoration-none me-3"><i class="fab fa-instagram"></i></a>
            <a href="/tentang-toko" class="text-white text-decoration-none">Bantuan</a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
        <i class="fas fa-shopping-bag me-2 text-primary"></i> TokoKita
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Search Bar -->
      <form class="d-flex mx-auto w-50 my-2 my-lg-0" action="/produk" method="get">
        <div class="input-group">
            <input class="form-control search-bar" type="search" name="q" placeholder="Cari produk impianmu..." aria-label="Search">
            <button class="btn btn-outline-primary" type="submit" style="border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
                <i class="fas fa-search"></i>
            </button>
        </div>
      </form>

      <!-- Navigation Links -->
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/kategori-produk">Kategori</a></li>
        <li class="nav-item"><a class="nav-link" href="/produk">Semua Produk</a></li>
      </ul>

      <!-- User Icons -->
      <ul class="navbar-nav align-items-center">
        <?php if(session()->get('logged_in') && session()->get('role') == 'customer'): ?>
            <li class="nav-item me-3">
                <a class="nav-link position-relative" href="/cart">
                    <i class="fas fa-shopping-cart fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        3
                        <span class="visually-hidden">items in cart</span>
                    </span>
                </a>
            </li>
            <li class="nav-item me-3">
                <a class="nav-link" href="#"><i class="far fa-heart fs-5"></i></a>
            </li>
            <li class="nav-item me-3">
                <a class="nav-link" href="#"><i class="far fa-bell fs-5"></i></a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="far fa-user-circle fs-5 me-1"></i> <?= esc(session()->get('full_name')) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="/customer"><i class="fas fa-tachometer-alt me-2 text-secondary"></i> Dashboard</a></li>
                    <li><a class="dropdown-item" href="/customer/orders"><i class="fas fa-box me-2 text-secondary"></i> Pesanan Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="/logout"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item me-2"><a class="btn btn-outline-primary rounded-pill px-4" href="/login">Masuk</a></li>
            <li class="nav-item"><a class="btn btn-primary rounded-pill px-4" href="/register">Daftar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Content -->
<main class="min-vh-100">
    <?= $this->renderSection('content') ?>
</main>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <h5><i class="fas fa-shopping-bag me-2"></i> TokoKita</h5>
                <p>Platform e-commerce terpercaya untuk memenuhi segala kebutuhan Anda dengan harga terbaik dan kualitas terjamin.</p>
                <div class="mt-3">
                    <a href="#" class="me-3 fs-5"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="me-3 fs-5"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="me-3 fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="fs-5"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="200">
                <h5>Layanan Pelanggan</h5>
                <ul class="list-unstyled">
                    <li><a href="/tentang-toko">Bantuan</a></li>
                    <li><a href="#">Metode Pembayaran</a></li>
                    <li><a href="#">Lacak Pesanan</a></li>
                    <li><a href="/kontak">Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="300">
                <h5>Jelajahi</h5>
                <ul class="list-unstyled">
                    <li><a href="/tentang-toko">Tentang Kami</a></li>
                    <li><a href="/produk">Semua Produk</a></li>
                    <li><a href="/kategori-produk">Kategori</a></li>
                    <li><a href="#">Flash Sale</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                <h5>Lokasi Kami</h5>
                <div class="rounded overflow-hidden shadow-sm">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24009664448!2d106.75883265820313!3d-6.229746499999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x100c5e82dd4b820!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" width="100%" height="150" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <p class="mt-2 text-sm"><i class="fas fa-map-marker-alt me-2"></i> Jl. Jend. Sudirman No. 1, Jakarta Pusat</p>
            </div>
        </div>
        <hr class="mt-4 mb-3 border-secondary">
        <div class="text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> TokoKita. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<!-- Initialize plugins -->
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
