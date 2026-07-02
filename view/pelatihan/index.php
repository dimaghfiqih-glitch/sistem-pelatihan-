<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../models/Pelatihan.php";

$pelatihan = new Pelatihan();
$data = $pelatihan->getAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Pelatihan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

.table thead{
    background:#198754;
    color:white;
}

.table tbody tr:hover{
    background:#eef8f2;
}

img{
    border-radius:8px;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

<div class="container">

<a class="navbar-brand fw-bold">

<i class="bi bi-laptop"></i>

SIPP

</a>

<div class="ms-auto">

<span class="text-white me-3">

<i class="bi bi-person-circle"></i>

<?= $_SESSION['nama']; ?>

</span>

<a href="../dashboard.php" class="btn btn-light btn-sm">

<i class="bi bi-house-door"></i>

Dashboard

</a>

<a href="../logout.php" class="btn btn-danger btn-sm">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<div class="d-flex justify-content-between align-items-center">

<h3>

<i class="bi bi-journal-code"></i>

Data Pelatihan Pemrograman

</h3>

<a href="tambah.php" class="btn btn-light">

<i class="bi bi-plus-circle"></i>

Tambah Data

</a>

</div>

</div>

<div class="card-body">

<input
type="text"
id="cari"
class="form-control mb-3"
placeholder="🔍 Cari Nama Pelatihan..."
onkeyup="cariData()">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle" id="tabel">

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Nama</th>

<th>Instruktur</th>

<th>Kategori</th>

<th>Level</th>

<th>Durasi</th>

<th>Biaya</th>

<th>Tanggal</th>

<th>Gambar</th>

<th width="160">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=$data->fetch_assoc()){

?>

<tr>

<td><?= $no++; ?></td>

<td>

<span class="badge bg-primary">

<?= $row['kode_pelatihan']; ?>

</span>

</td>

<td>

<b><?= $row['nama_pelatihan']; ?></b>

</td>

<td><?= $row['instruktur']; ?></td>

<td><?= $row['kategori']; ?></td>

<td>

<?php

if($row['level_pelatihan']=="Dasar"){

echo "<span class='badge bg-success'>Dasar</span>";

}elseif($row['level_pelatihan']=="Menengah"){

echo "<span class='badge bg-warning text-dark'>Menengah</span>";

}else{

echo "<span class='badge bg-danger'>Lanjutan</span>";

}

?>

</td>

<td>

<?= $row['durasi']; ?> Jam

</td>

<td>

Rp <?= number_format($row['biaya'],0,',','.'); ?>

</td>

<td>

<?= date('d-m-Y',strtotime($row['tanggal_mulai'])); ?>

</td>

<td>

<?php

if($row['gambar']!=""){

?>

<img src="../../upload/<?= $row['gambar']; ?>" width="80">

<?php

}else{

echo "<span class='text-secondary'>Tidak ada</span>";

}

?>

</td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a href="../../controller/PelatihanController.php?hapus=<?= $row['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus data ini?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

function cariData(){

let input=document.getElementById("cari").value.toLowerCase();

let tabel=document.getElementById("tabel");

let tr=tabel.getElementsByTagName("tr");

for(let i=1;i<tr.length;i++){

let td=tr[i].getElementsByTagName("td")[2];

if(td){

let txt=td.textContent||td.innerText;

tr[i].style.display=txt.toLowerCase().indexOf(input)>-1?"":"none";

}

}

}

</script>

</body>

</html>