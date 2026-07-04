<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container py-4" style="margin-top: 60px;" data-aos="fade-in">
    <!-- Flash Sale Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-primary text-white rounded-4 p-4 d-flex flex-column flex-md-row justify-content-between align-items-center shadow-sm" style="background: linear-gradient(135deg, #0a58ca, #0d6efd);">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <i class="fas fa-bolt text-warning fs-1 me-3"></i>
                    <div>
                        <h4 class="fw-bold m-0">Kejar Diskon Spesial!</h4>
                        <p class="m-0 opacity-75 small">Berakhir dalam waktu singkat, jangan sampai kehabisan.</p>
                    </div>
                </div>
                <div class="d-flex align-items-center bg-white bg-opacity-25 rounded-pill px-4 py-2">
                    <span class="me-3 fw-bold">Berakhir dalam:</span>
                    <div class="fw-bold fs-5 d-flex gap-2 text-center timer-box">
                        <span id="fs-hours" class="bg-white text-primary rounded px-2">00</span>:
                        <span id="fs-minutes" class="bg-white text-primary rounded px-2">00</span>:
                        <span id="fs-seconds" class="bg-white text-primary rounded px-2">00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header & Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-4">Produk Pilihan</h3>
            <div class="bg-white p-3 rounded-4 shadow-sm border-0 d-flex flex-column flex-lg-row gap-3 align-items-center">
                <form action="/produk" method="get" class="w-100 d-flex flex-column flex-md-row gap-3">
                    
                    <!-- Search -->
                    <div class="input-group flex-grow-1 bg-light rounded-3 overflow-hidden">
                        <span class="input-group-text bg-transparent border-0 text-muted"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control border-0 bg-transparent shadow-none" placeholder="Cari produk impianmu..." value="<?= esc($search) ?>">
                    </div>

                    <!-- Category Filter -->
                    <select name="category" class="form-select bg-light border-0 rounded-3 text-muted" style="min-width: 180px;" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ($category_id == $c['id']) ? 'selected' : '' ?>>
                                <?= esc($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <!-- Price Filter -->
                    <select name="price_range" class="form-select bg-light border-0 rounded-3 text-muted" style="min-width: 150px;">
                        <option value="">Semua Harga</option>
                        <option value="under_100">Di bawah Rp 100rb</option>
                        <option value="100_500">Rp 100rb - 500rb</option>
                        <option value="over_500">Di atas Rp 500rb</option>
                    </select>

                    <!-- Sort -->
                    <select name="sort" class="form-select bg-light border-0 rounded-3 text-muted" style="min-width: 150px;">
                        <option value="newest">Terbaru</option>
                        <option value="price_asc">Harga Terendah</option>
                        <option value="price_desc">Harga Tertinggi</option>
                        <option value="popular">Paling Laris</option>
                    </select>

                    <button class="btn btn-primary rounded-3 px-4 fw-bold" type="submit">Filter</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Grid Produk -->
    <?php if(empty($products)): ?>
        <div class="text-center py-5 my-5 bg-white rounded-4 shadow-sm">
            <div class="mb-4">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-7359557-6024626.png?f=webp" width="200" alt="Kosong" class="opacity-75">
            </div>
            <h5 class="fw-bold text-dark">Oops, produk tidak ditemukan</h5>
            <p class="text-muted">Coba ubah kata kunci atau hapus beberapa filter untuk menemukan produk yang kamu cari.</p>
            <a href="/produk" class="btn btn-primary rounded-pill px-5 mt-2 fw-bold">Reset Pencarian</a>
        </div>
    <?php else: ?>
        <div class="row g-3 g-md-4">
            <?php foreach($products as $p): ?>
                <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden product-card bg-white position-relative">
                        <!-- Product Image -->
                        <div class="position-relative">
                            <?php if($p['stock'] <= 0): ?>
                                <div class="position-absolute w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center" style="z-index: 2;">
                                    <span class="badge bg-danger rounded-pill px-3 py-2 fs-6 border border-white">Habis Terjual</span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Dummy Discount Badge -->
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 px-2 py-1" style="z-index: 2;">
                                Cashback 10%
                            </span>

                            <a href="/produk/detail/<?= $p['id'] ?>" class="text-decoration-none">
                                <div class="img-wrapper overflow-hidden bg-light square-img">
                                    <img src="/uploads/<?= esc($p['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= esc($p['name']) ?>" onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=600&auto=format&fit=crop'">
                                </div>
                            </a>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="card-body d-flex flex-column p-3">
                            <a href="/produk/detail/<?= $p['id'] ?>" class="text-decoration-none text-dark">
                                <h6 class="card-title text-truncate-2 mb-2" style="font-size: 0.95rem; line-height: 1.4; height: 2.8em;"><?= esc($p['name']) ?></h6>
                            </a>
                            
                            <!-- Price Section -->
                            <div class="mb-2">
                                <h5 class="fw-bold m-0 mb-1" style="color: #fa591d;">Rp <?= number_format($p['price'], 0, ',', '.') ?></h5>
                                <!-- Dummy Coret -->
                                <?php $fakeOriginalPrice = $p['price'] * 1.2; ?>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-1 p-1" style="font-size: 0.65rem;">20%</span>
                                    <small class="text-decoration-line-through text-muted" style="font-size: 0.75rem;">Rp <?= number_format($fakeOriginalPrice, 0, ',', '.') ?></small>
                                </div>
                            </div>
                            
                            <!-- Location & Store -->
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-check-circle text-success small me-1"></i>
                                <span class="text-muted text-truncate" style="font-size: 0.75rem;">Toko Elektronik Pusat</span>
                            </div>
                            <div class="d-flex align-items-center text-muted mb-3" style="font-size: 0.75rem;">
                                <i class="fas fa-map-marker-alt me-1"></i> Jakarta Selatan
                            </div>
                            
                            <!-- Rating & Sold -->
                            <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom" style="font-size: 0.75rem;">
                                <div class="d-flex align-items-center text-warning">
                                    <i class="fas fa-star me-1"></i>
                                    <span class="text-dark fw-bold">4.9</span>
                                </div>
                                <span class="text-muted">|</span>
                                <span class="text-muted">1.2rb+ Terjual</span>
                            </div>
                            
                            <!-- Actions -->
                            <div class="mt-auto d-flex gap-2">
                                <a href="/produk/detail/<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm flex-grow-1 rounded-2 fw-bold">Detail</a>
                                <?php if($p['stock'] > 0): ?>
                                    <a href="/cart/add/<?= $p['id'] ?>" class="btn btn-primary btn-sm rounded-2 px-3 fw-bold" title="Tambah ke Keranjang">
                                        <i class="fas fa-cart-plus"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm rounded-2 px-3" disabled>
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if (isset($pager) && is_object($pager)): ?>
            <div class="d-flex justify-content-center mt-5 custom-pagination">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
/* Marketplace Aesthetic CSS */
body {
    background-color: #f5f6f8;
}
.square-img {
    aspect-ratio: 1 / 1;
}
.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #e0e0e0 !important;
}
.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    border-color: var(--bs-primary) !important;
}
.product-card:hover .img-wrapper img {
    transform: scale(1.05);
}
.img-wrapper img {
    transition: transform 0.3s ease;
}

