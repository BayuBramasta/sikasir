<?php
$host     = "localhost";
$user     = "root";
$password = "123456";
$database = "db_sikasir";

$koneksi = new mysqli($host, $user, $password, $database);

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

// set charset biar aman
$koneksi->set_charset("utf8");
