</main>

<footer class="site-footer bg-dark text-light py-5">
  <div class="container">
    <div class="row mb-4">
      <div class="col-md-4 col-sm-6 mb-4">
        <h5 class="footer-title">Tentang GOLD INVEST</h5>
        <p class="footer-text">Platform terpercaya untuk mengelola dan memantau investasi emas pribadi Anda dengan mudah dan aman.</p>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <h5 class="footer-title">Tautan Cepat</h5>
        <ul class="footer-links">
          <li><a href="index_landing.php">Beranda</a></li>
          <li><a href="about.php">Tentang Kami</a></li>
          <li><a href="login.php">Login</a></li>
<?php if(isset($_SESSION['status']) && $_SESSION['status'] === 'login'): ?>
          <li><a href="index_data.php">Data Emas</a></li>
          <li><a href="tambah_pembelian.php">Tambah Data</a></li>
<?php endif; ?>
        </ul>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <h5 class="footer-title">Dukungan</h5>
        <p class="footer-text">
          <strong>Email:</strong> 2023070930@pppkpetra.sch.id<br>
          <strong>Telepon:</strong> +62 812 3345 9920<br>
          <strong>Jam Operasional:</strong> Senin - Jumat, 09:00 - 17:00 WIB
        </p>
      </div>
    </div>

    <hr class="footer-divider">

    <div class="row align-items-center pt-4">
      <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
        <p class="footer-copyright">&copy; <?php echo date('Y'); ?> GOLD INVEST. Semua hak dilindungi.</p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <ul class="footer-bottom-links">
          <li><a href="#">Kebijakan Privasi</a></li>
          <li><a href="#">Syarat & Ketentuan</a></li>
          <li><a href="#">Kontak</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
