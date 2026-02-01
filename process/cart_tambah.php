<?php
require '../config/init.php';

$id  = $_POST['produk_id'];
$qty = $_POST['qty'];

$produk = $koneksi->query("SELECT * FROM tb_produk WHERE id=$id")->fetch_assoc();

if ($qty > $produk['stok']) {
    die("<script>alert('Stok tidak cukup!')</script>");
    // echo "<script>alert('Stok tidak cukup!')</script>";
}

if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
        'nama' => $produk['nama_produk'],
        'harga' => $produk['harga'],
        'qty' => $qty,
        'subtotal' => $produk['harga'] * $qty
    ];
} else {
    $_SESSION['cart'][$id]['qty'] += $qty;
    $_SESSION['cart'][$id]['subtotal'] =
        $_SESSION['cart'][$id]['qty'] * $_SESSION['cart'][$id]['harga'];
}

header("Location: ../pages/kasir.php");
exit;
