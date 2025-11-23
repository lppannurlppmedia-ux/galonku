<?php
session_start();
include 'include/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM tbl_galon WHERE id_galon = $id");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Galon - <?php echo htmlspecialchars($data['nama_galon']); ?></title>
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
<li class="nav-item">
        <a class="nav-link" href="index.php">Beranda</a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="#">Detail Galon</a>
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
    <div class="row">
        <div class="col-md-5 mb-3">
            <div class="galon-image-wrapper detail-wrapper">
                <?php if ($data['foto'] != '') { ?>
                    <img src="uploads/<?php echo $data['foto']; ?>" class="img-fluid galon-image" alt="<?php echo htmlspecialchars($data['nama_galon']); ?>">
                <?php } else { ?>
                    <div class="no-image d-flex align-items-center justify-content-center h-100">
                        Tidak ada foto
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="col-md-7">
            <h3><?php echo htmlspecialchars($data['nama_galon']); ?></h3>
            <p><strong>Volume:</strong> <?php echo (float)$data['volume_liter']; ?> L</p>
            <p><strong>Harga:</strong> Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></p>
            <p><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></p>
            <hr>
            <h5>Form Pemesanan</h5>
            <?php if (!isset($_SESSION['user_id'])) { ?>
                <div class="alert alert-warning">
                    Anda harus <a href="user-login.php">login</a> atau <a href="user-register.php">daftar</a> terlebih dahulu sebelum memesan galon.
                </div>
            <?php } else { ?>
            <form action="proses-pesanan.php" method="post">
                <input type="hidden" name="id_galon" value="<?php echo $data['id_galon']; ?>">
                <p class="text-muted">Pesanan akan dikirim ke alamat yang tersimpan di akun Anda.</p>
                <div class="form-group">
                    <label>Jumlah Galon</label>
                    <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                </div>
                <button type="submit" class="btn btn-success btn-block">Kirim Pesanan via Sistem</button>
            </form>
            <?php } ?>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <small>&copy; <?php echo date('Y'); ?> Pemesanan Galon Online</small>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
