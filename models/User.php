<?php
require_once "../config/Database.php";

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conn;
    }

    public function register($nama, $username, $password)
    {
        $cek = $this->conn->prepare("SELECT id FROM users WHERE username=?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {
            return "Username sudah digunakan!";
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $query = $this->conn->prepare("INSERT INTO users(nama, username, password) VALUES(?,?,?)");
        $query->bind_param("sss", $nama, $username, $passwordHash);

        if ($query->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function login($username, $password)
    {
        $query = $this->conn->prepare("SELECT * FROM users WHERE username=?");
        $query->bind_param("s", $username);
        $query->execute();

        $hasil = $query->get_result();

        if ($hasil->num_rows > 0) {

            $user = $hasil->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                $_SESSION['id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['username'] = $user['username'];

                return true;
            }
        }

        return false;
    }

} // Penutup class
?>