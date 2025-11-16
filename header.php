<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Gold Invest'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="icon" href="favicon.png">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="index_landing.php">
      <img src="favicon.png" alt="Gold Invest Logo" class="navbar-logo">
      GOLD INVEST
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
<?php if(isset($_SESSION['status']) && $_SESSION['status'] === 'login'): ?>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page=='index_akun.php')? 'active' : ''; ?>" href="index_akun.php">Daftar Akun</a></li>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page=='index_data.php')? 'active' : ''; ?>" href="index_data.php">Data Emas</a></li>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page=='tambah_pembelian.php')? 'active' : ''; ?>" href="tambah_pembelian.php">+ Tambah Data</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['index_akun.php','index_data.php','tambah_pembelian.php','update_pembelian.php','update_akun.php']) ? 'parent-active' : ''; ?>" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">Hi, <?php echo isset($_SESSION['nama'])?htmlspecialchars($_SESSION['nama']):'User'; ?></a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
            <li><a class="dropdown-item" href="index_akun.php">Akun Saya</a></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </li>
<?php else: ?>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page=='about.php')? 'active' : ''; ?>" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page=='index_landing.php' || $current_page=='index.php')? 'active' : ''; ?>" href="index_landing.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page=='login.php')? 'active' : ''; ?>" href="login.php">Login</a></li>
<?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="py-4">
