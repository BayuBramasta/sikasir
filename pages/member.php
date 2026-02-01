<?php
require '../config/init.php';
include '../layout/header.php';
include '../layout/sidebar.php';

$data = $koneksi->query("SELECT * FROM tb_pelanggan ORDER BY id DESC");
?>

<div class="content">
<h2>Data Member</h2>

<div class="card mb-4">
    <div class="card-body">
        <form class="row g-2" action="../process/member_tambah.php" method="POST">
            <div class="col-md-6">
                <input class="form-control" type="text" name="nama" placeholder="Nama Member" required>
            </div>
            <div class="col-md-4">
                <input class="form-control" type="text" name="no_hp" placeholder="No HP" required>
            </div>
            <div class="col-md-2">
                <button class=" btn btn-primary form-control" type="submit">Tambah</button>
            </div>
        </form>
    </div>
</div>

<hr>

<table class="table table-bordered table-striped" border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>No HP</th>
    <th>Aksi</th>
</tr>

<?php $no = 1; while ($m = $data->fetch_assoc()) : ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $m['nama']; ?></td>
    <td><?= $m['no_hp']; ?></td>
    <td>
        <a href="../process/member_edit.php?id=<?= $m['id']; ?>">Edit</a> |
        <a href="../process/member_hapus.php?id=<?= $m['id']; ?>"
           onclick="return confirm('Hapus member ini?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php include '../layout/footer.php'; ?>
