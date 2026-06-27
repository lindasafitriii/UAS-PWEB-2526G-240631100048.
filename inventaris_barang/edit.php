<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $jumlah      = $_POST['jumlah'];
    $kondisi     = $_POST['kondisi'];
    $lokasi      = $_POST['lokasi'];

    mysqli_query($conn,"UPDATE barang SET
        nama_barang='$nama_barang',
        kategori='$kategori',
        jumlah='$jumlah',
        kondisi='$kondisi',
        lokasi='$lokasi'
        WHERE id='$id'");

    echo "<script>
    alert('Data berhasil diubah');
    window.location='daftar.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="index.php">

<i class="bi bi-box-seam"></i>

Sistem Inventaris Barang

</a>

</div>

</nav>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h3>

<i class="bi bi-pencil-square"></i>

Edit Data Barang

</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">Nama Barang</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-box"></i>

</span>

<input
type="text"
name="nama_barang"
class="form-control"
value="<?= $row['nama_barang']; ?>"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">Kategori</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-tags"></i>

</span>

<input
type="text"
name="kategori"
class="form-control"
value="<?= $row['kategori']; ?>"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">Jumlah</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-123"></i>

</span>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $row['jumlah']; ?>"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">Kondisi</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-check-circle"></i>

</span>

<input
type="text"
name="kondisi"
class="form-control"
value="<?= $row['kondisi']; ?>"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">Lokasi</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-geo-alt"></i>

</span>

<input
type="text"
name="lokasi"
class="form-control"
value="<?= $row['lokasi']; ?>"
required>

</div>

</div>

<button type="submit" name="update" class="btn btn-warning">

<i class="bi bi-arrow-repeat"></i>

Update

</button>

<a href="daftar.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>