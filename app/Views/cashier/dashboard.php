<?= $this->extend('cashier/layout') ?>
<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted fw-bold mb-1">Menunggu Verifikasi</h6>
                        <h3 class="mb-0 fw-bold">12 Pesanan</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-hourglass-half fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted fw-bold mb-1">Pembayaran Diverifikasi Hari Ini</h6>
                        <h3 class="mb-0 fw-bold">45 Pesanan</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-check-double fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-success">Aktivitas Terbaru</h6>
        <a href="/cashier/orders" class="btn btn-sm btn-success rounded-pill">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-bold">ORD-12345</td>
                        <td>Budi Santoso</td>
                        <td>Rp 2.500.000</td>
                        <td><span class="badge bg-warning">Menunggu</span></td>
                        <td class="pe-4"><a href="/cashier/orders" class="btn btn-sm btn-outline-success">Verifikasi</a></td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-bold">ORD-12346</td>
                        <td>Siti Aminah</td>
                        <td>Rp 150.000</td>
                        <td><span class="badge bg-success">Lunas</span></td>
                        <td class="pe-4"><button class="btn btn-sm btn-secondary" disabled>Selesai</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
