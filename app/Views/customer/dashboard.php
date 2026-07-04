<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Informasi Akun</h4>
        
        <form>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                    <input type="text" class="form-control bg-light" value="<?= esc(session()->get('full_name')) ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Email</label>
                    <input type="email" class="form-control bg-light" value="<?= esc(session()->get('email')) ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Nomor Telepon</label>
                    <input type="text" class="form-control" value="081234567890">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Tanggal Bergabung</label>
                    <input type="text" class="form-control bg-light" value="10 November 2023" readonly>
                </div>
                <div class="col-12 mt-4">
                    <button type="button" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body p-4 text-center">
                <i class="fas fa-wallet fs-1 mb-2"></i>
                <h5 class="fw-bold mb-1">Saldo Pay</h5>
                <h3>Rp 0</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body p-4 text-center">
                <i class="fas fa-box fs-1 mb-2"></i>
                <h5 class="fw-bold mb-1">Pesanan Aktif</h5>
                <h3>2</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body p-4 text-center">
                <i class="fas fa-check-circle fs-1 mb-2"></i>
                <h5 class="fw-bold mb-1">Pesanan Selesai</h5>
                <h3>15</h3>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
