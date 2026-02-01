<?php
require '../config/init.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Keranjang kosong!");
}

$bayar = $_POST['bayar'];
$pelanggan_id = $_POST['pelanggan_id'] ?: NULL;
$user_id = $_SESSION['user_id'];

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['subtotal'];
}

if ($bayar < $total) {
    die("Uang bayar kurang!");
}

$kembalian = $bayar - $total;

/* ===============================
   SIMPAN KE TABEL PENJUALAN
================================ */
$stmt = $koneksi->prepare(
    "INSERT INTO tb_penjualan (total, bayar, kembalian, user_id, pelanggan_id)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("iiiii", $total, $bayar, $kembalian, $user_id, $pelanggan_id);
$stmt->execute();

$penjualan_id = $koneksi->insert_id;

/* ===============================
   SIMPAN DETAIL + UPDATE STOK
================================ */
foreach ($_SESSION['cart'] as $id_produk => $item) {

    $qty = $item['qty'];
    $harga = $item['harga'];
    $subtotal = $item['subtotal'];

    // simpan detail
    $stmt = $koneksi->prepare(
        "INSERT INTO tb_detail_penjualan
         (penjualan_id, produk_id, qty, harga, subtotal)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "iiiii",
        $penjualan_id,
        $id_produk,
        $qty,
        $harga,
        $subtotal
    );
    $stmt->execute();

    // kurangi stok
    $koneksi->query(
        "UPDATE tb_produk SET stok = stok - $qty WHERE id = $id_produk"
    );
}

/* ===============================
   CLEAR KERANJANG
================================ */
unset($_SESSION['cart']);

// echo "
// <h2>Transaksi Berhasil</h2>
// <p>Total: " . number_format($total) . "</p>
// <p>Bayar: " . number_format($bayar) . "</p>
// <p>Kembalian: " . number_format($kembalian) . "</p>
// <a href='../pages/kasir.php'>Transaksi Baru</a>
// ";
header("Location: ../pages/struk.php?id=$penjualan_id");
exit;
