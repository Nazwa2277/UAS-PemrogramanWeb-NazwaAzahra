<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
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
        <h1>➕ Tambah Produk</h1>

        <form action="proses_tambah_produk.php" method="POST">
            <label>Nama Produk</label>
            <input type="text" name="name" required>

            <label>Brand</label>
            <input type="text" name="brand" required>

            <label>Harga</label>
            <input type="number" name="price" required>

            <label>Stok</label>
            <input type="number" name="stock" required>

            <button type="submit">💾 Simpan Produk</button>
        </form>
    </div>

</div>

</body>
</html>
