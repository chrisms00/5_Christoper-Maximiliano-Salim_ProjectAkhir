<?php
$page_title = 'Register Akun Baru';
include 'header.php';
?>

<div class="form-card">
        <h2>Register Akun Baru</h2>
        
        <form method="post" action="register_aksi.php"> 
            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat" class="form-textarea" required></textarea>
            </div>
            <div class="form-group">
                <label for="kode_pos">Kode Pos (6 Digit):</label>
                <input type="text" id="kode_pos" name="kode_pos" maxlength="6" pattern="\d{6}" title="Kode Pos harus 6 digit angka" required>
            </div>
            <button type="submit" class="btn-submit">Register</button>
        </form>

        <div class="text-center">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>

<?php include 'footer.php'; ?>