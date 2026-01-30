<?php
function dbConnect() {
    $conn = mysqli_connect("localhost", "root", "", "makeup_store");
    if (!$conn) {
        die("Koneksi database gagal!");
    }
    return $conn;
}