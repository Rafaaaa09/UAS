<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="fas fa-clipboard-list me-2 text-primary"></i>Daftar Pesanan</h2>
    <span class="badge bg-primary fs-6"><?= count($orders) ?> Pesanan</span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Alamat Pengiriman</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($orders)): ?>
                    <tr>
                        <td colspan="7" class="text-center p-5 text-muted">
                            <i class="fas fa-inbox fs-1 mb-3 d-block"></i>
                            Belum ada pesanan
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach($orders as $o): ?>
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-primary"><?= esc($o['order_code']) ?></span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($o['customer_name']) ?>&background=0D8ABC&color=fff&size=35" class="rounded-circle me-2" width="35" height="35">
                                <span class="fw-bold"><?= esc($o['customer_name']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-danger">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></span>
                        </td>
                        <td style="max-width: 200px;">
                            <?php if(!empty($o['shipping_address'])): ?>
                                <span class="text-truncate d-inline-block" style="max-width: 200px;" title="<?= esc($o['shipping_address']) ?>">
                                    <i class="fas fa-map-pin text-muted me-1"></i><?= esc($o['shipping_address']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted"><em>Belum diisi</em></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!empty($o['latitude']) && !empty($o['longitude'])): ?>
                                <a href="https://www.google.com/maps?q=<?= $o['latitude'] ?>,<?= $o['longitude'] ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="fas fa-map-marker-alt me-1"></i>Lihat Lokasi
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
                            <small class="text-muted"><?= date('d M Y', strtotime($o['created_at'])) ?></small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