/* Custom Pagination for CI4 */
.custom-pagination nav ul {
    display: flex;
    padding-left: 0;
    list-style: none;
    gap: 4px;
}
.custom-pagination nav ul li a, .custom-pagination nav ul li span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 10px;
    font-size: 0.9rem;
    color: #495057;
    background-color: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease;
    font-weight: 500;
}
.custom-pagination nav ul li.active a, .custom-pagination nav ul li.active span {
    z-index: 3;
    color: #fff;
    background-color: #03ac0e; /* Marketplace green aesthetic */
    border-color: #03ac0e;
}
.custom-pagination nav ul li a:hover {
    background-color: #f3f4f5;
    color: #03ac0e;
    border-color: #03ac0e;
}
</style>

<script>
// Timer Countdown Logic for Flash Sale
function startTimer() {
    // Set timer for 3 hours from now for demo purposes
    let timer = 3 * 3600;
    
    setInterval(function () {
        let hours = parseInt(timer / 3600, 10);
        let minutes = parseInt((timer % 3600) / 60, 10);
        let seconds = parseInt(timer % 60, 10);

        hours = hours < 10 ? "0" + hours : hours;
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        document.getElementById('fs-hours').textContent = hours;
        document.getElementById('fs-minutes').textContent = minutes;
        document.getElementById('fs-seconds').textContent = seconds;

        if (--timer < 0) {
            timer = 0;
        }
    }, 1000);
}

// Start timer on page load
document.addEventListener('DOMContentLoaded', startTimer);
</script>
<?= $this->endSection() ?>
