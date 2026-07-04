<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="bg-light py-3 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="/produk" class="text-decoration-none">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5" data-aos="fade-up">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="row">
                <!-- Product Image Gallery -->
                <div class="col-md-5 mb-4 mb-md-0">
                    <div class="border rounded overflow-hidden mb-3 text-center bg-white p-2">
                        <img id="mainImage" src="/uploads/<?= esc($product['image']) ?>" class="img-fluid" alt="<?= esc($product['name']) ?>" onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop'" style="max-height: 400px; object-fit: contain; cursor: zoom-in;">
                    </div>
                    <!-- Thumbnails (Simulated) -->
                    <div class="row g-2">
                        <div class="col-3">
                            <img src="/uploads/<?= esc($product['image']) ?>" class="img-fluid border rounded cursor-pointer thumbnail-img" onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=150&auto=format&fit=crop'" onclick="document.getElementById('mainImage').src=this.src">
                        </div>
                        <div class="col-3">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=150&auto=format&fit=crop" class="img-fluid border rounded cursor-pointer thumbnail-img" onclick="document.getElementById('mainImage').src=this.src">
                        </div>
                    </div>
                </div>
                
                <!-- Product Info -->
                <div class="col-md-7">
                    <span class="badge bg-primary mb-2"><?= esc($product['category_name']) ?></span>
                    <h2 class="fw-bold mb-2"><?= esc($product['name']) ?></h2>
                    <div class="d-flex align-items-center mb-3">
                        <div class="text-warning me-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-muted border-end pe-3 me-3">4.8 (120 Ulasan)</span>
                        <span class="text-muted">Terjual 350+</span>
                    </div>
                    
                    <h1 class="text-danger fw-bold mb-4">Rp <?= number_format($product['price'], 0, ',', '.') ?></h1>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold">Deskripsi Produk:</h6>
                        <p class="text-muted" style="line-height: 1.8;"><?= nl2br(esc($product['description'])) ?></p>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <h6 class="fw-bold mb-0 me-3">Stok:</h6>
                        <span class="badge <?= $product['stock'] > 10 ? 'bg-success' : 'bg-danger' ?> fs-6"><?= $product['stock'] ?> Tersedia</span>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <?php if(session()->get('role') == 'customer'): ?>
                            <a href="/cart/add/<?= $product['id'] ?>" class="btn btn-outline-primary btn-lg flex-grow-1"><i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang</a>
                            <a href="/checkout?direct=<?= $product['id'] ?>" class="btn btn-primary btn-lg flex-grow-1">Beli Sekarang</a>
                        <?php else: ?>
                            <a href="/login" class="btn btn-primary btn-lg w-100">Login untuk Membeli</a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4 pt-4 border-top d-flex gap-4 text-muted">
                        <div><i class="fas fa-shield-alt text-success me-2"></i> Garansi Resmi 1 Tahun</div>
                        <div><i class="fas fa-undo text-success me-2"></i> 7 Hari Retur</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
