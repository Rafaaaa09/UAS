<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:Arial;
}

/* SIDEBAR */
.sidebar{
height:100vh;
width:240px;
position:fixed;
background:#0d6efd;
padding-top:20px;
color:white;
}

/* MENU */
.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:rgba(255,255,255,0.1);
}

/* PROFILE */
.profile{
text-align:center;
margin-bottom:20px;
}

.profile img{
width:80px;
height:80px;
border-radius:50%;
object-fit:cover;
border:3px solid white;
}

/* CONTENT */
.content{
margin-left:240px;
padding:30px;
}

</style>

</head>

<body>


<!-- SIDEBAR -->
<div class="sidebar">

<div class="profile">

<img src="/img/WhatsApp Image 2026-03-14 at 10.48.43.jpeg">

<h6 class="mt-2"><?= session()->get('username'); ?></h6>

</div>

<hr style="color:white">

<a href="/dashboard">📊 Dashboard</a>

<a href="/perusahaan">🏢 Profil Perusahaan</a>

<a href="/produk">📦 Produk</a>

<a href="/galeri">🖼 Galeri</a>

<a href="/users">👤 User Admin</a>

<a href="/logout">🚪 Logout</a>

</div>


<!-- CONTENT -->
<div class="content">

<?= $this->renderSection('content') ?>

</div>

</body>
</html>