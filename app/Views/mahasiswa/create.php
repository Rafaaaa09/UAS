<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white">
Tambah Mahasiswa
</div>

<div class="card-body">

<form action="/mahasiswa/store" method="post" enctype="multipart/form-data">

<div class="mb-3 text-center">

<img id="preview" src="/img/user.png" width="120" style="border-radius:50%;">

</div>

<div class="mb-3">

<label>Foto</label>

<input type="file" name="foto" class="form-control" onchange="previewImage(event)">

</div>

<div class="mb-3">

<label>Nama</label>

<input type="text" name="nama" class="form-control">

</div>

<div class="mb-3">

<label>NIM</label>

<input type="text" name="nim" class="form-control">

</div>

<div class="mb-3">

<label>Jurusan</label>

<select name="jurusan" class="form-control">

<option value="IT-7 SABTU">IT-7 SABTU</option>
<option value="IT7-MALAM">IT7-MALAM</option>

</select>

</div>

<button class="btn btn-success">Simpan</button>

<a href="/mahasiswa" class="btn btn-secondary">Kembali</a>

</form>

</div>

</div>

</div>

<script>

function previewImage(event){

var reader = new FileReader();

reader.onload = function(){
document.getElementById('preview').src = reader.result;
}

reader.readAsDataURL(event.target.files[0]);

}

</script>

<?= $this->endSection() ?>