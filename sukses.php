<?php
session_start();
include 'include/koneksi.php';
$kode = isset($_GET['kode']) ? $_GET['kode'] : '';

$data = null;
if ($kode != '') {
    $kode_esc = mysqli_real_escape_string($conn, $kode);
    $q = mysqli_query($conn, "SELECT p.*, g.nama_galon FROM tbl_pesanan p JOIN tbl_galon g ON p.id_galon = g.id_galon WHERE p.kode_pesanan = '$kode_esc'");
    $data = mysqli_fetch_assoc($q);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand" href="index.php">GalonOnline</a>
</nav>

<div class="container mt-5 mb-5">
    <div class="card">
        <div class="card-body text-center">
            <h3>Terima kasih, pesanan Anda berhasil dibuat!</h3>
            <?php if ($data) { ?>
                <p class="mt-3">Kode Pesanan Anda:</p>
                <h4><span class="badge badge-success"><?php echo htmlspecialchars($data['kode_pesanan']); ?></span></h4>
                <p class="mt-3 mb-1">Produk: <strong><?php echo htmlspecialchars($data['nama_galon']); ?></strong></p>
                <p class="mb-1">Jumlah: <strong><?php echo (int)$data['jumlah']; ?> galon</strong></p>
                <p class="mb-3">Total Harga: <strong>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></strong></p>

                <p class="mb-1">Metode Pembayaran:
                    <strong>
                        <?php echo ($data['metode_bayar'] == 'dana') ? 'DANA (Transfer)' : 'Bayar di Tempat (COD)'; ?>
                    </strong>
                </p>

                <?php if ($data['metode_bayar'] == 'dana') { ?>
                    <hr>
                    <h5>Instruksi Pembayaran DANA</h5>
                    <p class="mb-1">Silakan transfer sebesar:</p>
                    <h4>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></h4>
                    <p class="mb-1">Ke akun DANA: <strong>08xx-xxxx-xxxx</strong> (ganti dengan nomor DANA toko Anda).</p>
                    <p class="mb-3">Setelah transfer, kirim bukti pembayaran ke WhatsApp admin.</p>
                <?php } else { ?>
                    <hr>
                    <p>Silakan siapkan uang tunai sebesar <strong>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></strong> untuk dibayarkan kepada kurir saat pesanan tiba.</p>
                <?php } ?>

                <a href="status-pesanan.php?kode=<?php echo urlencode($data['kode_pesanan']); ?>" class="btn btn-primary mt-3">Cek Status Pesanan</a>
            <?php } else if ($kode != '') { ?>
                <div class="alert alert-danger mt-3">Pesanan tidak ditemukan.</div>
            <?php } ?>
            <a href="index.php" class="btn btn-link mt-3">Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
