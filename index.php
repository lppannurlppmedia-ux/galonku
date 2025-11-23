<?php
session_start();
include 'include/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Galon Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand" href="index.php">GalonOnline</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
<li class="nav-item active">
        <a class="nav-link" href="index.php">Beranda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="status-pesanan.php">Cek Pesanan</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="admin/login.php">Admin</a>
      </li>
      <?php if (isset($_SESSION['user_id'])) { ?>
      <li class="nav-item">
        <a class="nav-link" href="#">Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="user-logout.php">Logout</a>
      </li>
      <?php } else { ?>
      <li class="nav-item">
        <a class="nav-link" href="user-login.php">Login</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="user-register.php">Daftar</a>
      </li>
      <?php } ?>
    </ul>
  </div>
</nav>

<div class="container mt-4 mb-5">
    <h3 class="mb-4 text-center">Pemesanan Galon Online</h3>
    <div class="row">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM tbl_galon ORDER BY id_galon DESC");
        if (mysqli_num_rows($query) == 0) {
            echo '<div class="col-12"><div class="alert alert-info text-center">Belum ada data galon. Silakan login sebagai admin dan tambahkan data.</div></div>';
        } else {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <div class="col-md-4 mb-4">
            <div class="card galon-card h-100">
                <div class="galon-image-wrapper">
                    <?php if ($row['foto'] != '') { ?>
                        <img src="uploads/<?php echo $row['foto']; ?>" class="card-img-top galon-image" alt="<?php echo htmlspecialchars($row['nama_galon']); ?>">
                    <?php } else { ?>
                        <div class="no-image d-flex align-items-center justify-content-center">
                            Tidak ada foto
                        </div>
                    <?php } ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama_galon']); ?></h5>
                    <p class="card-text mb-1">
                        Volume: <?php echo (float)$row['volume_liter']; ?> L
                    </p>
                    <p class="card-text text-primary font-weight-bold">
                        Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                    </p>
                    <a href="detail.php?id=<?php echo $row['id_galon']; ?>" class="btn btn-sm btn-primary mt-auto btn-block">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <small>&copy; <?php echo date('Y'); ?> Pemesanan Galon Online</small>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
