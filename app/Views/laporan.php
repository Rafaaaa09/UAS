<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">📄 Laporan Data Mahasiswa</h3>

<button onclick="window.print()" class="btn btn-success mb-3">
🖨 Print Laporan
</button>

<div class="card">

<div class="card-body">

<table class="table table-bordered">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Jurusan</th>
</tr>

</thead>

<tbody>

<?php $no=1; foreach($mahasiswa as $m): ?>

<tr>

<td><?= $no++ ?></td>
<td><?= $m['nama'] ?></td>
<td><?= $m['nim'] ?></td>
<td><?= $m['jurusan'] ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?= $this->endSection() ?>