<?php
require '../config/init.php';

$nama = $_POST['nama'];
$no_hp = $_POST['no_hp'];

$stmt = $koneksi->prepare(
    "INSERT INTO tb_pelanggan (nama, no_hp) VALUES (?, ?)"
);
$stmt->bind_param("ss", $nama, $no_hp);
$stmt->execute();

header("Location: ../pages/member.php");
exit;
