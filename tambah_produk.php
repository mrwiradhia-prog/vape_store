<?php
include 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $brand    = $_POST['brand'];
    $nicotine = $_POST['nicotine'];
    $flavor   = $_POST['flavor'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];

    // Validasi sederhana (Wajib isi)
    if (!empty($nama) && !empty($harga)) {
        $query = "INSERT INTO products (nama_produk, kategori, brand, nicotine, flavor, harga, stok) 
                  VALUES ('$nama', '$kategori', '$brand', '$nicotine', '$flavor', '$harga', '$stok')";
        
        if (mysqli_query($conn, $query)) {
            // Kita juga catat ke Log Stok sebagai barang masuk (inisial)
            $id_produk = mysqli_insert_id($conn);
            mysqli_query($conn, "INSERT INTO stock_logs (product_id, jenis_perubahan, jumlah, stok_sebelumnya, stok_sesudah, keterangan) 
                                 VALUES ('$id_produk', 'masuk', '$stok', 0, '$stok', 'Stok Awal')");
            
            echo "<script>alert('Produk berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Nama dan Harga wajib diisi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Tambah Produk</title>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="css/style.css">
</head></head>
<body>
    <h3>Tambah Produk Baru</h3>
    <form method="POST">
        <p>Nama Produk: <br><input type="text" name="nama_produk" required></p>
        
        <p>Kategori: <br>
            <select name="kategori" required>
                <option value="liquid">Liquid</option>
                <option value="device">Device</option>
                <option value="atomizer">Atomizer</option>
                <option value="aksesoris">Aksesoris</option>
            </select>
        </p>

        <p>Brand: <br><input type="text" name="brand"></p>
        <p>Nikotin (Khusus Liquid): <br><input type="text" name="nicotine" placeholder="Contoh: 3mg"></p>
        <p>Flavor (Khusus Liquid): <br><input type="text" name="flavor" placeholder="Contoh: Strawberry"></p>
        <p>Harga: <br><input type="number" name="harga" required></p>
        <p>Stok Awal: <br><input type="number" name="stok" required></p>

        <button type="submit" name="simpan">Simpan Produk</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>