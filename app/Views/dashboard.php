<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">

<!-- CARD TOTAL -->
<div class="col-md-4">

<div class="card shadow border-0">

<div class="card-body">

<h6 class="text-muted">Total Mahasiswa</h6>

<h1 class="fw-bold text-primary"><?= $total ?></h1>

</div>

</div>

</div>

</div>


<!-- CARD GRAFIK -->
<div class="card mt-4 shadow border-0">

<div class="card-body">

<h5 class="mb-3">Grafik Mahasiswa per Jurusan</h5>

<canvas id="chartMahasiswa" height="100"></canvas>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const jurusan = [
<?php foreach($grafik as $g){ ?>
"<?= $g->jurusan ?>",
<?php } ?>
];

const jumlah = [
<?php foreach($grafik as $g){ ?>
<?= $g->jumlah ?>,
<?php } ?>
];

const ctx = document.getElementById('chartMahasiswa').getContext('2d');

// gradient warna
const gradient = ctx.createLinearGradient(0,0,0,400);
gradient.addColorStop(0,"rgba(54,162,235,0.9)");
gradient.addColorStop(1,"rgba(54,162,235,0.3)");

new Chart(ctx, {

type: 'bar',

data: {

labels: jurusan,

datasets: [{

label: 'Jumlah Mahasiswa',
data: jumlah,
backgroundColor: gradient,
borderRadius: 10,
borderWidth: 0

}]

},

options: {

responsive: true,

plugins: {

legend: {
display: false
}

},

scales: {

y: {

beginAtZero: true,

grid: {
color: "rgba(0,0,0,0.05)"
}

},

x: {

grid: {
display:false
}

}

},

animation: {
duration: 1500
}

}

});

</script>

<?= $this->endSection() ?>