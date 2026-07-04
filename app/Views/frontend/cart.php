<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container py-5" data-aos="fade-up">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart text-primary me-2"></i> Keranjang Belanja</h2>
    
    <div class="row">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <?php if(empty($items)): ?>
                        <div class="text-center p-5">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" width="200" alt="Empty Cart">
                            <h4 class="mt-3 text-muted">Keranjang Anda masih kosong</h4>
                            <a href="/produk" class="btn btn-primary mt-3">Mulai Belanja</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Produk</th>
                                        <th>Harga</th>
                                        <th>Kuantitas</th>
                                        <th>Subtotal</th>
                                        <th class="text-center pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($items as $item): ?>
                                    <tr id="row-<?= $item['id'] ?>">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center py-2">
                                                <img src="/uploads/<?= esc($item['product_id']) ?>.jpg" onerror="this.src='https://via.placeholder.com/60'" class="rounded me-3 shadow-sm" width="60" height="60" style="object-fit:cover;">
                                                <h6 class="m-0 fw-bold"><?= esc($item['product_name']) ?></h6>
                                            </div>
                                        </td>
                                        <td class="text-muted">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                        <td>
                                            <div class="input-group input-group-sm" style="width: 120px;">
                                                <button class="btn btn-outline-secondary btn-minus" type="button" data-id="<?= $item['id'] ?>"><i class="fas fa-minus"></i></button>
                                                <input type="text" class="form-control text-center qty-input" id="qty-<?= $item['id'] ?>" value="<?= $item['quantity'] ?>" readonly>
                                                <button class="btn btn-outline-secondary btn-plus" type="button" data-id="<?= $item['id'] ?>"><i class="fas fa-plus"></i></button>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-primary" id="subtotal-<?= $item['id'] ?>">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                        <td class="text-center pe-4">
                                            <button class="btn btn-sm btn-danger rounded-circle"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Harga (<?= count($items ?? []) ?> Barang)</span>
                        <span class="fw-bold">Rp <?= number_format($total ?? 0, 0, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                        <span class="text-muted">Diskon Toko</span>
                        <span class="text-danger">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold mb-0">Total Tagihan</h5>
                        <h4 class="fw-bold text-primary mb-0" id="grandTotal">Rp <?= number_format($total ?? 0, 0, ',', '.') ?></h4>
                    </div>
                    
                    <?php if(!empty($items)): ?>
                        <a href="/checkout" class="btn btn-primary btn-lg w-100 rounded-pill"><i class="fas fa-lock me-2"></i> Lanjut ke Pembayaran</a>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg w-100 rounded-pill" disabled>Lanjut ke Pembayaran</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // AJAX UI Simulation for Cart (Visual Update Only)
    $('.btn-plus').click(function(){
        let id = $(this).data('id');
        let input = $('#qty-'+id);
        input.val(parseInt(input.val()) + 1);
        // Normally an AJAX call to CartController would happen here
    });
    $('.btn-minus').click(function(){
        let id = $(this).data('id');
        let input = $('#qty-'+id);
        if(parseInt(input.val()) > 1) {
            input.val(parseInt(input.val()) - 1);
            // Normally an AJAX call to CartController would happen here
        }
    });
</script>
<?= $this->endSection() ?>
