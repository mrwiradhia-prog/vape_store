<?php
include 'config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data
    $query = "DELETE FROM products WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Gagal menghapus data. Pastikan tidak ada riwayat transaksi terkait produk ini.";
    }
}
?>