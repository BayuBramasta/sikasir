<?php
require '../config/init.php';

$kode  = $_POST['kode'];
$nama  = $_POST['nama'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];

$stmt = $koneksi->prepare(
    "INSERT INTO tb_produk (kode_produk, nama_produk, harga, stok)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssii", $kode, $nama, $harga, $stok);
$stmt->execute();

header("Location: ../pages/produk.php");
exit;
