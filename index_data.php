<?php 
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
        header("location:login.php?pesan=belum_login");
        exit();
}

$id_user_session = $_SESSION['id_user'];
$page_title = 'Data Pembelian Emas';
include 'header.php';

?>

<div class="table-container container">
        <h2 class="page-title">Data Pembelian Emas Anda</h2>

        <?php 
        if(isset($_GET['pesan'])){
                echo "<p class='msg'>Data berhasil di".$_GET['pesan']."!</p>";
        }
        ?>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>NO</th>
                <th>Atas Nama</th>
                <th>Tanggal Beli</th>
                <th>Berat (gr)</th>
                <th>Nama Bank</th>
                <th>Keterangan</th>
                <th>OPSI</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $query_data = "SELECT * FROM pembelian_emas WHERE id_user = '$id_user_session' ORDER BY tanggal_beli DESC";
            $data = mysqli_query($koneksi, $query_data);
            
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($d['atas_nama']); ?></td>
                <td><?php echo htmlspecialchars($d['tanggal_beli']); ?></td>
                <td><?php echo htmlspecialchars($d['berat']); ?></td>
                <td><?php echo htmlspecialchars($d['nama_bank']); ?></td>
                <td><?php echo htmlspecialchars($d['keterangan']); ?></td>
                <td class="opsi">
                    <a href="update_pembelian.php?id=<?php echo $d['id_pembelian']; ?>">UPDATE</a>
                    <a href="delete_pembelian.php?id=<?php echo $d['id_pembelian']; ?>" onclick="return confirm('Yakin hapus data ini?')">DELETE</a>
                </td>
            </tr>
            <?php 
            }
            ?>
        </tbody>
    </table>
    </div>

<?php include 'footer.php'; ?>