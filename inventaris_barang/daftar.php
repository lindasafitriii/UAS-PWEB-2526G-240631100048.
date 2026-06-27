<?php
include 'functions.php';

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    $data = tampilData("SELECT * FROM barang 
        WHERE nama_barang LIKE '%$keyword%' 
        OR kategori LIKE '%$keyword%'");
} else {
    $data = tampilData("SELECT * FROM barang");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-box-seam"></i>
            Sistem Inventaris Barang
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                <i class="bi bi-table"></i>
                Daftar Inventaris Barang
            </h3>
        </div>

        <div class="card-body">

            <!-- Form Cari -->
            <form method="GET" class="row mb-3">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama barang atau kategori..."
                        value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">

                </div>

                <div class="col-md-2">

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                </div>

            </form>

            <!-- Tombol Tambah -->
            <a href="tambah.php" class="btn btn-success mb-3">
                <i class="bi bi-plus-circle"></i>
                Tambah Barang
            </a>

            <!-- Tabel -->
            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th width="180">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['nama_barang']; ?></td>

                    <td><?= $row['kategori']; ?></td>

                    <td><?= $row['jumlah']; ?></td>

                    <td><?= $row['kondisi']; ?></td>

                    <td><?= $row['lokasi']; ?></td>

                    <td>

                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </a>

                        <a href="hapus.php?id=<?= $row['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">

                            <i class="bi bi-trash"></i>
                            Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>