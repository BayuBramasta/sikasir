<?php
require '../config/init.php';
include '../layout/header.php';
include '../layout/sidebar.php';
$gTotal = mysqli_query($koneksi, "SELECT SUM(qty) AS total FROM tb_detail_penjualan");
$total = mysqli_fetch_assoc($gTotal);
?>

<div class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang, <?= $_SESSION['username']; ?></p>
    <div class="card bg-success text-white col-4 border-0">
        <div class="card-body">
            <div class="row">
                <h3 class="fw-bold">Barang Terjual</h3>
                <h3><?= $total['total'] ?></h3>
            </div>
        </div>
        <div class="card-footer text-center">
            <a class="btn btn-default text-white" href="laporan.php">Detail</a>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>