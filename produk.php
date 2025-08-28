<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "penjualan");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$error = '';

// Tambah Produk
if (isset($_POST['tambah'])) {
    $nama = trim(strtolower($_POST['nama']));
    $harga = $_POST['harga'];

    $cek = $koneksi->query("SELECT * FROM produk WHERE LOWER(nama_produk) = '$nama'");
    if ($cek->num_rows > 0) {
        $error = "❌ Produk '$nama' sudah ada dalam daftar!";
    } else {
        $koneksi->query("INSERT INTO produk (nama_produk, harga) VALUES ('$nama', '$harga')");
        header("Location: produk.php");
        exit();
    }
}

// Update Produk
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $koneksi->query("UPDATE produk SET nama_produk='$nama', harga='$harga' WHERE id_produk=$id");
    header("Location: produk.php");
    exit();
}

// Hapus Produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM produk WHERE id_produk=$id");
    header("Location: produk.php");
    exit();
}

// Ambil data untuk edit
$data_edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $data_edit = $koneksi->query("SELECT * FROM produk WHERE id_produk=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in { animation: fadeUp 0.6s ease-out; }

        input[type="text"], input[type="number"] {
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #007BFF;
            background-color: #ffffff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
        }

        input[type="submit"]:hover, a.button:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background-color: #f2faff;
            transition: background-color 0.3s ease; 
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

        input[type="text"], input[type="number"] {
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

        a.button { background-color: #6c757d; }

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

        td a {
            color: #007BFF;
            text-decoration: none;
            margin-right: 10px;
        }

        td a:hover {
            text-decoration: underline;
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

<div class="container fade-in">
    <h2>Data Produk</h2>

    <?php if ($error): ?>
        <div class="error-box"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?= $data_edit['id_produk'] ?? '' ?>">

        <label>Nama Produk:</label>
        <input type="text" name="nama" required value="<?= $data_edit['nama_produk'] ?? '' ?>">

        <label>Harga:</label>
        <input type="number" name="harga" required value="<?= $data_edit['harga'] ?? '' ?>"><br><br>

        <?php if ($data_edit): ?>
            <input type="submit" name="update" value="Update">
            <a href="produk.php" class="button">Batal</a>
        <?php else: ?>
            <input type="submit" name="tambah" value="Tambah">
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Pilihan</th>
        </tr>
        <?php
        $result = $koneksi->query("SELECT * FROM produk");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td>
                <a href="?edit=<?= $row['id_produk'] ?>">Edit</a>
                <a href="?hapus=<?= $row['id_produk'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<a href="pilihan.php" class="button" style="background-color:rgb(0, 123, 255); margin-left: 30px;">← Kembali ke Menu</a>

<script>
    window.onload = function () {
        const container = document.querySelector(".container");
        container.classList.add("fade-in");
    };
</script>

</body>
</html>
