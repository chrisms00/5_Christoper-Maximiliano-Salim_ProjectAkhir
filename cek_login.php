<?php 
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM register WHERE username='$username'";
$data = mysqli_query($koneksi, $query);

if (mysqli_num_rows($data) == 1) {
    $user = mysqli_fetch_assoc($data);
    
    if (password_verify($password, $user['password'])) {
        
        $_SESSION['id_user'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['status'] = "login";
        
        header("location:index_data.php");
        exit(); 
    } else {
        header("location:login.php?pesan=password_salah");
        exit();
    }
} else {
    header("location:login.php?pesan=username_tidak_ditemukan");
    exit();
}
?>