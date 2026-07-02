<?php
session_start();

require_once "../models/User.php";

// ================= REGISTER =================
if (isset($_POST['register'])) {

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password != $konfirmasi) {
        echo "<script>alert('Password tidak sama');history.back();</script>";
        exit;
    }

    $user = new User();

    $hasil = $user->register($nama, $username, $password);

    if ($hasil === true) {
        header("Location: ../view/login.php");
        exit;
    } else {
        echo "<script>alert('$hasil');history.back();</script>";
    }
}

// ================= LOGIN =================
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = new User();

    if ($user->login($username, $password)) {

        header("Location: ../view/dashboard.php");
        exit;

    } else {

        echo "<script>
        alert('Username atau Password Salah');
        history.back();
        </script>";

    }
}