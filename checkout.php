<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // di sini nanti bisa disimpan ke database
    unset($_SESSION['cart']);
    $success = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="content">

    <h1>💳 Checkout</h1>

    <?php if (empty($cart) && !$success) { ?>
        <p>Keranjang kosong 😢</p>
        <a href="produk.php" class="btn">⬅ Kembali ke Produk</a>

    <?php } elseif ($success) { ?>

        <p>Pesanan berhasil 🎉</p>
        <a href="produk.php" class="btn">🛍 Belanja Lagi</a>
        <a href="dashboard.php" class="btn btn-secondary">🏠 Dashboard</a>

    <?php } else { ?>

    <form method="post">
        <label>Nama Pembeli</label>
        <input type="text" name="nama" required>

        <label>Alamat</label>
        <input type="text" name="alamat" required>

        <label>Metode Pembayaran</label>
        <input type="text" value="Transfer Bank" readonly>

        <br><br>
        <button type="submit" class="btn">✅ Proses Pesanan</button>
        <a href="keranjang.php" class="btn btn-secondary">⬅ Kembali</a>
    </form>

    <?php } ?>

</div>
</div>

</body>
</html>
