<?php
include "../config/db.php";
$conn = dbConnect();

$id    = $_POST['id'];
$name  = $_POST['name'];
$brand = $_POST['brand'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$query = "UPDATE products SET
          name='$name',
          brand='$brand',
          price='$price',
          stock='$stock'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    header("Location: produk.php");
} else {
    echo "Gagal update produk!";
}
