<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="container mt-3 mb-5" data-aos="fade-in">
    <div class="swiper hero-swiper shadow-sm">
        <div class="swiper-wrapper">
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=2070&auto=format&fit=crop');">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold mb-3">Diskon Akhir Tahun hingga 70%</h1>
                    <p class="lead mb-4">Temukan koleksi pakaian dan elektronik terbaik dengan harga termurah tahun ini.</p>
                    <a href="/produk" class="btn btn-primary btn-lg px-4 rounded-pill">Belanja Sekarang <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1498049794561-7780e7231661?q=80&w=2070&auto=format&fit=crop');">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold mb-3">Gadget Terbaru Menanti Anda</h1>
                    <p class="lead mb-4">Dapatkan penawaran eksklusif untuk setiap pembelian smartphone dan laptop.</p>
                    <a href="/kategori-produk" class="btn btn-light btn-lg px-4 rounded-pill text-primary">Lihat Kategori <i class="fas fa-search ms-2"></i></a>
                </div>
            </div>
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1556910103-1c02745a8720?q=80&w=2070&auto=format&fit=crop');">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold mb-3">Peralatan Rumah Tangga Premium</h1>
                    <p class="lead mb-4">Lengkapi dapur Anda dengan koleksi panci dan alat masak kualitas impor.</p>
                    <a href="/produk" class="btn btn-primary btn-lg px-4 rounded-pill">Jelajahi <i class="fas fa-shopping-bag ms-2"></i></a>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>

<!-- Kategori Pilihan -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
        <h3 class="fw-bold m-0"><i class="fas fa-layer-group text-primary me-2"></i> Kategori Pilihan</h3>
        <a href="/kategori-produk" class="text-decoration-none text-primary fw-bold">Lihat Semua <i class="fas fa-angle-right"></i></a>
    </div>
    <div class="row g-3">
        <?php 
        $icons = ['fa-laptop', 'fa-tshirt', 'fa-blender', 'fa-mobile-alt', 'fa-shoe-prints', 'fa-book'];
        $i = 0;
        // Simulasi jika $categories dikirimkan dari Controller, untuk fallback menggunakan array dummy
        $cats = isset($categories) && count($categories) > 0 ? $categories : [
            ['id'=>1, 'name'=>'Elektronik'], ['id'=>2, 'name'=>'Pakaian Pria'], ['id'=>3, 'name'=>'Peralatan Dapur'],
            ['id'=>4, 'name'=>'Handphone'], ['id'=>5, 'name'=>'Sepatu'], ['id'=>6, 'name'=>'Buku & Alat Tulis']
        ];
        foreach($cats as $c): 
            $icon = $icons[$i % count($icons)];
            $i++;
        ?>
        <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
            <a href="/produk?category=<?= $c['id'] ?>" class="text-decoration-none text-dark">
                <div class="category-card">
                    <i class="fas <?= $icon ?>"></i>
                    <h6 class="m-0 fw-bold"><?= esc($c['name']) ?></h6>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Flash Sale -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4" data-aos="fade-up">
            <div class="d-flex align-items-center mb-3 mb-md-0">
                <h3 class="fw-bold m-0 text-danger me-4"><i class="fas fa-bolt"></i> Flash Sale</h3>
                <div class="d-flex align-items-center">
                    <span class="me-2 text-muted fw-bold">Berakhir dalam:</span>
                    <div class="countdown-box" id="hours">00</div> :
                    <div class="countdown-box" id="minutes">00</div> :
                    <div class="countdown-box" id="seconds">00</div>
                </div>
            </div>
            <a href="/produk" class="text-decoration-none text-danger fw-bold">Lihat Semua <i class="fas fa-angle-right"></i></a>
        </div>
        
        <div class="row g-4">
            <?php foreach($products as $index => $p): if($index > 3) break; ?>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="card h-100 position-relative">
                    <span class="badge-discount">-20%</span>
                    <a href="/produk/detail/<?= $p['id'] ?>" class="text-decoration-none text-dark">
                        <div class="product-img-wrapper">
                            <img src="/uploads/<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>" onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop'">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title text-truncate"><?= esc($p['name']) ?></h6>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning small me-2">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                                <small class="text-muted">(1.2k terjual)</small>
                            </div>
                            <?php $discounted = $p['price'] * 0.8; ?>
                            <div class="text-muted text-decoration-line-through small">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                            <div class="text-danger fw-bold fs-5 mb-3">Rp <?= number_format($discounted, 0, ',', '.') ?></div>
                            
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted mt-1 d-block">Tersisa <?= $p['stock'] ?> pcs</small>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Produk Terbaru -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
        <h3 class="fw-bold m-0"><i class="fas fa-box-open text-primary me-2"></i> Produk Terbaru</h3>
        <a href="/produk" class="text-decoration-none text-primary fw-bold">Lihat Semua <i class="fas fa-angle-right"></i></a>
    </div>
    <div class="row g-4">
        <?php foreach($products as $index => $p): ?>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
            <div class="card h-100 position-relative">
                <?php if($index < 2): ?>
                    <span class="badge bg-success position-absolute" style="top: 10px; right: 10px; z-index: 2;">Baru</span>
                <?php endif; ?>
                <a href="/produk/detail/<?= $p['id'] ?>" class="text-decoration-none text-dark">
                    <div class="product-img-wrapper">
                        <img src="/uploads/<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>" onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=600&auto=format&fit=crop'">
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-truncate"><?= esc($p['name']) ?></h6>
                        <div class="d-flex align-items-center mb-2">
                            <div class="text-warning small me-2">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                            </div>
                            <small class="text-muted">(45 terjual)</small>
                        </div>
                        <div class="text-primary fw-bold fs-5">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                    </div>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Statistik Toko -->
