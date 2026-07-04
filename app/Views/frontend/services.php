<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <h2 class="text-center mb-4">Kategori Produk</h2>
    <div class="row">
        <?php foreach($categories as $c): ?>
        <div class="col-md-4 mb-4">
            <div class="card bg-light text-center p-4">
                <h4><?= esc($c['name']) ?></h4>
                <p><?= esc($c['description']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>