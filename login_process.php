<?php
session_start();
include "../config/db.php";
$conn = dbConnect();

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
    "SELECT * FROM users 
     WHERE username='$username' AND password='$password'"
);

if (mysqli_fetch_assoc($query)) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: ../admin/dashboard.php");
    exit;
} else {
    echo "Login gagal!";
}
