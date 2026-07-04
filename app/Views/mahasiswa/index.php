<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">📚 Data Mahasiswa</h3>
            <p class="text-muted mb-0">Kelola data mahasiswa dengan mudah</p>
        </div>

        <div>
            <button class="btn btn-outline-primary me-2" onclick="toggleSearch()">
                🔍 Cari
            </button>
            <a href="/mahasiswa/create" class="btn btn-primary">
                + Tambah Mahasiswa
            </a>
        </div>
    </div>

    <!-- SEARCH BOX -->
    <div id="searchBox" style="display:none;" class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="/mahasiswa">
                <div class="row">
                    <div class="col-md-10">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari nama atau NIM..." value="<?= service('request')->getGet('keyword'); ?>">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Cari</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success'); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- GRID MAHASISWA -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php foreach ($mahasiswa as $m): ?>
            <?php
            $fotoPath = FCPATH . 'uploads/' . ($m['foto'] ?? '');
            $fotoUrl  = (!empty($m['foto']) && file_exists($fotoPath)) 
                        ? '/uploads/' . $m['foto'] 
                        : '/uploads/1773272714_c2d7a2dbfa8838416dce.jpeg';
            ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <img src="<?= $fotoUrl ?>" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover;">
                        <h5 class="fw-bold"><?= $m['nama'] ?></h5>
                        <p class="mb-1"><?= $m['nim'] ?></p>
                        <span class="badge bg-secondary"><?= $m['jurusan'] ?></span>
                    </div>
                    <div class="card-footer text-center d-flex justify-content-around">
                        <a href="/mahasiswa/detail/<?= $m['id'] ?>" class="btn btn-sm btn-info">Detail</a>
                        <a href="/mahasiswa/edit/<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/mahasiswa/delete/<?= $m['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger">Hapus</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- CUSTOM PAGINATION -->
    <?php
        $currentPage = $pager->getCurrentPage();
        $totalPages  = $pager->getPageCount();
        $baseURL     = '/mahasiswa?page=';
    ?>
    <?php if($totalPages > 1): ?>
    <nav aria-label="Page navigation" class="mt-4 d-flex justify-content-center">
        <ul class="pagination">
            <!-- Previous -->
            <li class="page-item <?= ($currentPage == 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= ($currentPage > 1) ? $baseURL . ($currentPage-1) : '#' ?>">Prev</a>
            </li>

            <!-- Page Numbers -->
            <?php for($i=1; $i<=$totalPages; $i++): ?>
                <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $baseURL . $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <!-- Next -->
            <li class="page-item <?= ($currentPage == $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= ($currentPage < $totalPages) ? $baseURL . ($currentPage+1) : '#' ?>">Next</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

</div>

<script>
function toggleSearch() {
    const x = document.getElementById("searchBox");
    x.style.display = x.style.display === "none" ? "block" : "none";
}
</script>

<?= $this->endSection() ?>