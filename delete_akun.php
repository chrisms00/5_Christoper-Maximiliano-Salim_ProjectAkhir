<?php 
include 'koneksi.php';

$id_akun = $_GET['id'];

$query = "DELETE FROM register WHERE id='$id_akun'";

if (mysqli_query($koneksi, $query)) {
    header("location:index_akun.php?pesan=hapus_berhasil");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>