<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-success text-white text-center">
<h3>Registrasi Akun</h3>
</div>

<div class="card-body">

<form action="../../controller/AuthController.php" method="POST">

<div class="mb-3">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Konfirmasi Password</label>
<input type="password" name="konfirmasi" class="form-control" required>
</div>

<button type="submit" name="register" class="btn btn-success w-100">
Daftar
</button>

</form>

<hr>

<p class="text-center">
Sudah punya akun?
<a href="../login.php">Login</a>
</p>

</div>

</div>

</div>
</div>
</div>

</body>
</html>