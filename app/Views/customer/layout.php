<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">
        <i class="fas fa-shopping-bag me-2"></i> TokoKita
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="customerNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link text-white" href="/customer"><i class="fas fa-user-circle me-1"></i> Akun Saya</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/customer/orders"><i class="fas fa-box me-1"></i> Pesanan Saya</a></li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link text-white" href="/"><i class="fas fa-store me-1"></i> Belanja Lagi</a></li>
        <li class="nav-item"><a class="nav-link text-danger bg-white rounded-pill px-3 ms-2 fw-bold" href="/logout"><i class="fas fa-sign-out-alt me-1"></i> Keluar</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row">
        <!-- Sidebar Profile -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('full_name')) ?>&background=0D8ABC&color=fff&size=100" class="rounded-circle mx-auto mb-3" alt="Profile">
                <h5 class="fw-bold mb-1"><?= esc(session()->get('full_name')) ?></h5>
                <p class="text-muted small mb-3"><?= esc(session()->get('email')) ?></p>
                <div class="d-grid gap-2 text-start mt-4">
                    <a href="/customer" class="btn btn-light text-start fw-bold"><i class="fas fa-user text-primary me-2"></i> Profil Saya</a>
                    <a href="/customer/orders" class="btn btn-light text-start fw-bold"><i class="fas fa-shopping-bag text-primary me-2"></i> Pesanan Saya</a>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
