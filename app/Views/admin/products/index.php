<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0">Data Produk</h4>
    <a href="/admin/products/create" class="btn btn-primary rounded-pill px-4"><i class="fas fa-plus me-2"></i> Tambah Produk</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Gambar</th>
                        <th>Kategori</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="pe-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr>
                        <td class="ps-4"><?= $p['id'] ?></td>
                        <td>
                            <img src="/uploads/<?= esc($p['image']) ?>" width="50" height="50" class="rounded shadow-sm" style="object-fit:cover;" onerror="this.src='https://via.placeholder.com/50'">
                        </td>
                        <td><span class="badge bg-secondary"><?= esc($p['category_name'] ?? 'N/A') ?></span></td>
                        <td class="fw-bold"><?= esc($p['name']) ?></td>
                        <td class="text-primary fw-bold">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $p['stock'] > 10 ? 'bg-success' : 'bg-danger' ?>"><?= $p['stock'] ?></span>
                        </td>
                        <td class="pe-4 text-center">
                            <a href="/admin/products/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning rounded-circle me-1"><i class="fas fa-edit"></i></a>
                            <a href="/admin/products/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Yakin hapus?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
