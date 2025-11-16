<?php
$page_title = 'Login Akun';
include 'header.php';
?>

<div class="form-card">
        <h2>Login Akun</h2>
        
        <?php 
        // Bagian untuk menampilkan pesan error jika ada
        if(isset($_GET['pesan'])){
            $pesan = $_GET['pesan'];
            if($pesan == "username_tidak_ditemukan"){
                echo "<p class='msg msg-error'>Username tidak ditemukan!</p>";
            }else if($pesan == "password_salah"){
                echo "<p class='msg msg-error'>Password salah!</p>";
            }else if($pesan == "belum_login"){
                echo "<p class='msg msg-warning'>Anda harus login untuk mengakses halaman ini.</p>";
            }
        }
        ?>

        <form method="post" action="cek_login.php"> 
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="text-center">
            Belum punya akun? <a href="register.php">Register</a>
        </div>
    </div>

<?php include 'footer.php'; ?>