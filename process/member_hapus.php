<?php
require '../config/init.php';

$id = $_GET['id'];
$koneksi->query("DELETE FROM tb_pelanggan WHERE id=$id");

header("Location: ../pages/member.php");
exit;
