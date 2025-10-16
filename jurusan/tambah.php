<?php
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 0;
        }
        header {
            background: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        main {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        button {
            background: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #0056b3;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<header>
    <h1>Tambah Jurusan</h1>
</header>

<main>
    <form action="" method="POST">
        <label>Nama Jurusan</label>
        <input type="text" name="nama" required placeholder="Masukkan nama jurusan">

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php"><-- Kembali</a>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $created_at = date('Y-m-d H:i:s');

        $query = mysqli_query($koneksi, "INSERT INTO jurusan (nama, created_at) VALUES ('$nama', '$created_at')");
        if ($query) {
            echo "<script>alert('Data jurusan berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<p style='color:red;'>Gagal menambahkan data.</p>";
        }
    }
    ?>
</main>

</body>
</html>
