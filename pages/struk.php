<?php
require '../config/init.php';

$id = $_GET['id'];

// ambil data penjualan
$penjualan = $koneksi->query(
    "SELECT p.*, u.username, pl.nama AS nama_pelanggan
     FROM tb_penjualan p
     JOIN tb_users u ON p.user_id = u.id
     LEFT JOIN tb_pelanggan pl ON p.pelanggan_id = pl.id
     WHERE p.id = $id"
)->fetch_assoc();

// ambil detail
$detail = $koneksi->query(
    "SELECT d.*, pr.nama_produk
     FROM tb_detail_penjualan d
     JOIN tb_produk pr ON d.produk_id = pr.id
     WHERE d.penjualan_id = $id"
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Struk</title>
    <style>
        body {
            font-family: monospace;
        }

        .struk {
            width: 300px;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="struk">
        <div class="center">
            <h3>POS KASIR</h3>
            <p><?= date('d-m-Y H:i', strtotime($penjualan['tanggal'])); ?></p>
            <p>Kasir: <?= $penjualan['username']; ?></p>
            <?php if ($penjualan['nama_pelanggan']) : ?>
                <p>Member: <?= $penjualan['nama_pelanggan']; ?></p>
            <?php endif; ?>
            <hr>
        </div>

        <?php while ($d = $detail->fetch_assoc()) : ?>
            <p>
                <?= $d['nama_produk']; ?><br>
                <?= $d['qty']; ?> x <?= number_format($d['harga']); ?>
                = <?= number_format($d['subtotal']); ?>
            </p>
        <?php endwhile; ?>

        <hr>
        <p>Total : <?= number_format($penjualan['total']); ?></p>
        <p>Bayar : <?= number_format($penjualan['bayar']); ?></p>
        <p>Kembali : <?= number_format($penjualan['kembalian']); ?></p>

        <div class="center">
            <hr>
            <p>Terima kasih</p>
        </div>
    </div>

</body>

</html>