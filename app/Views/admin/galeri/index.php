<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">📸 Data Galeri</h3>
    <a href="<?= base_url('galeri/create') ?>" class="btn btn-primary">
        + Tambah Galeri
    </a>
</div>

<div class="row">

<?php if(!empty($galeri)): ?>
    <?php foreach($galeri as $g): ?>
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 text-center h-100">
            <div class="card-body">
                <?php if(!empty($g['foto'])): ?>
                <img src="<?= base_url('uploads/'.$g['foto']) ?>"
                     class="rounded-circle mb-3"
                     style="width:120px;height:120px;object-fit:cover;">
                <?php else: ?>
                <img src="<?= base_url('images/default.png') ?>"
                     class="rounded-circle mb-3"
                     style="width:120px;height:120px;object-fit:cover;">
                <?php endif; ?>

                <h5 class="fw-bold"><?= esc($g['judul']) ?></h5>

                <p class="small text-secondary text-truncate" style="max-width:150px;">
                    <?= esc($g['deskripsi']) ?>
                </p>

                <div class="mt-3 d-flex justify-content-center gap-2">
                    <a href="<?= base_url('galeri/edit/'.$g['id']) ?>"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>
                    <a href="<?= base_url('galeri/delete/'.$g['id']) ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin hapus galeri?')">
                        Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-center">Belum ada data galeri</p>
<?php endif; ?>

</div>

</div>

<?= $this->endSection() ?>