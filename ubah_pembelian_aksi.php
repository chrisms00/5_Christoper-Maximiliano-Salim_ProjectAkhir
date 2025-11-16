<?php 
include 'koneksi.php';

$id_pembelian = $_POST['id_pembelian'];
$tanggal_beli = $_POST['tanggal_beli'];
$berat = $_POST['berat'];
$atas_nama = $_POST['atas_nama']; 
$nama_bank = $_POST['nama_bank'];
$keterangan = $_POST['keterangan'];

$query = "UPDATE pembelian_emas SET 
          tanggal_beli='$tanggal_beli', 
          berat='$berat', 
          atas_nama='$atas_nama', 
          nama_bank='$nama_bank',
          keterangan='$keterangan'
          WHERE id_pembelian='$id_pembelian'";

if (mysqli_query($koneksi, $query)) {
    header("location:index_data.php?pesan=update_berhasil");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>