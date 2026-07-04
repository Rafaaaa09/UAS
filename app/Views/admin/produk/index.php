<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3 class="fw-bold">📦 Data Produk</h3>

<a href="<?= base_url('produk/create') ?>" class="btn btn-primary">
+ Tambah Produk
</a>

</div>

<div class="row">

<?php foreach($produk as $p): ?>

<div class="col-md-3 mb-4">

<div class="card shadow-sm border-0 text-center h-100">

<div class="card-body">

<?php if(!empty($p['foto'])): ?>

<img src="<?= base_url('uploads/'.$p['foto']) ?>"
class="rounded-circle mb-3"
style="width:120px;height:120px;object-fit:cover;">

<?php else: ?>

<img src="<?= base_url('images/1773294077_2578b8df2e9cae17bf3c.jpg') ?>"
class="rounded-circle mb-3"
style="width:120px;height:120px;object-fit:cover;">

<?php endif; ?>

<h5 class="fw-bold"><?= $p['nama_produk'] ?></h5>

<p class="text-muted mb-1">
Rp <?= number_format($p['harga'] ?? 0) ?>
</p>

<p class="small text-secondary">
<?= $p['deskripsi'] ?>
</p>

<div class="mt-3">

<a href="<?= base_url('produk/edit/'.$p['id']) ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="<?= base_url('produk/delete/'.$p['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus produk?')">
Hapus
</a>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

<?= $this->endSection() ?>