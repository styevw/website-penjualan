<?php
$koneksi = new mysqli("localhost", "root", "", "penjualan");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$result = $koneksi->query("CALL stok_menipis()");

if ($result->num_rows > 0) {
    echo "<div class='alert-box'>";
    echo "<strong>⚠️ Stok Menipis:</strong><br>";
    while ($row = $result->fetch_assoc()) {
        echo "• " . $row['nama_produk'] . " - " . $row['jumlah_stok'] . " unit<br>";
    }
    echo "</div>";
}
$koneksi->close();
?>
