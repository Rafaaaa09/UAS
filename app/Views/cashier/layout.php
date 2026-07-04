<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Dashboard - TokoKita</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar p-3 shadow" style="width: 250px; background-color: #0f172a;">
        <div class="text-center mb-4 mt-3">
            <i class="fas fa-cash-register fs-1 text-success mb-2"></i>
            <h4 class="text-white fw-bold m-0">Kasir Panel</h4>
            <small class="text-muted">TokoKita E-Commerce</small>
        </div>
        <hr class="border-secondary">
        <ul class="nav flex-column mb-auto">
            <li class="nav-item mb-1">
                <a href="/cashier" class="nav-link rounded"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
            </li>
            <li class="nav-item mb-1">
                <a href="/cashier/orders" class="nav-link rounded"><i class="fas fa-clipboard-check me-2"></i> Verifikasi Pembayaran</a>
            </li>
            <li class="nav-item mt-4">
                <a href="/logout" class="nav-link text-danger rounded"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <!-- Topbar -->
        <header class="bg-white shadow-sm p-3 d-flex justify-content-between align-items-center sticky-top">
            <h5 class="m-0 fw-bold"><i class="fas fa-bars me-3 cursor-pointer"></i> Overview</h5>
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=Kasir&background=10b981&color=fff" class="rounded-circle me-2" width="40">
                <span class="fw-bold"><?= esc(session()->get('full_name') ?? 'Kasir') ?></span>
            </div>
        </header>

        <!-- Dynamic Content -->
        <main class="p-4">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
