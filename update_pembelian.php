<?php 
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
        header("location:login.php?pesan=belum_login");
        exit();
}

$id_pembelian = $_GET['id'];

$query = "SELECT * FROM pembelian_emas WHERE id_pembelian='$id_pembelian'";
$data = mysqli_query($koneksi, $query);
$d = mysqli_fetch_array($data);

$page_title = 'Edit Pembelian Emas';
include 'header.php';
?>

<div class="form-card">
        <h2>Edit Pembelian Emas</h2>
        
        <form method="post" action="ubah_pembelian_aksi.php"> 
            <input type="hidden" name="id_pembelian" value="<?php echo $d['id_pembelian']; ?>">

            <div class="form-group">
                <label>ID Pemilik Akun:</label>
                <input type="text" value="<?php echo $d['id_user']; ?>" readonly class="readonly-input">
            </div>

            <div class="form-group">
                <label for="tanggal_beli">1. Tanggal Beli:</label>
                <input type="date" id="tanggal_beli" name="tanggal_beli" value="<?php echo $d['tanggal_beli']; ?>" required>
            </div>
            <div class="form-group">
                <label for="berat">2. Berat (gram):</label>
                <input type="number" id="berat" name="berat" step="0.01" value="<?php echo $d['berat']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="atas_nama">3. Atas Nama (Pembeli):</label>
                <input type="text" id="atas_nama" name="atas_nama" value="<?php echo $d['atas_nama']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="nama_bank">4. Nama Bank Tujuan:</label>
                <select id="nama_bank" name="nama_bank" required>
                    <?php 
                    $banks = ['BRI', 'BCA'];
                    foreach($banks as $bank) {
                        $selected = ($d['nama_bank'] == $bank) ? 'selected' : '';
                        echo "<option value=\"$bank\" $selected>$bank</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="keterangan">5. Keterangan (TEXT):</label>
                <textarea id="keterangan" name="keterangan" class="form-textarea" required><?php echo $d['keterangan']; ?></textarea>
            </div>

            <button type="submit" class="btn-submit">SIMPAN PERUBAHAN</button>
        </form>
    </div>

<?php include 'footer.php'; ?>