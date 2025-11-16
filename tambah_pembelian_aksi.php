<?php 
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit();
}

$id_user = $_SESSION['id_user'];

$atas_nama = $_POST['atas_nama']; 
$nama_bank = $_POST['nama_bank']; 
$tempat_pembelian = $_POST['tempat_pembelian']; 

$tanggal_beli = $_POST['tanggal_beli'];
$berat = $_POST['berat'];
$keterangan = $_POST['keterangan'];

$query = "INSERT INTO pembelian_emas (id_user, atas_nama, tanggal_beli, berat, nama_bank, tempat_pembelian, keterangan) 
          VALUES ('$id_user', '$atas_nama', '$tanggal_beli', '$berat', '$nama_bank', '$tempat_pembelian', '$keterangan')";

if (mysqli_query($koneksi, $query)) {
    header("location:index_data.php?pesan=tambah_berhasil");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>