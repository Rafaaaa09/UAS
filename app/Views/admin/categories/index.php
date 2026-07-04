<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
    <h2>Daftar Kategori</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($categories as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= esc($c['name']) ?></td>
                <td><?= esc($c['description']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>
