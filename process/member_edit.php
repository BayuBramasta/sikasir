<?php
require '../config/init.php';
include "../layout/header.php";
include "../layout/sidebar.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];

    $stmt = $koneksi->prepare(
        "UPDATE tb_pelanggan SET nama=?, no_hp=? WHERE id=?"
    );
    $stmt->bind_param("ssi", $nama, $no_hp, $id);
    $stmt->execute();

    header("Location: ../pages/member.php");
    exit;
}

$id = $_GET['id'];
$data = $koneksi->query(
    "SELECT * FROM tb_pelanggan WHERE id=$id"
)->fetch_assoc();
?>
<div class="card">
    <div class="card-body">
        <form class="d-flex" style="gap:1rem;" method="POST">
            <input class="form-control" type="hidden" name="id" value="<?= $data['id']; ?>">
            <input class="form-control" type="text" name="nama" value="<?= $data['nama']; ?>" required>
            <input class="form-control" type="text" name="no_hp" value="<?= $data['no_hp']; ?>" required>
            <button class="form-control btn btn-primary" type="submit">Update</button>
        </form>
    </div>
</div>
