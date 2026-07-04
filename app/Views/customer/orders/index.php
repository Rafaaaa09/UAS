<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Riwayat Pesanan Saya</h4>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('warning')): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('warning') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(empty($orders)): ?>
            <div class="text-center p-5 text-muted">
                <i class="fas fa-box-open fs-1 mb-3"></i>
                <h5>Belum ada pesanan</h5>
                <a href="/produk" class="btn btn-outline-primary mt-2">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <?php foreach($orders as $o): ?>
            <div class="border rounded p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <div>
                        <span class="fw-bold me-2"><i class="fas fa-shopping-bag text-primary"></i> Belanja</span>
                        <span class="text-muted small"><?= date('d M Y', strtotime($o['created_at'])) ?></span>
                        <span class="badge bg-secondary ms-2"><?= esc($o['order_code']) ?></span>
                    </div>
                    <?php 
                        $statusColor = 'warning';
                        $statusText = 'Menunggu Pembayaran';
                        
                        if ($o['payment_status'] === 'paid') {
                            $statusColor = 'success';
                            $statusText = 'Sudah Dibayar';
                        } elseif ($o['payment_status'] === 'failed') {
                            $statusColor = 'danger';
                            $statusText = 'Pembayaran Gagal';
                        } elseif ($o['payment_status'] === 'expired') {
                            $statusColor = 'dark';
                            $statusText = 'Pembayaran Kadaluarsa';
                        } elseif ($o['status'] === 'diproses') {
                            $statusColor = 'primary';
                            $statusText = 'Sedang Diproses';
                        } elseif ($o['status'] === 'selesai') {
                            $statusColor = 'success';
                            $statusText = 'Selesai';
                        } elseif ($o['status'] === 'dibatalkan') {
                            $statusColor = 'danger';
                            $statusText = 'Dibatalkan';
                        }
                    ?>
                    <span class="badge bg-<?= $statusColor ?> px-3 py-2"><?= $statusText ?></span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="https://via.placeholder.com/60" class="rounded me-3" alt="Product">
                        <div>
                            <h6 class="fw-bold mb-1">Pesanan Anda</h6>
                            <p class="text-muted small mb-0">Total Tagihan: <strong class="text-danger">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></strong></p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <?php if($o['payment_status'] === 'pending'): ?>
                            <button class="btn btn-primary btn-sm rounded-pill px-4 pay-button" data-snap-token="<?= esc($o['snap_token']) ?>">
                                <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                            </button>
                        <?php elseif($o['payment_status'] === 'paid'): ?>
                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i>Sudah Dibayar</span>
                        <?php elseif($o['payment_status'] === 'failed'): ?>
                            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-times-circle me-1"></i>Pembayaran Gagal</span>
                        <?php elseif($o['payment_status'] === 'expired'): ?>
                            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-hourglass-end me-1"></i>Pembayaran Kadaluarsa</span>
                        <?php endif; ?>
                        
                        <button class="btn btn-outline-secondary btn-sm rounded-pill px-4 ms-2" disabled>Detail Pesanan</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
    </div>
</div>

<?php
$hasPendingSnapToken = false;
foreach ($orders as $o) {
    if ($o['payment_status'] === 'pending' && !empty($o['snap_token'])) {
        $hasPendingSnapToken = true;
        break;
    }
}
?>

<?php if ($hasPendingSnapToken): ?>
    <!-- Load Midtrans Snap JS Script only if there is a pending order with a valid snap token -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($midtransClientKey) ?>"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll('.pay-button').forEach(function (button) {
                button.onclick = function () {
                    var token = this.getAttribute('data-snap-token');
                    if (!token) {
                        alert('Token pembayaran tidak ditemukan. Silakan hubungi admin.');
                        return;
                    }
                    
                    snap.pay(token, {
                        onSuccess: function(result){
                            window.location.reload();
                        },
                        onPending: function(result){
                            window.location.reload();
                        },
                        onError: function(result){
                            alert('Pembayaran gagal.');
                            window.location.reload();
                        },
                        onClose: function(){
                            console.log('Popup ditutup.');
                        }
                    });
                };
            });
        });
    </script>
<?php endif; ?>

<?= $this->endSection() ?>
