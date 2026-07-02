<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../models/Pelatihan.php";

$pelatihan = new Pelatihan();
$data = $pelatihan->getById($_GET['id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelatihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3>Edit Data Pelatihan</h3>

<form action="../../controller/PelatihanController.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
<label>Kode Pelatihan</label>
<input type="text" name="kode" class="form-control"
value="<?= $data['kode_pelatihan']; ?>">
</div>

<div class="mb-3">
<label>Nama Pelatihan</label>
<input type="text" name="nama" class="form-control"
value="<?= $data['nama_pelatihan']; ?>">
</div>

<div class="mb-3">
<label>Instruktur</label>
<input type="text" name="instruktur" class="form-control"
value="<?= $data['instruktur']; ?>">
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text" name="kategori" class="form-control"
value="<?= $data['kategori']; ?>">
</div>

<div class="mb-3">
<label>Level</label>
<input type="text" name="level" class="form-control"
value="<?= $data['level_pelatihan']; ?>">
</div>

<div class="mb-3">
<label>Durasi</label>
<input type="number" name="durasi" class="form-control"
value="<?= $data['durasi']; ?>">
</div>

<div class="mb-3">
<label>Biaya</label>
<input type="number" name="biaya" class="form-control"
value="<?= $data['biaya']; ?>">
</div>

<div class="mb-3">
<label>Tanggal Mulai</label>
<input type="date" name="tanggal" class="form-control"
value="<?= $data['tanggal_mulai']; ?>">
</div>

<button class="btn btn-warning" name="update">
    Update
</button>

<a href="index.php" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>

</body>
</html>