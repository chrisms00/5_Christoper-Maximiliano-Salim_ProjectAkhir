<?php 
include 'koneksi.php';

$nama = $_POST['nama'];
$username = $_POST['username'];
$password_plain = $_POST['password'];
$alamat = $_POST['alamat'];
$kode_pos = $_POST['kode_pos'];


$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

$query = "INSERT INTO register (nama, username, password, alamat, kode_pos) VALUES ('$nama', '$username', '$password_hash', '$alamat', '$kode_pos')";

if (mysqli_query($koneksi, $query)) {
    header("location:login.php?pesan=registrasi_berhasil");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>