<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Stok Vape</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Daftar Produk Vape</h2>
    
    <a href="tambah_produk.php" class="btn btn-add">+ Tambah Produk</a>
    
    <a href="transaksi.php" class="btn btn-add" style="background-color: #007bff; margin-left: 5px;">$ Transaksi Baru</a>

    <a href="riwayat_stok.php" class="btn btn-add" style="background-color: #6c757d; margin-left: 5px;">📜 Riwayat Stok</a>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Brand</th>
                <th>Nikotin / Flavor</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
            while ($row = mysqli_fetch_assoc($query)) {
                // Menggabungkan info nikotin & flavor biar hemat kolom
                $info = ($row['kategori'] == 'liquid') ? $row['nicotine'] . " - " . $row['flavor'] : "-";
                
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                echo "<td>" . htmlspecialchars($row['kategori']) . "</td>";
                echo "<td>" . htmlspecialchars($row['brand']) . "</td>";
                echo "<td>" . htmlspecialchars($info) . "</td>";
                echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                echo "<td>" . $row['stok'] . "</td>";
                echo "<td>
                        <a href='edit_produk.php?id=" . $row['id'] . "' class='btn btn-edit'>Edit</a>
                        <a href='hapus_produk.php?id=" . $row['id'] . "' class='btn btn-del' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>