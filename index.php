<?php
include "koneksi.php";

$totalUser = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Belajar API</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:linear-gradient(180deg,#198754,#145c32);
    color:white;
}

.sidebar h3{
    text-align:center;
    padding:25px 0;
    font-weight:bold;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:15px 25px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
    padding-left:35px;
}

.main{
    margin-left:250px;
    padding:30px;
}

.navbar-custom{
    background:white;
    border-radius:15px;
    padding:15px 25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.stat-card{
    border:none;
    border-radius:18px;
    color:white;
    background:linear-gradient(135deg,#0d6efd,#4f8dfd);
}

.menu-card{
    border:none;
    border-radius:18px;
    transition:.3s;
}

.menu-card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 20px rgba(0,0,0,.15);
}

.icon{
    font-size:45px;
}

.table{
    margin-bottom:0;
}

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

<h3>
<i class="bi bi-code-slash"></i><br>
Belajar API
</h3>

<a href="index.php">
<i class="bi bi-house-door-fill"></i>
Dashboard
</a>

<a href="praktikum3.html">
<i class="bi bi-table"></i>
Praktikum 3
</a>

<a href="praktikum4.html">
<i class="bi bi-arrow-repeat"></i>
Praktikum 4
</a>

<a href="praktikum5.html">
<i class="bi bi-upload"></i>
Praktikum 5
</a>

<a href="tugas_mandiri.html">
<i class="bi bi-list-check"></i>
Tugas Mandiri
</a>

</div>

<!-- Main -->

<div class="main">

<div class="navbar-custom d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="mb-0">
Dashboard Belajar API
</h3>

<small class="text-muted">
PHP • MySQL • Fetch API
</small>

</div>

<div>

<span class="badge bg-success p-3">
Administrator
</span>

</div>

</div>

<!-- Statistik -->

<div class="row mb-4">

<div class="col-lg-4">

<div class="card stat-card shadow">

<div class="card-body">

<h6>Total User</h6>

<h1><?= $totalUser ?></h1>

</div>

</div>

</div>

</div>

<!-- Menu -->

<div class="row g-4">

<div class="col-lg-3">

<div class="card menu-card shadow h-100">

<div class="card-body text-center">

<div class="icon text-success">
<i class="bi bi-table"></i>
</div>

<h5>Praktikum 3</h5>

<p>
Menampilkan data user dalam tabel.
</p>

<a href="praktikum3.html"
class="btn btn-success w-100">

Buka

</a>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card menu-card shadow h-100">

<div class="card-body text-center">

<div class="icon text-warning">
<i class="bi bi-arrow-repeat"></i>
</div>

<h5>Praktikum 4</h5>

<p>
Loading dan Error Handling.
</p>

<a href="praktikum4.html"
class="btn btn-warning w-100">

Buka

</a>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card menu-card shadow h-100">

<div class="card-body text-center">

<div class="icon text-danger">
<i class="bi bi-upload"></i>
</div>

<h5>Praktikum 5</h5>

<p>
POST Data ke Database.
</p>

<a href="praktikum5.html"
class="btn btn-danger w-100">

Buka

</a>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card menu-card shadow h-100">

<div class="card-body text-center">

<div class="icon text-primary">
<i class="bi bi-list-check"></i>
</div>

<h5>Tugas Mandiri</h5>

<p>
Data Todo API dengan status selesai.
</p>

<a href="tugas_mandiri.html"
class="btn btn-primary w-100">

Buka

</a>

</div>

</div>

</div>

</div>

<!-- Informasi -->

<div class="card shadow mt-5">

<div class="card-header bg-success text-white">

<h5 class="mb-0">
Informasi Sistem
</h5>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="250">
Database
</th>

<td>
belajar_api
</td>

</tr>

<tr>

<th>
Bahasa
</th>

<td>
PHP + JavaScript (Fetch API)
</td>

</tr>

<tr>

<th>
Database
</th>

<td>
MySQL
</td>

</tr>

<tr>

<th>
Framework CSS
</th>

<td>
Bootstrap 5
</td>

</tr>

<tr>

<th>
Status
</th>

<td>
<span class="badge bg-success">
Aktif
</span>
</td>

</tr>

</table>

</div>

</div>

</div>

</body>

</html>