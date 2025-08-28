<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "penjualan");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Fungsi untuk memeriksa stok
function cekStok($koneksi, $id_produk, $jumlah) {
    $query = $koneksi->prepare("SELECT jumlah_stok FROM stok WHERE id_produk = ?");
    $query->bind_param("i", $id_produk);
    $query->execute();
    $result = $query->get_result();
    $stok = $result->fetch_assoc();
    return $stok['jumlah_stok'] >= $jumlah;
}

// Tambah Data Transaksi
if (isset($_POST['tambah'])) {
    $tanggal = $_POST['tanggal_transaksi'];
    $jumlah = intval($_POST['jumlah_produk']);
    $id_pelanggan = intval($_POST['id_pelanggan']);
    $id_produk = intval($_POST['id_produk']);

    // Validasi stok
    if (!cekStok($koneksi, $id_produk, $jumlah)) {
        $stok = $koneksi->query("SELECT jumlah_stok FROM stok WHERE id_produk=$id_produk")->fetch_assoc();
        die("<script>alert('Stok tidak mencukupi! Stok tersedia: ".$stok['jumlah_stok']."');history.back();</script>");
    }

    // Mulai transaksi
    $koneksi->begin_transaction();
    
    try {
        // Insert transaksi
        $stmt = $koneksi->prepare("INSERT INTO transaksi (tanggal_transaksi, jumlah_produk, id_pelanggan, id_produk) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siii", $tanggal, $jumlah, $id_pelanggan, $id_produk);
        $stmt->execute();
        
       
        
        $koneksi->commit();
        header("Location: transaksi.php");
        exit;
    } catch (Exception $e) {
        $koneksi->rollback();
        die("Terjadi error: " . $e->getMessage());
    }
}

// Update Data Transaksi
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $tanggal = $_POST['tanggal_transaksi'];
    $jumlah_baru = intval($_POST['jumlah_produk']);
    $id_pelanggan = intval($_POST['id_pelanggan']);
    $id_produk = intval($_POST['id_produk']);

    // Dapatkan data lama
    $data_lama = $koneksi->query("SELECT jumlah_produk, id_produk FROM transaksi WHERE id_transaksi=$id")->fetch_assoc();
    $jumlah_lama = $data_lama['jumlah_produk'];
    $selisih = $jumlah_baru - $jumlah_lama;

    // Validasi stok
    if ($selisih > 0 && !cekStok($koneksi, $id_produk, $selisih)) {
        $stok = $koneksi->query("SELECT jumlah_stok FROM stok WHERE id_produk=$id_produk")->fetch_assoc();
        die("<script>alert('Stok tidak mencukupi untuk perubahan ini! Stok tersedia: ".$stok['jumlah_stok']."');history.back();</script>");
    }

    // Mulai transaksi
    $koneksi->begin_transaction();
    
    try {
        // Update transaksi
        $stmt = $koneksi->prepare("UPDATE transaksi SET tanggal_transaksi=?, jumlah_produk=?, id_pelanggan=?, id_produk=? WHERE id_transaksi=?");
        $stmt->bind_param("siiii", $tanggal, $jumlah_baru, $id_pelanggan, $id_produk, $id);
        $stmt->execute();
        
       
        
        $koneksi->commit();
        header("Location: transaksi.php");
        exit;
    } catch (Exception $e) {
        $koneksi->rollback();
        die("Terjadi error: " . $e->getMessage());
    }
}

// Hapus Data Transaksi
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    
 
    $data_transaksi = $koneksi->query("SELECT jumlah_produk, id_produk FROM transaksi WHERE id_transaksi=$id")->fetch_assoc();
    $jumlah = $data_transaksi['jumlah_produk'];
    $id_produk = $data_transaksi['id_produk'];
    

    $koneksi->begin_transaction();
    
    try {
        // Hapus transaksi
        $stmt = $koneksi->prepare("DELETE FROM transaksi WHERE id_transaksi=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        // Kembalikan stok
        $stmt = $koneksi->prepare("UPDATE stok SET jumlah_stok = jumlah_stok + ? WHERE id_produk = ?");
        $stmt->bind_param("ii", $jumlah, $id_produk);
        $stmt->execute();
        
        $koneksi->commit();
        header("Location: transaksi.php");
        exit;
    } catch (Exception $e) {
        $koneksi->rollback();
        die("Terjadi error: " . $e->getMessage());
    }
}


$data_edit = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $koneksi->prepare("SELECT * FROM transaksi WHERE id_transaksi=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data_edit = $result->fetch_assoc();
}

$pelanggan_list = $koneksi->query("SELECT id_pelanggan, nama_pelanggan FROM pelanggan");
$produk_list = $koneksi->query("SELECT p.id_produk, p.nama_produk, p.harga, s.jumlah_stok FROM produk p JOIN stok s ON p.id_produk = s.id_produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi</title>
     <style>
 
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.container {
    animation: fadeUp 0.6s ease-out;
}


tbody tr:hover {
    background-color: #e9f5ff;
    transition: background-color 0.3s ease;
}


input[type="text"], textarea {
    transition: all 0.3s ease;
}

input[type="text"]:focus, textarea:focus {
    border-color: #007BFF;
    background-color: #ffffff;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
}


input[type="submit"]:hover, .button:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}


.fade-in {
    opacity: 0;
    animation: fadeIn 0.5s ease-in-out forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 1000px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #0d6efd;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel {
            background-color: #f44336;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #0d6efd;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .actions a {
            margin-right: 10px;
            color: #2196F3;
            text-decoration: none;
        }
        .actions a:hover {
            text-decoration: underline;
        }
        .stok-warning {
            color: #f44336;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #e6f7ff;
        }
        
        
    </style>
