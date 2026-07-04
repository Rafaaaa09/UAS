<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Galeri</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; font-family: 'Segoe UI', sans-serif; }
.card { border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
img { border-radius:8px; max-height:200px; object-fit:cover; }
</style>
</head>
<body>
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-7">
<div class="card p-4">
<h2 class="mb-4 text-center">Edit Galeri</h2>
<form action="/galeri/update/<?= $galeri['id'] ?>" method="post">
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="<?= esc($galeri['judul']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4" required><?= esc($galeri['deskripsi']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="text" name="foto" class="form-control" value="<?= esc($galeri['foto']) ?>">
        <?php if(!empty($galeri['foto'])): ?>
            <img src="<?= base_url('uploads/'.$galeri['foto']) ?>" class="mt-2 w-100">
        <?php endif; ?>
    </div>
    <div class="d-flex justify-content-between">
        <button class="btn btn-primary">Update</button>
        <a href="/galeri" class="btn btn-secondary">Batal</a>
    </div>
</form>
</div>
</div>
</div>
</div>
</body>
</html>