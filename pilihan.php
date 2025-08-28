<!DOCTYPE html>
<html>
<head>
    <title>Menu Penjualan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1 class="fade-in">Data Penjualan Toko Kamsel</h1>
<h2 class="fade-in">Pilih data yang ingin anda lihat atau ubah</h2>
<ul class="fade-in">
    <li><a href="pelanggan.php">Data Pelanggan</a></li>
    <li><a href="produk.php">Data Produk</a></li>
    <li><a href="transaksi.php">Transaksi Produk</a></li>
    <li><a href="stok.php">Stok Produk</a></li>
</ul>
<div class="button-container">
    <a href="view_laporan_transaksi.php" class="button">Pergi ke Menu View</a>
    <?php include('notifikasi_stok.php'); ?>

</div>