</head>
<body>
<div class="container">
    <h2>Manajemen Transaksi Penjualan</h2>

    <!-- Form Transaksi -->
    <form method="post" action="">
        <input type="hidden" name="id" value="<?= isset($data_edit['id_transaksi']) ? htmlspecialchars($data_edit['id_transaksi']) : '' ?>">
        
        <div class="form-group">
            <label for="tanggal_transaksi">Tanggal Transaksi:</label>
            <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" required 
                   value="<?= isset($data_edit['tanggal_transaksi']) ? htmlspecialchars($data_edit['tanggal_transaksi']) : date('Y-m-d') ?>">
        </div>
        
        <div class="form-group">
            <label for="jumlah_produk">Jumlah Produk:</label>
            <input type="number" id="jumlah_produk" name="jumlah_produk" min="1" required 
                   value="<?= isset($data_edit['jumlah_produk']) ? htmlspecialchars($data_edit['jumlah_produk']) : '' ?>">
        </div>
        
        <div class="form-group">
            <label for="id_pelanggan">Pelanggan:</label>
            <select id="id_pelanggan" name="id_pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php while ($pelanggan = $pelanggan_list->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($pelanggan['id_pelanggan']) ?>" 
                        <?= (isset($data_edit) && $data_edit['id_pelanggan'] == $pelanggan['id_pelanggan']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($pelanggan['nama_pelanggan']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="id_produk">Produk:</label>
            <select id="id_produk" name="id_produk" required>
                <option value="">-- Pilih Produk --</option>
                <?php 
                $produk_list->data_seek(0);
                while ($produk = $produk_list->fetch_assoc()): 
                ?>
                    <option value="<?= htmlspecialchars($produk['id_produk']) ?>" 
                        data-harga="<?= htmlspecialchars($produk['harga']) ?>"
                        data-stok="<?= htmlspecialchars($produk['jumlah_stok']) ?>"
                        <?= (isset($data_edit) && $data_edit['id_produk'] == $produk['id_produk']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($produk['nama_produk']) ?> 
                        (Rp<?= number_format($produk['harga'], 0, ',', '.') ?>, 
                        Stok: <?= htmlspecialchars($produk['jumlah_stok']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
            <div id="stok-info" class="stok-warning"></div>
        </div>
        
        <div class="form-group">
            <?php if (isset($data_edit)): ?>
                <button type="submit" name="update" class="btn">Update Transaksi</button>
                <a href="transaksi.php" class="btn btn-cancel">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn">Tambah Transaksi</button>
            <?php endif; ?>
        </div>
    </form>

    <!-- Daftar Transaksi -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT t.id_transaksi, t.tanggal_transaksi, t.jumlah_produk, 
                             pl.nama_pelanggan, pr.nama_produk, pr.harga
                      FROM transaksi t
                      JOIN pelanggan pl ON t.id_pelanggan = pl.id_pelanggan
                      JOIN produk pr ON t.id_produk = pr.id_produk
                      ORDER BY t.tanggal_transaksi DESC";
            $result = $koneksi->query($query);
            
            $no = 1;
            $grand_total = 0;
            while ($row = $result->fetch_assoc()):
                $total = $row['jumlah_produk'] * $row['harga'];
                $grand_total += $total;
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['tanggal_transaksi']) ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                    <td><?= htmlspecialchars($row['jumlah_produk']) ?></td>
                    <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>Rp<?= number_format($total, 0, ',', '.') ?></td>
                    <td class="actions">
                        <a href="?edit=<?= $row['id_transaksi'] ?>">Edit</a>
                        <a href="?hapus=<?= $row['id_transaksi'] ?>" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <tr class="total-row">
                <td colspan="6">Grand Total</td>
                <td>Rp<?= number_format($grand_total, 0, ',', '.') ?></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    // Validasi stok saat memilih produk
    document.getElementById('id_produk').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const stokTersedia = parseInt(selectedOption.getAttribute('data-stok'));
        const harga = parseInt(selectedOption.getAttribute('data-harga'));
        const inputJumlah = document.getElementById('jumlah_produk');
        const stokInfo = document.getElementById('stok-info');
        
        if (selectedOption.value !== "") {
            inputJumlah.max = stokTersedia;
            stokInfo.textContent = `Stok tersedia: ${stokTersedia}`;
            
            if (parseInt(inputJumlah.value) > stokTersedia) {
                inputJumlah.value = stokTersedia;
                stokInfo.textContent += ` (Jumlah disesuaikan dengan stok tersedia)`;
            }
        } else {
            stokInfo.textContent = "";
        }
    });

    // Validasi stok saat mengubah jumlah
    document.getElementById('jumlah_produk').addEventListener('change', function() {
        const selectProduk = document.getElementById('id_produk');
        const selectedOption = selectProduk.options[selectProduk.selectedIndex];
        
        if (selectedOption.value !== "") {
            const stokTersedia = parseInt(selectedOption.getAttribute('data-stok'));
            const stokInfo = document.getElementById('stok-info');
            
            if (this.value > stokTersedia) {
                stokInfo.textContent = `Stok tidak mencukupi! Stok tersedia: ${stokTersedia}`;
                this.value = stokTersedia;
            } else {
                stokInfo.textContent = `Stok tersedia: ${stokTersedia}`;
            }
        }
    });
</script>
</body>
<a href="pilihan.php" style="
    display: inline-block;
    background-color: rgb(0, 123, 255);
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-left: 30px;
">← Kembali ke Menu</a>

</html>