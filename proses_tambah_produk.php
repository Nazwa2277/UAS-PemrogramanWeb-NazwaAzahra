<?php
include "../config/db.php";
$conn = dbConnect();

$name  = $_POST['name'];
$brand = $_POST['brand'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$query = "INSERT INTO products (name, brand, price, stock)
          VALUES ('$name', '$brand', '$price', '$stock')";

if (mysqli_query($conn, $query)) {
    header("Location: produk.php");
} else {
    echo "Gagal menyimpan produk!";
}
