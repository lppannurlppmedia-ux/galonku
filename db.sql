CREATE DATABASE IF NOT EXISTS db_galon;
USE db_galon;

CREATE TABLE IF NOT EXISTS tbl_admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

INSERT INTO tbl_admin (username, password) VALUES
('admin', MD5('admin'));


CREATE TABLE IF NOT EXISTS tbl_user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  alamat_jalan VARCHAR(200) NOT NULL,
  patokan VARCHAR(200),
  rt_rw VARCHAR(50),
  desa VARCHAR(100) NOT NULL,
  kecamatan VARCHAR(100) NOT NULL,
  kota VARCHAR(100) NOT NULL,
  provinsi VARCHAR(100) NOT NULL,
  no_wa VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS tbl_galon (
  id_galon INT AUTO_INCREMENT PRIMARY KEY,
  nama_galon VARCHAR(100) NOT NULL,
  volume_liter DECIMAL(10,2) NOT NULL,
  harga DECIMAL(15,2) NOT NULL,
  deskripsi TEXT,
  foto VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS tbl_pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  kode_pesanan VARCHAR(50) NOT NULL,
  id_user INT NOT NULL,
  id_galon INT NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  alamat_jalan VARCHAR(200) NOT NULL,
  patokan VARCHAR(200),
  rt_rw VARCHAR(50),
  desa VARCHAR(100) NOT NULL,
  kecamatan VARCHAR(100) NOT NULL,
  kota VARCHAR(100) NOT NULL,
  provinsi VARCHAR(100) NOT NULL,
  no_wa VARCHAR(20) NOT NULL,
  jumlah INT NOT NULL,
  total_harga DECIMAL(15,2) NOT NULL,
  status ENUM('penjemputan','pengisian','pengiriman','diterima') DEFAULT 'penjemputan',
  metode_bayar ENUM('cod','dana') NOT NULL DEFAULT 'cod',
  tgl_pesan DATETIME NOT NULL,
  FOREIGN KEY (id_galon) REFERENCES tbl_galon(id_galon),
  FOREIGN KEY (id_user) REFERENCES tbl_user(id_user)
);
