<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>Makeup Store</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <h1>Dashboard</h1>
        <p>Selamat datang, <b>Admin</b> 💄</p>

        <div class="card-container">
            <div class="card">
                <h3>Produk</h3>
                <p>Kelola data produk makeup</p>
                <a href="produk.php">Lihat Produk</a>
            </div>

            <div class="card">
                <h3>Tambah Produk</h3>
                <p>Tambah produk makeup baru</p>
                <a href="tambah_produk.php">Tambah</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
