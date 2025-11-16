<?php 
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit();
}

$page_title = 'Daftar Akun Pengguna';
include 'header.php';
?>

<div class="table-container">
    <h2 class="page-title">Daftar Semua Akun Terdaftar</h2>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>NO</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Alamat</th>
                <th>Kode Pos</th>
                <th>OPSI</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            // Ambil kolom ID agar bisa digunakan untuk UPDATE/DELETE
            $query_akun = "SELECT id, nama, username, alamat, kode_pos FROM register ORDER BY nama ASC";
            $data_akun = mysqli_query($koneksi, $query_akun);
            while($d_akun = mysqli_fetch_array($data_akun)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($d_akun['nama']); ?></td>
                <td><?php echo htmlspecialchars($d_akun['username']); ?></td>
                <td><?php echo htmlspecialchars($d_akun['alamat']); ?></td>
                <td><?php echo htmlspecialchars($d_akun['kode_pos']); ?></td>
                <td class="opsi">
                    <a class="btn-sm btn-update" href="update_akun.php?id=<?php echo $d_akun['id']; ?>">UPDATE</a>
                    <a class="btn-sm btn-delete" href="delete_akun.php?id=<?php echo $d_akun['id']; ?>" onclick="return confirm('Yakin hapus akun <?php echo $d_akun['username']; ?>?')">DELETE</a>
                </td>
            </tr>
            <?php 
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>