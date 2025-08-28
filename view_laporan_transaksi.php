<?php
$conn = new mysqli("localhost", "root", "", "penjualan");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM view_laporan_transaksi";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        /* Fade-in animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeInUp 0.8s ease-out both;
        }

        .fade-in-delay {
            animation: fadeInUp 1s ease-out both;
            animation-delay: 0.3s;
        }

        .fade-in-slow {
            animation: fadeInUp 1.2s ease-out both;
            animation-delay: 0.6s;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 90%;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #0d6efd;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f0f8ff;
        }

        tr:hover {
            background-color: #dceeff;
        }

        .currency {
            text-align: right;
        }

        .button-container {
            text-align: center;
            margin-top: 30px;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .button:hover {
            background-color: #0a58ca;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<h2 class="fade-in">Laporan Transaksi</h2>

<table class="fade-in-delay">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Nama Pelanggan</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Total Harga</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php 
        $no = 1; // Inisialisasi nomor urut
        while($row = $result->fetch_assoc()): 
        ?>
            <tr>
                <td><?= $no++ ?></td> <!-- Tampilkan dan increment nomor urut -->
                <td><?= $row['tanggal_transaksi'] ?></td>
                <td><?= $row['nama_pelanggan'] ?></td>
                <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['jumlah_produk'] ?></td>
                <td class="currency">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td class="currency">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">Tidak ada data transaksi.</td></tr>
    <?php endif; ?>
</table>

<div class="button-container fade-in-slow">
    <a href="pilihan.php" class="button">Pergi ke Menu Pilihan</a>
</div>

</body>
</html>

<?php $conn->close(); ?>