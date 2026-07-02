<?php
require_once __DIR__ . "/../config/Database.php";

class Pelatihan
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conn;
    }

    // Menampilkan semua data
    public function getAll()
    {
        return $this->conn->query("SELECT * FROM pelatihan ORDER BY id DESC");
    }

    // Menambah data
    public function tambah($kode, $nama, $instruktur, $kategori, $level, $durasi, $biaya, $tanggal, $gambar)
    {
        $query = $this->conn->prepare("
            INSERT INTO pelatihan
            (kode_pelatihan,nama_pelatihan,instruktur,kategori,level_pelatihan,durasi,biaya,tanggal_mulai,gambar)
            VALUES (?,?,?,?,?,?,?,?,?)
        ");

        $query->bind_param(
            "sssssidss",
            $kode,
            $nama,
            $instruktur,
            $kategori,
            $level,
            $durasi,
            $biaya,
            $tanggal,
            $gambar
        );

        return $query->execute();
    }

    // Mengambil data berdasarkan id
    public function getById($id)
    {
        $query = $this->conn->query("SELECT * FROM pelatihan WHERE id='$id'");
        return $query->fetch_assoc();
    }

    // Update data
    public function update($id, $kode, $nama, $instruktur, $kategori, $level, $durasi, $biaya, $tanggal)
    {
        $query = $this->conn->prepare("
            UPDATE pelatihan SET
            kode_pelatihan=?,
            nama_pelatihan=?,
            instruktur=?,
            kategori=?,
            level_pelatihan=?,
            durasi=?,
            biaya=?,
            tanggal_mulai=?
            WHERE id=?
        ");

        $query->bind_param(
            "sssssidsi",
            $kode,
            $nama,
            $instruktur,
            $kategori,
            $level,
            $durasi,
            $biaya,
            $tanggal,
            $id
        );

        return $query->execute();
    }

    // Hapus data
    public function hapus($id)
    {
        return $this->conn->query("DELETE FROM pelatihan WHERE id='$id'");
    }
}