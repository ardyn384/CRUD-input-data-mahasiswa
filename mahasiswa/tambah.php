<?php
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f6fb;
        }
        header {
            background: #007bff;
            color: white;
            text-align: center;
            padding: 20px;
        }
        main {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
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
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>
    <h1>Tambah Mahasiswa</h1>
</header>

<main>
    <form method="POST" action="">
        <label>NIM</label>
        <input type="text" name="nim" required placeholder="Masukkan NIM">

        <label>Nama</label>
        <input type="text" name="nama" required placeholder="Masukkan nama mahasiswa">

        <label>Jurusan</label>
        <select name="jurusan_id" required>
            <option value="">-- Pilih Jurusan --</option>
            <?php
            $jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama ASC");
            while ($j = mysqli_fetch_array($jurusan)) {
                echo "<option value='$j[id]'>$j[nama]</option>";
            }
            ?>
        </select>

        <label>Umur</label>
        <input type="number" name="umur" required placeholder="Masukkan umur">

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php"><-- Kembali</a>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan_id = $_POST['jurusan_id'];
        $umur = $_POST['umur'];
        $created_at = date('Y-m-d H:i:s');

        $query = mysqli_query($koneksi, "INSERT INTO mahasiswa (nim, nama, jurusan_id, umur, created_at) 
             VALUES ('$nim', '$nama', '$jurusan_id', '$umur', '$created_at')");
        if ($query) {
            echo "<script>alert('Data mahasiswa berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<p style='color:red;'>Gagal menambahkan data.</p>";
        }
    }
    ?>
</main>

</body>
</html>
