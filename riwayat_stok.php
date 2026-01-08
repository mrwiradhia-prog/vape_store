<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Perubahan Stok</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #343a40; color: white; }
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 0.8em; }
        .masuk { background-color: #28a745; } /* Hijau */
        .keluar { background-color: #dc3545; } /* Merah */
        .btn-back { padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>📜 Riwayat Keluar-Masuk Stok</h2>
        <a href="index.php" class="btn-back">Kembali ke Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu Kejadian</th>
                <th>Nama Produk</th>
                <th>Status</th>
                <th>Jumlah</th>
                <th>Perubahan Stok</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Kita JOIN tabel stock_logs dengan products untuk mengambil nama produk
            $query = "SELECT stock_logs.*, products.nama_produk 
                      FROM stock_logs 
                      JOIN products ON stock_logs.product_id = products.id 
                      ORDER BY stock_logs.created_at DESC";
            
            $result = mysqli_query($conn, $query);
            $no = 1;

            if(mysqli_num_rows($result) > 0){
                while ($row = mysqli_fetch_assoc($result)) {
                    // Logika warna badge
                    $class_badge = ($row['jenis_perubahan'] == 'masuk') ? 'masuk' : 'keluar';
                    $label       = strtoupper($row['jenis_perubahan']);
                    
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['created_at'])) . " WIB</td>";
                    echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                    echo "<td><span class='badge $class_badge'>$label</span></td>";
                    echo "<td>" . $row['jumlah'] . "</td>";
                    echo "<td>" . $row['stok_sebelumnya'] . " &rarr; <b>" . $row['stok_sesudah'] . "</b></td>";
                    echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data riwayat stok.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>