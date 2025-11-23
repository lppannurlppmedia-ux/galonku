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
    <title>Cek Status Pesanan Galon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand" href="index.php">GalonOnline</a>
</nav>

<div class="container mt-4 mb-5">
    <h3 class="mb-3 text-center">Cek Status Pesanan</h3>
    <form method="get" class="mb-4">
        <div class="input-group">
            <input type="text" name="kode" class="form-control" placeholder="Masukkan kode pesanan" value="<?php echo htmlspecialchars($kode); ?>" required>
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Cek</button>
            </div>
        </div>
    </form>

    <?php if ($kode != '' && !$data) { ?>
        <div class="alert alert-danger">Pesanan dengan kode tersebut tidak ditemukan.</div>
    <?php } ?>

    <?php if ($data) { 
        $status = $data['status'];
        $badge = 'secondary';
        $icon  = '⏳';
        if ($status == 'penjemputan') { $badge='warning'; $icon='🧺'; }
        elseif ($status == 'pengisian') { $badge='info'; $icon='🛢️'; }
        elseif ($status == 'pengiriman') { $badge='primary'; $icon='🚚'; }
        elseif ($status == 'diterima') { $badge='success'; $icon='✅'; }
    ?>
        <div class="card">
            <div class="card-body">
                <h5>Kode Pesanan: <span class="badge badge-dark"><?php echo htmlspecialchars($data['kode_pesanan']); ?></span></h5>
                <p class="mb-1">Nama Pemesan: <strong><?php echo htmlspecialchars($data['nama_lengkap']); ?></strong></p>
                <p class="mb-1">Produk: <strong><?php echo htmlspecialchars($data['nama_galon']); ?></strong></p>
                <p class="mb-1">Jumlah: <strong><?php echo (int)$data['jumlah']; ?> galon</strong></p>
                <p class="mb-1">Total Harga: <strong>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></strong></p>
                <p class="mb-1">Alamat:
                    <?php
                    echo htmlspecialchars($data['alamat_jalan']) . ', ';
                    if ($data['patokan'] != '') echo 'Patokan: ' . htmlspecialchars($data['patokan']) . ', ';
                    if ($data['rt_rw'] != '') echo 'RT/RW ' . htmlspecialchars($data['rt_rw']) . ', ';
                    echo htmlspecialchars($data['desa']) . ', Kec. ' . htmlspecialchars($data['kecamatan']) . ', ';
                    echo htmlspecialchars($data['kota']) . ', ' . htmlspecialchars($data['provinsi']);
                    ?>
                </p>
                <p class="mb-1">No. WA: <strong><?php echo htmlspecialchars($data['no_wa']); ?></strong></p>
                <p class="mb-1">Metode Pembayaran: 
                    <strong>
                        <?php echo ($data['metode_bayar'] == 'dana') ? 'DANA (Transfer)' : 'Bayar di Tempat (COD)'; ?>
                    </strong>
                </p>
                <p class="mb-0 mt-2">Status:
                    <span class="badge badge-<?php echo $badge; ?>">
                        <?php echo $icon . ' ' . strtoupper($status); ?>
                    </span>
                </p>
                <?php if ($data['metode_bayar'] == 'dana') { ?>
                    <hr>
                    <p class="mb-1"><strong>Instruksi Pembayaran DANA:</strong></p>
                    <p class="mb-1">Silakan transfer sebesar <strong>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></strong></p>
                    <p class="mb-1">Ke akun DANA: <strong>08xx-xxxx-xxxx</strong> (ganti dengan nomor DANA toko Anda).</p>
                    <p class="mb-0">Setelah transfer, kirim bukti pembayaran ke WhatsApp: <strong><?php echo htmlspecialchars($data['no_wa']); ?></strong> atau nomor admin.</p>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
</body>
</html>
