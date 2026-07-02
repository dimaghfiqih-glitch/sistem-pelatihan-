<?php
session_start();

require_once "../models/Pelatihan.php";

$pelatihan = new Pelatihan();


// ==================== TAMBAH ====================

if(isset($_POST['tambah'])){

    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $instruktur = $_POST['instruktur'];
    $kategori = $_POST['kategori'];
    $level = $_POST['level'];
    $durasi = $_POST['durasi'];
    $biaya = $_POST['biaya'];
    $tanggal = $_POST['tanggal'];

    // Upload gambar
    $gambar = "";

    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] != ""){

        $gambar = time()."_".$_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../upload/".$gambar
        );

    }

    if($pelatihan->tambah(
        $kode,
        $nama,
        $instruktur,
        $kategori,
        $level,
        $durasi,
        $biaya,
        $tanggal,
        $gambar
    )){

        header("Location: ../view/pelatihan/index.php");
        exit;

    }else{

        echo "Data gagal disimpan.";

    }

}



// ==================== HAPUS ====================

if(isset($_GET['hapus'])){

    $pelatihan->hapus($_GET['hapus']);

    header("Location: ../view/pelatihan/index.php");
    exit;

}
// ==================== UPDATE ====================

if(isset($_POST['update'])){

    $pelatihan->update(

        $_POST['id'],
        $_POST['kode'],
        $_POST['nama'],
        $_POST['instruktur'],
        $_POST['kategori'],
        $_POST['level'],
        $_POST['durasi'],
        $_POST['biaya'],
        $_POST['tanggal']

    );

    header("Location: ../view/pelatihan/index.php");
    exit;

}