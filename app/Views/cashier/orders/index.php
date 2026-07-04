<?= $this->extend('cashier/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="fas fa-clipboard-check me-2 text-success"></i>Verifikasi Pembayaran</h2>
    <span class="badge bg-success fs-6"><?= count($orders) ?> Pesanan</span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Belanja</th>
                        <th>Alamat</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $o): ?>
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-primary"><?= esc($o['order_code']) ?></span>
                        </td>
                        <td><?= esc($o['customer_name']) ?></td>
                        <td><span class="fw-bold text-danger">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></span></td>
                        <td style="max-width: 180px;">
                            <?php if(!empty($o['shipping_address'])): ?>
                                <span class="text-truncate d-inline-block" style="max-width: 180px;" title="<?= esc($o['shipping_address']) ?>">
                                    <i class="fas fa-map-pin text-muted me-1"></i><?= esc($o['shipping_address']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted"><em>—</em></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!empty($o['latitude']) && !empty($o['longitude'])): ?>
                                <a href="https://www.google.com/maps?q=<?= $o['latitude'] ?>,<?= $o['longitude'] ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="fas fa-map-marker-alt me-1"></i>Lihat
                                </a>
                            <?php else: ?>
                                <span class="text-muted small"><em>—</em></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                $statusMap = [
                                    'pending'     => ['color' => 'warning', 'text' => 'Pending'],
                                    'dibayar'     => ['color' => 'info',    'text' => 'Dibayar'],
                                    'diproses'    => ['color' => 'primary', 'text' => 'Diproses'],
                                    'selesai'     => ['color' => 'success', 'text' => 'Selesai'],
                                    'dibatalkan'  => ['color' => 'danger',  'text' => 'Dibatalkan'],
                                ];
                                $st = $statusMap[$o['status']] ?? ['color' => 'secondary', 'text' => ucfirst($o['status'])];
                            ?>
                            <span class="badge bg-<?= $st['color'] ?> px-3 py-2"><?= $st['text'] ?></span>
                        </td>
                        <td>
                            <?php if($o['status'] == 'pending'): ?>
                                <a href="/cashier/orders/verify/<?= $o['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="fas fa-check me-1"></i>Verifikasi
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Terverifikasi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
