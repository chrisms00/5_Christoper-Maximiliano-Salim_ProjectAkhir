<?php 
include 'koneksi.php';

$id_pembelian = $_GET['id'];

$query = "DELETE FROM pembelian_emas WHERE id_pembelian='$id_pembelian'";

if (mysqli_query($koneksi, $query)) {
    header("location:index_data.php?pesan=hapus_berhasil");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>