<?php

include 'koneksi.php';

// Function untuk menampilkan data
function tampilData($query)
{
    global $conn;

    $hasil = mysqli_query($conn, $query);

    return $hasil;
}

// Function untuk menghapus data
function hapusData($id)
{
    global $conn;

    mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

    return mysqli_affected_rows($conn);
}

?>