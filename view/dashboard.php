<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Informasi Data Pelatihan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#eef3f8;
        }

        .navbar{
            box-shadow:0px 2px 10px rgba(0,0,0,.2);
        }

        .hero{

            background:linear-gradient(135deg,#198754,#20c997);

            color:white;

            border-radius:20px;

            padding:40px;

            margin-top:30px;

        }

        .card-menu{

            transition:.3s;

            border:none;

            border-radius:15px;

        }

        .card-menu:hover{

            transform:translateY(-10px);

            box-shadow:0 10px 20px rgba(0,0,0,.2);

        }

        footer{

            margin-top:60px;

            text-align:center;

            color:gray;

        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">

<div class="container">

<a class="navbar-brand fw-bold">

<i class="bi bi-laptop"></i>

SIPP

</a>

<div class="ms-auto">

<span class="text-white">

<i class="bi bi-person-circle"></i>

<?= $_SESSION['nama']; ?>

</span>

<a href="logout.php"

class="btn btn-light btn-sm ms-3">

Logout

</a>

</div>

</div>

</nav>


<div class="container">

<div class="hero">

<h2>

<i class="bi bi-code-slash"></i>

Sistem Informasi Data Pelatihan Pemrograman

</h2>

<p>

Selamat Datang

<b><?= $_SESSION['nama']; ?></b>

di Sistem Informasi Data Pelatihan Pemrograman.

</p>

</div>


<div class="row mt-5">

<div class="col-md-4">

<div class="card card-menu shadow">

<div class="card-body text-center">

<h1>

<i class="bi bi-journal-code text-success"></i>

</h1>

<h4>Data Pelatihan</h4>

<p>

Kelola seluruh data pelatihan.

</p>

<a href="pelatihan/index.php"

class="btn btn-success">

Masuk

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card card-menu shadow">

<div class="card-body text-center">

<h1>

<i class="bi bi-plus-circle text-primary"></i>

</h1>

<h4>Tambah Pelatihan</h4>

<p>

Menambahkan pelatihan baru.

</p>

<a href="pelatihan/tambah.php"

class="btn btn-primary">

Tambah

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card card-menu shadow">

<div class="card-body text-center">

<h1>

<i class="bi bi-box-arrow-right text-danger"></i>

</h1>

<h4>Logout</h4>

<p>

Keluar dari aplikasi.

</p>

<a href="logout.php"

class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</div>

<div class="row mt-5">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-success">

<i class="bi bi-check-circle-fill"></i>

CRUD

</h3>

<p>

Tambah, Edit, Hapus Data.

</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-primary">

<i class="bi bi-person-lock"></i>

Login

</h3>

<p>

Login menggunakan Session.

</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-warning">

<i class="bi bi-cpu"></i>

OOP PHP

</h3>

<p>

Class, Object, Method,

Constructor.

</p>

</div>

</div>

</div>

</div>

<footer>

<hr>

<p>

© <?= date('Y'); ?>

Sistem Informasi Data Pelatihan Pemrograman

<br>

Dibuat Oleh :

<b>Dimagh Fiqih</b>

</p>

</footer>

</div>

</body>

</html>