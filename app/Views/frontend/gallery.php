<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gallery - Umbrella Corporation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0b0b0b;
    font-family:'Segoe UI', sans-serif;
}

/* CARD */
.gallery-card{
    position:relative;
    overflow:hidden;
    border-radius:12px;
    border:1px solid #333;
    background:#111;
    cursor:pointer;
    transition:0.3s;
}

.gallery-card:hover{
    transform:scale(1.03);
    box-shadow:0 0 20px #e60000;
}

/* IMAGE */
.gallery-img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:0.4s;
}

.gallery-card:hover .gallery-img{
    transform:scale(1.1);
}

/* OVERLAY */
.overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    display:flex;
    align-items:center;
    justify-content:center;
    opacity:0;
    transition:0.3s;
}

.overlay h5{
    color:#e60000;
    text-align:center;
    font-weight:bold;
}

/* SHOW OVERLAY */
.gallery-card:hover .overlay{
    opacity:1;
}

/* MODAL DESC */
.modal-description{
    color:white;
    font-size:0.95rem;
    margin-top:0.5rem;
}
</style>
</head>
<body>

<div class="container py-5">

<div class="mb-4 text-start">
    <a href="<?= base_url('/home') ?>" class="btn btn-outline-danger">
        ← Kembali ke Home
    </a>
</div>

<h2 class="text-center mb-5" style="color:#e60000;font-weight:bold;">
📸 Our Gallery
</h2>

<div class="row g-4 justify-content-center">
<?php if(!empty($galeri)): ?>
    <?php foreach($galeri as $g): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="gallery-card"
                 data-bs-toggle="modal"
                 data-bs-target="#lightboxModal"
                 data-title="<?= esc($g['judul']) ?>"
                 data-img="<?= base_url('uploads/'.$g['foto']) ?>"
                 data-desc="<?= esc($g['deskripsi']) ?>">
                <img src="<?= base_url('uploads/'.$g['foto']) ?>" class="gallery-img">
                <div class="overlay">
                    <h5><?= esc($g['judul']) ?></h5>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-center text-white">Belum ada galeri.</p>
<?php endif; ?>
</div>

</div>

<!-- MODAL -->
<div class="modal fade" id="lightboxModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark text-white" style="border:2px solid #e60000;">
      <div class="modal-header border-0 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="modal-title" id="modalTitle"></h5>
            <p class="modal-description" id="modalDesc"></p>
        </div>
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">← Kembali</button>
      </div>
      <div class="modal-body text-center p-0">
        <img id="modalImage" src="" class="img-fluid rounded-bottom" style="border-top:2px solid #e60000;">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
var modal = document.getElementById('lightboxModal');

modal.addEventListener('show.bs.modal', function (event){
    var button = event.relatedTarget;
    var title = button.getAttribute('data-title');
    var img = button.getAttribute('data-img');
    var desc = button.getAttribute('data-desc');

    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalImage').src = img;
    document.getElementById('modalDesc').innerText = desc;
});
</script>

</body>
</html>