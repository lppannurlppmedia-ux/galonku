<?php
session_start();
include 'include/koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password     = mysqli_real_escape_string($conn, $_POST['password']);
    $password2    = mysqli_real_escape_string($conn, $_POST['password2']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $alamat_jalan = mysqli_real_escape_string($conn, $_POST['alamat_jalan']);
    $patokan      = mysqli_real_escape_string($conn, $_POST['patokan']);
    $rt_rw        = mysqli_real_escape_string($conn, $_POST['rt_rw']);
    $desa         = mysqli_real_escape_string($conn, $_POST['desa']);
    $kecamatan    = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $kota         = mysqli_real_escape_string($conn, $_POST['kota']);
    $provinsi     = mysqli_real_escape_string($conn, $_POST['provinsi']);
    $no_wa        = mysqli_real_escape_string($conn, $_POST['no_wa']);

    if ($password !== $password2) {
        $error = "Konfirmasi password tidak sama.";
    } else {
        // cek username
        $cek = mysqli_query($conn, "SELECT id_user FROM tbl_user WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan, silakan pilih yang lain.";
        } else {
            $pass_hash = MD5($password);
            $sql = "INSERT INTO tbl_user (username, password, nama_lengkap, alamat_jalan, patokan, rt_rw, desa, kecamatan, kota, provinsi, no_wa)
                    VALUES ('$username', '$pass_hash', '$nama_lengkap', '$alamat_jalan', '$patokan', '$rt_rw', '$desa', '$kecamatan', '$kota', '$provinsi', '$no_wa')";
            if (mysqli_query($conn, $sql)) {
                $success = "Pendaftaran berhasil. Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - GalonOnline</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand" href="index.php">GalonOnline</a>
</nav>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <strong>Daftar Akun</strong>
                </div>
                <div class="card-body">
                    <?php if ($error != '') { ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php } ?>
                    <?php if ($success != '') { ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php } ?>
                    <form method="post">
                        <h5 class="mb-3">Data Akun</h5>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Ulangi Password</label>
                                <input type="password" name="password2" class="form-control" required>
                            </div>
                        </div>

                        <hr>
                        <h5 class="mb-3">Data Identitas & Alamat</h5>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat (Nama Jalan/Kampung)</label>
                            <input type="text" name="alamat_jalan" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Patokan Rumah</label>
                            <input type="text" name="patokan" class="form-control">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>RT/RW</label>
                                <input type="text" name="rt_rw" class="form-control">
                            </div>
                            <div class="form-group col-md-8">
                                <label>Desa/Kelurahan</label>
                                <input type="text" name="desa" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Kota/Kabupaten</label>
                                <input type="text" name="kota" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Provinsi</label>
                            <input type="text" name="provinsi" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>No. WA Aktif</label>
                            <input type="text" name="no_wa" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success">Daftar</button>
                        <a href="user-login.php" class="btn btn-link">Sudah punya akun? Login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
