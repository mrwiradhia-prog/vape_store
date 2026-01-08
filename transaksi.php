<?php
include 'config/koneksi.php';

$pesan = "";

// Proses saat tombol "Bayar" diklik
if (isset($_POST['bayar'])) {
    $product_id = $_POST['product_id'];
    $jumlah     = $_POST['jumlah'];

    // 1. Ambil data produk untuk cek stok & harga saat ini
    $query_cek = mysqli_query($conn, "SELECT * FROM products WHERE id = '$product_id'");
    $data_produk = mysqli_fetch_assoc($query_cek);

    $stok_sekarang = $data_produk['stok'];
    $harga_satuan  = $data_produk['harga'];
    $nama_produk   = $data_produk['nama_produk'];

    // 2. Validasi Stok
    if ($jumlah > $stok_sekarang) {
        $pesan = "<div style='color: red;'>Stok tidak cukup! Stok tersedia hanya: $stok_sekarang</div>";
    } elseif ($jumlah <= 0) {
        $pesan = "<div style='color: red;'>Jumlah pembelian minimal 1!</div>";
    } else {
        // 3. Hitung Total Harga
        $total_harga = $jumlah * $harga_satuan;
        $stok_baru   = $stok_sekarang - $jumlah;

        // 4. Simpan ke Tabel Transaksi
        $insert_transaksi = "INSERT INTO transactions (product_id, jumlah, total_harga) 
                             VALUES ('$product_id', '$jumlah', '$total_harga')";
        
        // 5. Update Stok di Tabel Produk
        $update_stok = "UPDATE products SET stok = '$stok_baru' WHERE id = '$product_id'";

        // 6. Catat ke Log Stok (Audit Trail)
        $log_stok = "INSERT INTO stock_logs (product_id, jenis_perubahan, jumlah, stok_sebelumnya, stok_sesudah, keterangan) 
                     VALUES ('$product_id', 'keluar', '$jumlah', '$stok_sekarang', '$stok_baru', 'Penjualan')";

        // Eksekusi Query
        if (mysqli_query($conn, $insert_transaksi) && mysqli_query($conn, $update_stok) && mysqli_query($conn, $log_stok)) {
            echo "<script>alert('Transaksi Berhasil! Total: Rp " . number_format($total_harga,0,',','.') . "'); window.location='index.php';</script>";
        } else {
            $pesan = "Gagal memproses transaksi: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Penjualan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 400px; margin: auto; border: 1px solid #ddd; padding: 20px; border-radius: 5px; }
        select, input { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .back-link { display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

    <h2 style="text-align: center;">Kasir / Transaksi Baru</h2>
    
    <?= $pesan ?>

    <form method="POST">
        <label>Pilih Produk:</label>
        <select name="product_id" required>
            <option value="">-- Pilih Barang --</option>
            <?php
            // Hanya tampilkan produk yang stoknya > 0
            $query_prod = mysqli_query($conn, "SELECT * FROM products WHERE stok > 0 ORDER BY nama_produk ASC");
            while ($p = mysqli_fetch_assoc($query_prod)) {
                echo "<option value='" . $p['id'] . "'>" . $p['nama_produk'] . " (Stok: " . $p['stok'] . ") - Rp " . number_format($p['harga']) . "</option>";
            }
            ?>
        </select>

        <label>Jumlah Beli:</label>
        <input type="number" name="jumlah" min="1" placeholder="Masukkan jumlah..." required>

        <button type="submit" name="bayar">BAYAR SEKARANG</button>
        
        <a href="index.php" class="back-link">Kembali ke Dashboard</a>
    </form>

</body>
</html>