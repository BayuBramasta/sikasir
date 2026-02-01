<?php
require '../config/init.php';
include '../layout/header.php';
include '../layout/sidebar.php';

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

// ambil penjualan per tanggal
$data = $koneksi->query(
    "SELECT p.*, u.username
     FROM tb_penjualan p
     JOIN tb_users u ON p.user_id = u.id
     WHERE DATE(p.tanggal) = '$tanggal'
     ORDER BY p.id DESC"
);

// hitung total
$summary = $koneksi->query(
    "SELECT COUNT(*) as total_transaksi, SUM(total) as omzet
     FROM tb_penjualan
     WHERE DATE(tanggal) = '$tanggal'"
)->fetch_assoc();
?>

<div class="content">
<h2>Laporan Penjualan</h2>

<div class="card mb-4">
    <div class="card-body">
        <form class="row g-2" method="GET">
            <div class="col-md-10">
                <input class="form-control" type="date" name="tanggal" value="<?= $tanggal; ?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary form-control" type="submit">Filter</button>
            </div>
        </form>
    </div>
</div>

<hr>

<p>
    <b>Tanggal:</b> <?= $tanggal; ?><br>
    <b>Total Transaksi:</b> <?= $summary['total_transaksi'] ?? 0; ?><br>
    <b>Total Omzet:</b> Rp <?= number_format($summary['omzet'] ?? 0); ?>
</p>

<table class="table table-bordered table-striped" border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Waktu</th>
    <th>Kasir</th>
    <th>Total</th>
    <th>Aksi</th>
</tr>

<?php $no = 1; while ($row = $data->fetch_assoc()) : ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= date('H:i', strtotime($row['tanggal'])); ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= number_format($row['total']); ?></td>
    <td>
        <a href="struk.php?id=<?= $row['id']; ?>" target="_blank">
            Lihat Struk
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php include '../layout/footer.php'; ?>
