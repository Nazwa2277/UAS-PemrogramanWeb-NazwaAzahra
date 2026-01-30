<?php
include "../config/db.php";
$conn = dbConnect();

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$p = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>💄 Admin</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="lihat_produk.php">🛍️ Produk</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h1>✏️ Edit Produk</h1>

        <form action="proses_edit_produk.php" method="POST">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">

            <label>Nama Produk</label>
            <input type="text" name="name" value="<?= $p['name'] ?>" required>

            <label>Brand</label>
            <input type="text" name="brand" value="<?= $p['brand'] ?>" required>

            <label>Harga</label>
            <input type="number" name="price" value="<?= $p['price'] ?>" required>

            <label>Stok</label>
            <input type="number" name="stock" value="<?= $p['stock'] ?>" required>

            <button type="submit">💾 Update Produk</button>
        </form>
    </div>

</div>

</body>
</html>
