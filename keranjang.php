<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="content">

    <h1>🛒 Keranjang Belanja</h1>

    <?php if (empty($cart)) { ?>
        <p>Keranjang masih kosong 😢</p>

        <!-- tombol kembali -->
        <a href="produk.php" class="btn">⬅ Kembali ke Produk</a>

    <?php } else { ?>

    <table>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $total = 0;
        foreach ($cart as $c) {
            $sub = $c['price'] * $c['qty'];
            $total += $sub;
        ?>
        <tr>
            <td><?= $c['name'] ?></td>
            <td>Rp <?= number_format($c['price']) ?></td>
            <td><?= $c['qty'] ?></td>
            <td>Rp <?= number_format($sub) ?></td>
        </tr>
        <?php } ?>

        <tr>
            <th colspan="3">Total</th>
            <th>Rp <?= number_format($total) ?></th>
        </tr>
    </table>

    <br>

    <a href="checkout.php" class="btn">💳 Checkout</a>
    <a href="produk.php" class="btn btn-secondary">⬅ Kembali</a>

    <?php } ?>

</div>
</div>

</body>
</html>
