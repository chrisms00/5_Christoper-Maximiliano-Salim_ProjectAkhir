<?php 
include 'koneksi.php';

$id_akun = $_POST['id_akun'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$alamat = $_POST['alamat'];
$kode_pos = $_POST['kode_pos'];

$query = "UPDATE register SET 
          nama='$nama', 
          username='$username', 
          alamat='$alamat', 
          kode_pos='$kode_pos'
          WHERE id='$id_akun'";

if (mysqli_query($koneksi, $query)) {
    header("location:index_akun.php?pesan=update_berhasil");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>