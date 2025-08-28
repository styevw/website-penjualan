<?php
$koneksi = new mysqli("localhost", "root", "", "penjualan");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $koneksi->query("INSERT INTO pelanggan (nama_pelanggan, alamat) VALUES ('$nama', '$alamat')");
    header("Location: pelanggan.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $koneksi->query("UPDATE pelanggan SET nama_pelanggan='$nama', alamat='$alamat' WHERE id_pelanggan=$id");
    header("Location: pelanggan.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM pelanggan WHERE id_pelanggan=$id");
    header("Location: pelanggan.php");
}

$data_edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $data_edit = $koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <style>
        /* Animasi muncul dari bawah */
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

/* Efek hover untuk baris tabel */
tbody tr:hover {
    background-color: #e9f5ff;
    transition: background-color 0.3s ease;
}

/* Transisi halus untuk input */
input[type="text"], textarea {
    transition: all 0.3s ease;
}

input[type="text"]:focus, textarea:focus {
    border-color: #007BFF;
    background-color: #ffffff;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
}

/* Tambahan efek hover tombol */
input[type="submit"]:hover, .button:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

/* Animasi muncul bertahap */
.fade-in {
    opacity: 0;
    animation: fadeIn 0.5s ease-in-out forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 25px;
            background-color: #28a745;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .back-button:hover {
            background-color: #218838;
        }

        form {
            margin-bottom: 30px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f9f9f9;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-buttons {
            margin-top: 20px;
        }

        input[type="submit"], .button {
            background-color: #007BFF;
            color: white;
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .button.cancel {
            background-color: #6c757d;
        }

        input[type="submit"]:hover, .button:hover {
            background-color: #0056b3;
        }

        .button.cancel:hover {
            background-color: #5a6268;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        td a {
            color: #007BFF;
            text-decoration: none;
            margin-right: 10px;
            font-weight: 500;
        }

        td a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            input[type="submit"], .button {
                width: 100%;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Pelanggan</h2>

    <form method="post">
        <input type="hidden" name="id" value="<?= $data_edit['id_pelanggan'] ?? '' ?>">
        
        <label for="nama">Nama Pelanggan:</label>
        <input type="text" name="nama" id="nama" required value="<?= $data_edit['nama_pelanggan'] ?? '' ?>">

        <label for="alamat">Alamat:</label>
        <textarea name="alamat" id="alamat" required><?= $data_edit['alamat'] ?? '' ?></textarea>

        <div class="form-buttons">
            <?php if ($data_edit): ?>
                <input type="submit" name="update" value="Update">
                <a href="pelanggan.php" class="button cancel">Batal</a>
            <?php else: ?>
                <input type="submit" name="tambah" value="Tambah">
            <?php endif; ?>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Pilihan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $koneksi->query("SELECT * FROM pelanggan");
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td>
                    <a href="?edit=<?= $row['id_pelanggan'] ?>">Edit</a>
                    <a href="?hapus=<?= $row['id_pelanggan'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>
<a href="pilihan.php" class="button" style="background-color:rgb(0, 123, 255); margin-left: 30px;">← Kembali ke Menu</a>
</body>
</html>