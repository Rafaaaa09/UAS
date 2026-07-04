<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>

<div class="card shadow">

<div class="card-header">
<h4>Profil Perusahaan</h4>
</div>

<div class="card-body">

<form action="/perusahaan/update" method="post">

<div class="mb-3">
<label>Nama Perusahaan</label>
<input type="text" name="nama_perusahaan" class="form-control"
value="<?= $perusahaan['nama_perusahaan'] ?? '' ?>">
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control" rows="4"><?= $perusahaan['deskripsi'] ?? '' ?></textarea>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"><?= $perusahaan['alamat'] ?? '' ?></textarea>
</div>

<div class="mb-3">
<label>Email</label>
<input type="text" name="email" class="form-control"
value="<?= $perusahaan['email'] ?? '' ?>">
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control"
value="<?= $perusahaan['telepon'] ?? '' ?>">
</div>

<button class="btn btn-primary">
Simpan
</button>

</form>

</div>

</div>

<?= $this->endSection() ?>