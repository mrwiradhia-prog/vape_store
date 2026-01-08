<?php
// config/koneksi.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_vape_store"; // Sesuaikan dengan nama database di Step 2

// Melakukan koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>