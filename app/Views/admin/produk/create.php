<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

<div class="row mb-4">

<div class="col">
<h3 class="fw-bold">Tambah Produk</h3>
<p class="text-muted">Tambahkan produk baru untuk website Umbrella Corporation</p>
</div>

</div>

<div class="card shadow-sm border-0">

<div class="card-body p-4">

<form action="/produk/store" method="post" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Foto Produk</label>
<input type="file" name="foto" class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Nama Produk</label>

<input type="text"
name="nama_produk"
class="form-control"
placeholder="Masukkan nama produk"
required>

</div>

</div>


<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Harga</label>

<input type="number"
name="harga"
class="form-control"
placeholder="Masukkan harga produk"
required>

</div>

</div>


<div class="mb-3">

<label class="form-label">Deskripsi Produk</label>

<textarea
name="deskripsi"
class="form-control"
rows="4"
placeholder="Masukkan deskripsi produk"></textarea>

</div>


<div class="d-flex justify-content-between">

<a href="/produk" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" class="btn btn-primary">
💾 Simpan Produk
</button>

</div>

</form>

</div>

</div>

</div>

<?= $this->endSection() ?>