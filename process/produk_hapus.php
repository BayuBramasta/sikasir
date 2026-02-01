<?php
require '../config/init.php';

$id = $_GET['id'];

$koneksi->query("DELETE FROM tb_produk WHERE id=$id");

header("Location: ../pages/produk.php");
exit;
