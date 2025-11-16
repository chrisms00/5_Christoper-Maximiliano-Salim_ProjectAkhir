<?php 
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
        header("location:login.php?pesan=belum_login");
        exit();
}

$id_akun = $_GET['id'];

$query = "SELECT * FROM register WHERE id='$id_akun'";
$data = mysqli_query($koneksi, $query);
$d = mysqli_fetch_array($data);

$page_title = 'Edit Akun Pengguna';
include 'header.php';
?>

<div class="form-card">
        <h2>Edit Akun Pengguna</h2>
        
        <form method="post" action="ubah_akun_aksi.php"> 
            <input type="hidden" name="id_akun" value="<?php echo $d['id']; ?>">

            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" value="<?php echo $d['nama']; ?>" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo $d['username']; ?>" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat" class="form-textarea" required><?php echo $d['alamat']; ?></textarea>
            </div>
            <div class="form-group">
                <label for="kode_pos">Kode Pos (6 Digit):</label>
                <input type="text" id="kode_pos" name="kode_pos" maxlength="6" pattern="\d{6}" title="Kode Pos harus 6 digit angka" value="<?php echo $d['kode_pos']; ?>" required>
            </div>
            
            <p class="hint">*Password tidak dapat diubah di halaman ini.</p>

            <button type="submit" class="btn-submit">SIMPAN PERUBAHAN AKUN</button>
        </form>
    </div>

<?php include 'footer.php'; ?>