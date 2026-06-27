<?php
include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM barang");
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Inventaris Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-box-seam"></i>
            Sistem Inventaris Barang
        </a>

    </div>

</nav>

<!-- Dashboard -->
<div class="container mt-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">
            Selamat Datang
        </h1>

        <p class="text-muted">
            Aplikasi Inventaris Barang Berbasis PHP Native & MySQL
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="dashboard-card">

                <i class="bi bi-box-seam-fill"></i>

                <h2><?= $total; ?></h2>

                <p>Total Barang</p>

            </div>

        </div>

    </div>

    <div class="text-center mt-5">

        <a href="tambah.php" class="btn btn-success btn-lg me-2">

            <i class="bi bi-plus-circle"></i>
            Tambah Barang

        </a>

        <a href="daftar.php" class="btn btn-primary btn-lg">

            <i class="bi bi-table"></i>
            Daftar Barang

        </a>

    </div>

    <div class="footer">

        <hr>

        <p>
            © 2026 Sistem Inventaris Barang | Universitas Trunojoyo Madura
        </p>

    </div>

</div>

</body>
</html>