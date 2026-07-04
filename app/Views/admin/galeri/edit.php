<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold">Edit Galeri</h3>
        <p class="text-muted">Ubah data galeri yang sudah ada</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="/galeri/update/<?= $galeri['id'] ?>" method="post" enctype="multipart/form-data">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <img id="preview" class="mt-3 rounded shadow-sm" style="width:150px;height:150px;object-fit:cover;" 
                         src="<?= base_url('uploads/'.$galeri['foto']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" value="<?= esc($galeri['judul']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= esc($galeri['deskripsi']) ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="/galeri" class="btn btn-secondary">← Kembali</a>
                <button type="submit" class="btn btn-primary">💾 Update Galeri</button>
            </div>

        </form>

    </div>
</div>

</div>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?= $this->endSection() ?>