<?php
require '../config/init.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = $koneksi->prepare(
    "SELECT * FROM tb_users WHERE username = ? OR email = ?"
);
$query->bind_param("ss", $username, $username);
$query->execute();

$result = $query->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../pages/dashboard.php");
        exit;
    }
}

echo "Login gagal!";
