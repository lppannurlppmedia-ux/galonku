<?php
session_start();
include 'include/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: user-login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_galon      = intval($_POST['id_galon']);
    $id_user       = $_SESSION['user_id'];

    // ambil data user dari akun
    $qUser = mysqli_query($conn, "SELECT * FROM tbl_user WHERE id_user = " . intval($id_user));
    $user  = mysqli_fetch_assoc($qUser);
    if (!$user) {
        die("Data akun pengguna tidak ditemukan");
    }

    $nama_lengkap  = mysqli_real_escape_string($conn, $user['nama_lengkap']);
    $alamat_jalan  = mysqli_real_escape_string($conn, $user['alamat_jalan']);
    $patokan       = mysqli_real_escape_string($conn, $user['patokan']);
    $rt_rw         = mysqli_real_escape_string($conn, $user['rt_rw']);
    $desa          = mysqli_real_escape_string($conn, $user['desa']);
    $kecamatan     = mysqli_real_escape_string($conn, $user['kecamatan']);
    $kota          = mysqli_real_escape_string($conn, $user['kota']);
    $provinsi      = mysqli_real_escape_string($conn, $user['provinsi']);
    $no_wa         = mysqli_real_escape_string($conn, $user['no_wa']);
    $jumlah        = intval($_POST['jumlah']);
    $metode_bayar  = isset($_POST['metode_bayar']) ? mysqli_real_escape_string($conn, $_POST['metode_bayar']) : 'cod';
    $status        = 'penjemputan';
    $tgl_pesan     = date('Y-m-d H:i:s');

    $qGalon = mysqli_query($conn, "SELECT * FROM tbl_galon WHERE id_galon = $id_galon");
    $galon  = mysqli_fetch_assoc($qGalon);

    if (!$galon) {
        die("Data galon tidak ditemukan");
    }

    $total_harga = $galon['harga'] * $jumlah;

    // buat kode pesanan simple
    $kode_pesanan = 'GLN' . time();

    $sql = "INSERT INTO tbl_pesanan (kode_pesanan, id_user, id_galon, nama_lengkap, alamat_jalan, patokan, rt_rw, desa, kecamatan, kota, provinsi, no_wa, jumlah, total_harga, status, metode_bayar, tgl_pesan)
            VALUES ('$kode_pesanan', $id_user, $id_galon, '$nama_lengkap', '$alamat_jalan', '$patokan', '$rt_rw', '$desa', '$kecamatan', '$kota', '$provinsi', '$no_wa', $jumlah, $total_harga, '$status', '$metode_bayar', '$tgl_pesan')";

    if (mysqli_query($conn, $sql)) {
        header("Location: sukses.php?kode=" . urlencode($kode_pesanan));
        exit;
    } else {
        die("Gagal menyimpan pesanan: " . mysqli_error($conn));
    }
} else {
    header("Location: index.php");
    exit;
}
?>
