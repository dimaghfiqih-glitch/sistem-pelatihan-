<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="../dashboard.php">

💻 SIPP

</a>

<button class="navbar-toggler" type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link" href="../dashboard.php">

Dashboard

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="index.php">

Pelatihan

</a>

</li>

<li class="nav-item">

<a class="nav-link text-warning">

<?= $_SESSION['nama']; ?>

</a>

</li>

<li class="nav-item">

<a class="nav-link text-danger"

href="../logout.php">

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>