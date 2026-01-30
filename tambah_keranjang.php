<?php
session_start();
include "../config/db.php";
$conn = dbConnect();

$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$p = mysqli_fetch_assoc($q);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'name'  => $p['name'],
        'price' => $p['price'],
        'qty'   => 1
    ];
}

header("Location: keranjang.php");
exit;
