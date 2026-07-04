<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

<h3 class="mb-4">Edit Produk</h3>

<div class="card shadow-sm">

<div class="card-body">

<form action="/produk/update/<?= $produk['id'] ?>" method="post" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Nama Produk</label>

<input type="text"
name="nama_produk"
class="form-control"
value="<?= $produk['nama_produk'] ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Harga</label>

<input type="number"
name="harga"
class="form-control"
value="<?= $produk['harga'] ?>"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="4"><?= $produk['deskripsi'] ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">Foto Produk</label>

<br>

<?php if(!empty($produk['foto'])): ?>

<img src="/uploads/<?= $produk['foto'] ?>"
style="width:120px;height:120px;object-fit:cover;border-radius:10px"
class="mb-2">

<?php endif; ?>

<input type="file" name="foto" class="form-control">

</div>

<div class="d-flex justify-content-between">

<a href="/produk" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" class="btn btn-success">
Update Produk
</button>

</div>

</form>

</div>

</div>

</div>

<?= $this->endSection() ?>