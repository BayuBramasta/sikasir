<?php
require '../config/init.php';
include '../layout/header.php';
include '../layout/sidebar.php';

$data = $koneksi->query("SELECT * FROM tb_produk ORDER BY id DESC");
?>

<div class="content">
    <!-- <h2>Master Produk</h2>

    <h3>Tambah Produk</h3>
    <form action="../process/produk_tambah.php" method="POST">
        <input type="text" name="kode" placeholder="Kode Produk" required>
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit">Simpan</button>
    </form> -->

    <h2 class="mb-3">Master Produk</h2>

<div class="card mb-4">
    <div class="card-body">
        <form class="row g-2" action="../process/produk_tambah.php" method="POST">
            <div class="col-md-3">
                <input class="form-control" name="kode" placeholder="Kode Produk" required>
            </div>
            <div class="col-md-3">
                <input class="form-control" name="nama" placeholder="Nama Produk" required>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="harga" placeholder="Harga" required>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="stok" placeholder="Stok" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Tambah</button>
            </div>
        </form>
    </div>
</div>


    <hr>

    <h3>Daftar Produk</h3>
    <table class="table table-bordered table-striped" border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = $data->fetch_assoc()) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['kode_produk']; ?></td>
            <td><?= $row['nama_produk']; ?></td>
            <td><?= number_format($row['harga']); ?></td>
            <td><?= $row['stok']; ?></td>
            <td>
                <a href="../process/produk_edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="../process/produk_hapus.php?id=<?= $row['id']; ?>"
                   onclick="return confirm('Hapus produk ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../layout/footer.php'; ?>
