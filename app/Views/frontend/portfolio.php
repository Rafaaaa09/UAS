<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <h2 class="text-center mb-4">Semua Produk</h2>
    <div class="row">
        <?php foreach($products as $p): ?>
        <div class="col-md-3 mb-4">
            <div class="card product-card shadow-sm">
                <img src="/uploads/<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>" onerror="this.src='https://via.placeholder.com/300x200'">
                <div class="card-body text-center">
                    <span class="badge bg-secondary mb-2"><?= esc($p['category_name']) ?></span>
                    <h5 class="card-title"><?= esc($p['name']) ?></h5>
                    <p class="card-text text-primary fw-bold">Rp <?= number_format($p['price'], 0, ',', '.') ?></p>
                    <a href="/produk/detail/<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
