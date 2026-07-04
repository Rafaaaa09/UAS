<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container py-4" style="margin-top: 60px;" data-aos="fade-in">
    <!-- Header -->
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h2 class="fw-bold mb-3">Kategori Produk</h2>
            <p class="text-muted">Temukan berbagai macam produk berdasarkan kategori pilihan kami.</p>
        </div>
    </div>

    <!-- Category Grid -->
    <?php if(empty($categories)): ?>
        <div class="text-center py-5 my-5 bg-white rounded-4 shadow-sm">
            <h5 class="fw-bold text-dark">Belum ada kategori.</h5>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($categories as $index => $c): 
                // Assign some marketplace icons for visual aesthetics
                $icons = [
                    'Elektronik' => 'fa-laptop',
                    'Fashion' => 'fa-tshirt',
                    'Smartphone' => 'fa-mobile-alt',
                    'Laptop' => 'fa-laptop-code',
                    'Komputer' => 'fa-desktop',
                    'Gaming' => 'fa-gamepad',
                    'Kamera' => 'fa-camera',
                    'Aksesoris' => 'fa-headphones',
                    'Peralatan Rumah' => 'fa-home'
                ];
                $iconClass = isset($icons[$c['name']]) ? $icons[$c['name']] : 'fa-box-open';
            ?>
                <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="<?= ($index % 4) * 100 ?>">
                    <div class="card h-100 border-0 shadow-sm rounded-4 text-center category-card hover-lift bg-white">
                        <div class="card-body p-4 d-flex flex-column align-items-center">
                            <div class="icon-circle bg-primary bg-opacity-10 text-primary mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 70px; height: 70px;">
                                <i class="fas <?= $iconClass ?> fs-3"></i>
                            </div>
                            <h5 class="fw-bold mb-2"><?= esc($c['name']) ?></h5>
                            <p class="text-muted small mb-4"><?= esc($c['product_count'] ?? 0) ?> Produk</p>
                            
                            <a href="/produk?category=<?= $c['id'] ?>" class="btn btn-outline-primary rounded-pill px-4 mt-auto fw-bold w-100 btn-sm">Lihat Produk</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
body {
    background-color: #f5f6f8;
}
.category-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e0e0e0 !important;
}
.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    border-color: var(--bs-primary) !important;
}
.icon-circle {
    transition: all 0.3s ease;
}
.hover-lift:hover .icon-circle {
    background-color: var(--bs-primary) !important;
    color: #fff !important;
    transform: scale(1.1);
}
</style>
<?= $this->endSection() ?>
