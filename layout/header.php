<?php
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>POS Kasir</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
