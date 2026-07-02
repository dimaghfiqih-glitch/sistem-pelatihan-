<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:linear-gradient(135deg,#198754,#20c997);

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}

.card{

border:none;

border-radius:20px;

}

</style>

</head>

<body>

<div class="card shadow-lg" style="width:420px;">

<div class="card-body p-5">

<h2 class="text-center text-success">

💻 Login

</h2>

<p class="text-center text-muted">

Sistem Informasi Data Pelatihan

</p>

<form action="../controller/AuthController.php" method="POST">

<div class="mb-3">

<label>Username</label>

<input type="text"

class="form-control"

name="username"

required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"

class="form-control"

name="password"

required>

</div>

<button

class="btn btn-success w-100"

name="login">

Login

</button>

</form>

<hr>

<div class="text-center">

Belum punya akun?

<a href="auth/register.php">

Daftar

</a>

</div>

</div>

</div>

</body>

</html>