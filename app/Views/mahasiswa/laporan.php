<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>

.header-laporan{
text-align:center;
margin-bottom:20px;
}

.logo{
width:80px;
margin-bottom:10px;
}

.ttd{
width:120px;
}

/* PRINT */
@media print{

.sidebar{
display:none;
}

.btn{
display:none;
}

.content{
margin-left:0;
}

}

</style>


<div class="header-laporan">

<img src="/img/umbrellacorpo-removebg-preview.png" class="logo">

<h4>UNIVERSITAS CONTOH INDONESIA</h4>
<h5>LAPORAN DATA MAHASISWA</h5>

<p>Tanggal Cetak : <?= date('d-m-Y') ?></p>

</div>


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


<br><br>

<div style="width:300px; float:right; text-align:center; margin-top:40px;">

<p>Admin</p>

<img src="/img/Drawing-removebg-preview.png" 
     style="width:180px; display:block; margin:auto;">

<p style="margin-top:10px;"><b><?= session()->get('username') ?></b></p>

</div>


<?= $this->endSection() ?>