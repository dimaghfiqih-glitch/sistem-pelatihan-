<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelatihan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .title {
            font-weight: 700;
            color: #2c3e50;
        }

        .subtitle {
            color: #7f8c8d;
            font-size: 14px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
            transition: 0.2s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(13,110,253,0.2);
        }

        .btn-success {
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.2s;
        }

        .btn-success:hover {
            transform: scale(1.03);
        }

        .btn-secondary {
            border-radius: 10px;
        }

        .icon-box {
            font-size: 28px;
            color: #0d6efd;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="glass-card p-4">

                <div class="text-center mb-4">
                    <div class="icon-box">
                        <i class="bi bi-journal-plus"></i>
                    </div>
                    <h3 class="title">Tambah Pelatihan</h3>
                    <p class="subtitle">Isi data pelatihan dengan lengkap dan benar</p>
                </div>

                <form action="../../controller/PelatihanController.php" method="POST" enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Pelatihan</label>
                            <input type="text" name="kode" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Pelatihan</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Instruktur</label>
                            <input type="text" name="instruktur" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Level</label>
                            <input type="text" name="level" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Durasi (Jam)</label>
                            <input type="number" name="durasi" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Biaya</label>
                            <input type="number" name="biaya" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Upload Gambar</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>

                        <button class="btn btn-success" name="tambah">
                            <i class="bi bi-save"></i> Simpan Data
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

</body>
</html>