<?php
session_start();
include "../config/db.php";
$conn = dbConnect();
$data = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Produk</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">
<div class="sidebar">
    <h2>Makeup Store</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="produk.php">Produk</a></li>
        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>
</div>

<div class="content">
<h1>Data Produk</h1>
<a href="tambah_produk.php" class="btn">+ Tambah Produk</a>

<table>
<tr>
    <th>Ikon</th>
    <th>Nama</th>
    <th>Brand</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php while ($p = mysqli_fetch_assoc($data)) {
    $icon = "💄";
    if (stripos($p['name'], 'skin') !== false) $icon = "🧴";
    if (stripos($p['name'], 'eye') !== false) $icon = "👁️";
    if (stripos($p['name'], 'nail') !== false) $icon = "💅";
?>
<tr>
    <td class="icon"><?= $icon ?></td>
    <td><?= $p['name'] ?></td>
    <td><?= $p['brand'] ?></td>
    <td>Rp <?= number_format($p['price']) ?></td>
    <td><?= $p['stock'] ?></td>
    <td>
        <a href="tambah_keranjang.php?id=<?= $p['id'] ?>">🛒</a> |
        <a href="edit_produk.php?id=<?= $p['id'] ?>">✏️</a> |
        <a href="hapus_produk.php?id=<?= $p['id'] ?>">🗑️</a>

    </td>
</tr>
<?php } ?>
</table>

</div>
</div>

</body>
</html>
