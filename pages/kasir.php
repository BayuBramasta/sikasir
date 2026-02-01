<?php
require '../config/init.php';
include '../layout/header.php';
include '../layout/sidebar.php';

$produk = $koneksi->query("SELECT * FROM tb_produk WHERE stok > 0");
$cart = $_SESSION['cart'] ?? [];
?>

<div class="content">
<h2>Kasir</h2>
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-2" action="../process/cart_tambah.php" method="POST">
            <div class="col-md-6">
                <select class="form-control" name="produk_id" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php while ($p = $produk->fetch_assoc()) : ?>
                        <option value="<?= $p['id']; ?>">
                            <?= $p['nama_produk']; ?> (Stok: <?= $p['stok']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <input class="form-control" type="number" name="qty" min="1" placeholder="Qty" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary form-control" type="submit">Tambah</button>
            </div>
        </form>
    </div>
</div>

<hr>

<table class="table table-bordered table-striped" border="1" cellpadding="8">
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Aksi</th>
</tr>

<?php
$total = 0;
foreach ($cart as $id => $item) :
    $total += $item['subtotal'];
?>
<tr>
    <td><?= $item['nama']; ?></td>
    <td><?= number_format($item['harga']); ?></td>
    <td>
        <form action="../process/cart_update.php" method="POST">
            <input type="hidden" name="id" value="<?= $id; ?>">
            <input type="number" name="qty" value="<?= $item['qty']; ?>" min="1">
            <button class="btn btn-warning">Update</button>
        </form>
    </td>
    <td><?= number_format($item['subtotal']); ?></td>
    <td>
        <a href="../process/cart_hapus.php?id=<?= $id; ?>">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

<tr>
    <th colspan="3">Total</th>
    <th><?= number_format($total); ?></th>
    <th></th>
</tr>
</table>
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-2" action="../process/proses_bayar.php" method="POST">
            <p>Total Belanja: <b><?= number_format($total); ?></b></p>
        
            <div class="col-md-6">
                <input class="form-control" type="number" name="bayar" placeholder="Uang Bayar" required>
            </div>
            <div class="col-md-4">
                <select class="form-control" name="pelanggan_id">
                    <option value="">-- Tanpa Member --</option>
                    <?php
                    $member = $koneksi->query("SELECT * FROM tb_pelanggan");
                    while ($m = $member->fetch_assoc()) :
                    ?>
                        <option value="<?= $m['id']; ?>">
                            <?= $m['nama']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success form-control" type="submit">Bayar</button>
            </div>
        </form>
    </div>
</div>


</div>

<?php include '../layout/footer.php'; ?>
