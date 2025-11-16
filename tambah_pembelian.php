<?php 
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit();
}

$query_users = "SELECT nama FROM register ORDER BY nama ASC";
$data_users = mysqli_query($koneksi, $query_users);

if (!$data_users) {
    die("Query data user gagal: " . mysqli_error($koneksi));
}
?>

<?php
$page_title = 'Tambah Pembelian Emas';
include 'header.php';
?>

<div class="form-card">
    <h2>Input Pembelian Emas</h2>
    
    <form method="post" action="tambah_pembelian_aksi.php"> 
        <div class="form-group">
            <label for="tanggal_beli">Tanggal Beli:</label>
            <input type="date" id="tanggal_beli" name="tanggal_beli" required>
        </div>
        <div class="form-group">
            <label for="berat">Berat (gram):</label>
            <input type="number" id="berat" name="berat" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label for="atas_nama">Atas Nama (Pembeli):</label>
            <select id="atas_nama" name="atas_nama" required>
                <option value="">Pilih Pembeli</option>
                <?php while($user = mysqli_fetch_array($data_users)) { ?>
                    <option value="<?php echo htmlspecialchars($user['nama']); ?>"><?php echo htmlspecialchars($user['nama']); ?></option>
                <?php } ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="nama_bank">Nama Bank Tujuan Penarikan:</label>
            <select id="nama_bank" name="nama_bank" required>
                <option value="">Pilih Bank</option>
                <option value="BRI">BRI</option>
                <option value="BCA">BCA</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="tempat_pembelian">Tempat Pembelian Emas:</label>
            <input type="text" id="tempat_pembelian" name="tempat_pembelian" required>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan:</label>
            <textarea id="keterangan" name="keterangan" class="form-textarea" required></textarea>
        </div>

        <button type="submit" class="btn-submit">SIMPAN DATA</button>
    </form>
</div>

<?php include 'footer.php'; ?>