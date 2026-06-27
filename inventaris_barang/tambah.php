<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $jumlah      = $_POST['jumlah'];
    $kondisi     = $_POST['kondisi'];
    $lokasi      = $_POST['lokasi'];

    $query = mysqli_query($conn,"INSERT INTO barang VALUES(
        '',
        '$nama_barang',
        '$kategori',
        '$jumlah',
        '$kondisi',
        '$lokasi'
    )");

    if($query){
        echo "<script>
        alert('Data berhasil ditambahkan');
        window.location='daftar.php';
        </script>";
    }else{
        echo "<script>
        alert('Data gagal ditambahkan');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Barang</title>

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

<div class="card-header bg-success text-white">

<h3>

<i class="bi bi-plus-circle"></i>

Tambah Data Barang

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
required>

</div>

</div>

<button type="submit" name="simpan" class="btn btn-success">

<i class="bi bi-save"></i>

Simpan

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