<div class="bg-primary text-white py-5 mb-5" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4 mb-md-0" data-aos="zoom-in" data-aos-delay="100">
                <i class="fas fa-box-open fs-1 mb-3"></i>
                <h2 class="fw-bold counter" data-target="1500">0</h2>
                <p class="mb-0">Total Produk</p>
            </div>
            <div class="col-md-3 mb-4 mb-md-0" data-aos="zoom-in" data-aos-delay="200">
                <i class="fas fa-users fs-1 mb-3"></i>
                <h2 class="fw-bold counter" data-target="25000">0</h2>
                <p class="mb-0">Pelanggan Aktif</p>
            </div>
            <div class="col-md-3 mb-4 mb-md-0" data-aos="zoom-in" data-aos-delay="300">
                <i class="fas fa-shopping-cart fs-1 mb-3"></i>
                <h2 class="fw-bold counter" data-target="85000">0</h2>
                <p class="mb-0">Transaksi Sukses</p>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="400">
                <i class="fas fa-star fs-1 mb-3"></i>
                <h2 class="fw-bold">4.9/5</h2>
                <p class="mb-0">Rating Kepuasan</p>
            </div>
        </div>
    </div>
</div>

<!-- Testimonial -->
<div class="container mb-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h3 class="fw-bold"><i class="fas fa-comments text-primary me-2"></i> Kata Pelanggan Kami</h3>
        <p class="text-muted">Ribuan pelanggan telah membuktikan kualitas layanan TokoKita.</p>
    </div>
    <div class="swiper testimonial-swiper" data-aos="fade-up" data-aos-delay="200">
        <div class="swiper-wrapper pb-5">
            <?php for($t=1; $t<=4; $t++): ?>
            <div class="swiper-slide">
                <div class="card h-100 bg-light border-0 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://ui-avatars.com/api/?name=User+<?= $t ?>&background=random" class="rounded-circle me-3" width="50" height="50" alt="User">
                        <div>
                            <h6 class="m-0 fw-bold">Pelanggan <?= $t ?></h6>
                            <div class="text-warning small"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                    <p class="card-text text-muted fst-italic">"Pengiriman sangat cepat, packing aman, dan barang sesuai dengan deskripsi. Sangat direkomendasikan belanja disini!"</p>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Initialize Hero Swiper
    var heroSwiper = new Swiper('.hero-swiper', {
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        effect: 'fade'
    });

    // Initialize Testimonial Swiper
    var testSwiper = new Swiper('.testimonial-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });

    // Flash Sale Countdown Timer
    function updateTimer() {
        var future = new Date();
        future.setHours(23, 59, 59); // End of today
        var now = new Date();
        var diff = future - now;
        
        var h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        var s = Math.floor((diff % (1000 * 60)) / 1000);
        
        document.getElementById('hours').innerText = h.toString().padStart(2, '0');
        document.getElementById('minutes').innerText = m.toString().padStart(2, '0');
        document.getElementById('seconds').innerText = s.toString().padStart(2, '0');
    }
    setInterval(updateTimer, 1000);
    updateTimer();

    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // lower is slower
    
    // Observer for counters
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const updateCount = () => {
                    const target = +entry.target.getAttribute('data-target');
                    const count = +entry.target.innerText.replace(/\D/g, '');
                    const inc = target / speed;
                    if (count < target) {
                        entry.target.innerText = Math.ceil(count + inc).toLocaleString('id-ID');
                        setTimeout(updateCount, 1);
                    } else {
                        entry.target.innerText = target.toLocaleString('id-ID') + "+";
                    }
                };
                updateCount();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => {
        observer.observe(counter);
    });
</script>
<?= $this->endSection() ?>