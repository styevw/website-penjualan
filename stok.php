<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "penjualan");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$error = '';

// Ambil daftar produk
$produkList = $koneksi->query("SELECT * FROM produk");

// Tambah Stok
if (isset($_POST['tambah'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    // Cek apakah stok untuk produk sudah ada
    $cek = $koneksi->query("SELECT * FROM stok WHERE id_produk = $id_produk");
    if ($cek->num_rows > 0) {
        $error = "❌ Stok untuk produk ini sudah ada! Silakan edit jika ingin mengubah jumlahnya.";
    } else {
        $koneksi->query("INSERT INTO stok (id_produk, jumlah_stok) VALUES ($id_produk, $jumlah)");
        header("Location: stok.php");
        exit();
    }
}

// Update Stok
if (isset($_POST['update'])) {
    $id_stok = $_POST['id_stok'];
    $jumlah = $_POST['jumlah'];
    $koneksi->query("UPDATE stok SET jumlah_stok=$jumlah WHERE id_stok=$id_stok");
    header("Location: stok.php");
    exit();
}

// Hapus Stok
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM stok WHERE id_stok=$id");
    header("Location: stok.php");
    exit();
}

// Ambil data untuk edit
$data_edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $data_edit = $koneksi->query("SELECT * FROM stok WHERE id_stok=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Stok Produk</title>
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
            padding: 30px;
        }
        .container {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        select, input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"], a.button {
            background-color: #007BFF;
            color: white;
            padding: 8px 18px;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            margin-top: 15px;
            cursor: pointer;
            display: inline-block;
        }
        a.button {
            background-color: #6c757d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manajemen Stok Produk</h2>

    <?php if ($error): ?>
        <div class="error-box"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <?php if ($data_edit): ?>
            <input type="hidden" name="id_stok" value="<?= $data_edit['id_stok'] ?>">
            <label>Jumlah Stok:</label>
            <input type="number" name="jumlah" required value="<?= $data_edit['jumlah_stok'] ?>">
            <input type="submit" name="update" value="Update">
            <a href="stok.php" class="button">Batal</a>
        <?php else: ?>
            <label>Pilih Produk:</label>
            <select name="id_produk" required>
                <option value="">-- Pilih Produk --</option>
                <?php while ($p = $produkList->fetch_assoc()): ?>
                    <option value="<?= $p['id_produk'] ?>"><?= $p['nama_produk'] ?></option>
                <?php endwhile; ?>
            </select>
            <label>Jumlah Stok:</label>
            <input type="number" name="jumlah" required>
            <input type="submit" name="tambah" value="Tambah">
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Jumlah Stok</th>
            <th>Pilihan</th>
        </tr>
        <?php
        $stokData = $koneksi->query("SELECT stok.*, produk.nama_produk FROM stok JOIN produk ON stok.id_produk = produk.id_produk");
        while ($row = $stokData->fetch_assoc()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td><?= $row['jumlah_stok'] ?></td>
            <td>
                <a href="?edit=<?= $row['id_stok'] ?>">Edit</a>
                <a href="?hapus=<?= $row['id_stok'] ?>" onclick="return confirm('Yakin ingin menghapus stok ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<a href="pilihan.php" class="button" style="margin-left: 30px;">← Kembali ke Menu</a>

</body>
</html>
