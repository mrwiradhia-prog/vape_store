<?php
include 'config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'"));

if (isset($_POST['update'])) {
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $brand    = $_POST['brand'];
    $nicotine = $_POST['nicotine'];
    $flavor   = $_POST['flavor'];
    $harga    = $_POST['harga'];
    // Stok tidak diedit di sini, stok diedit lewat transaksi atau fitur restock terpisah agar log tercatat rapi.
    
    $query = "UPDATE products SET 
              nama_produk='$nama', kategori='$kategori', brand='$brand', 
              nicotine='$nicotine', flavor='$flavor', harga='$harga' 
              WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Produk</title></head>
<body>
    <h3>Edit Produk</h3>
    <form method="POST">
        <p>Nama Produk: <br><input type="text" name="nama_produk" value="<?= $data['nama_produk'] ?>" required></p>
        
        <p>Kategori: <br>
            <select name="kategori">
                <option value="liquid" <?= ($data['kategori'] == 'liquid') ? 'selected' : '' ?>>Liquid</option>
                <option value="device" <?= ($data['kategori'] == 'device') ? 'selected' : '' ?>>Device</option>
                <option value="atomizer" <?= ($data['kategori'] == 'atomizer') ? 'selected' : '' ?>>Atomizer</option>
                <option value="aksesoris" <?= ($data['kategori'] == 'aksesoris') ? 'selected' : '' ?>>Aksesoris</option>
            </select>
        </p>

        <p>Brand: <br><input type="text" name="brand" value="<?= $data['brand'] ?>"></p>
        <p>Nikotin: <br><input type="text" name="nicotine" value="<?= $data['nicotine'] ?>"></p>
        <p>Flavor: <br><input type="text" name="flavor" value="<?= $data['flavor'] ?>"></p>
        <p>Harga: <br><input type="number" name="harga" value="<?= $data['harga'] ?>" required></p>
        
        <p>Stok saat ini: <b><?= $data['stok'] ?></b> <br><small>(Stok tidak bisa diedit manual di sini, gunakan fitur transaksi/restock)</small></p>

        <button type="submit" name="update">Update Data</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>