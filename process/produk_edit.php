<?php
require '../config/init.php';
include "../layout/header.php";
include "../layout/sidebar.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id'];
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $stmt = $koneksi->prepare(
        "UPDATE tb_produk SET kode_produk=?, nama_produk=?, harga=?, stok=? WHERE id=?"
    );
    $stmt->bind_param("ssiii", $kode, $nama, $harga, $stok, $id);
    $stmt->execute();

    header("Location: ../pages/produk.php");
    exit;
}

$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM tb_produk WHERE id=$id")->fetch_assoc();
?>
<div class="card">
    <div class="card-body">
        <form class="d-flex" style="gap:1rem;" method="POST" >
            <input class="form-control" type="hidden" name="id" value="<?= $data['id']; ?>">
            <input class="form-control" type="text" name="kode" value="<?= $data['kode_produk']; ?>" required>
            <input class="form-control" type="text" name="nama" value="<?= $data['nama_produk']; ?>" required>
            <input class="form-control" type="number" name="harga" value="<?= $data['harga']; ?>" required>
            <input class="form-control" type="number" name="stok" value="<?= $data['stok']; ?>" required>
            <button class="form-control btn btn-primary"type="submit">Update</button>
        </form>
    </div>
</div>
