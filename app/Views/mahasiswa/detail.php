<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Detail Mahasiswa</h4>
        </div>

        <div class="card-body text-center">

            <?php  
            // Path ke foto mahasiswa
            $fotoPath = FCPATH . 'uploads/' . ($mahasiswa['foto'] ?? '');
            $fotoUrl  = (!empty($mahasiswa['foto']) && file_exists($fotoPath)) 
                        ? '/uploads/' . $mahasiswa['foto'] 
                        : '/img/user.png'; // default
            ?>

            <img src="<?= $fotoUrl ?>" width="150" height="150" 
                 style="border-radius:50%; object-fit:cover;" class="mb-3">

            <p><b>Nama :</b> <?= $mahasiswa['nama']; ?></p>
            <p><b>NIM :</b> <?= $mahasiswa['nim']; ?></p>
            <p><b>Jurusan :</b> <?= $mahasiswa['jurusan']; ?></p>

            <a href="/mahasiswa" class="btn btn-secondary mt-3">Kembali</a>

        </div>
    </div>

</div>

<?= $this->endSection() ?>