<?php
include "../koneksi.php";
include "../template/header.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f8fa;
            margin: 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .btn {
            background: #007BFF;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn:hover {
            background: #0056b3;
        }
        .search-box {
            text-align: right;
        }
        input[type=text] {
            padding: 7px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 7px 10px;
            background: #28a745;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: white;
        }
        .btn-action {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: #fff;
            font-size: 13px;
            margin: 2px;
            display: inline-block;
        }
        .btn-action.edit {
            background-color: #28a745;
        }
        .btn-action.edit:hover {
            background-color: #218838;
        }
        .btn-action.hapus {
            background-color: #dc3545;
        }
        .btn-action.hapus:hover {
            background-color: #c82333;
        }
        .bottom-buttons {
            text-align: right;
            margin-top: 25px;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-success {
            background: #198754;
        }
        .btn-success:hover {
            background: #157347;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Mahasiswa</h2>

    <div class="top-bar">
        <a href="tambah.php" class="btn">+ Tambah Mahasiswa</a>
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Cari nama / NIM / jurusan..." 
                       value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                <button type="submit">Cari</button>
            </form>
        </div>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Umur</th>
            <th>Dibuat</th>
            <th>Diperbarui</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        if ($search != '') {
            $query = mysqli_query($koneksi, "
                SELECT m.*, j.nama AS jurusan_nama 
                FROM mahasiswa m
                LEFT JOIN jurusan j ON m.jurusan_id = j.id
                WHERE m.nama LIKE '%$search%' 
                   OR m.nim LIKE '%$search%' 
                   OR j.nama LIKE '%$search%'
                ORDER BY m.id ASC
            ");
        } else {
            $query = mysqli_query($koneksi, "
                SELECT m.*, j.nama AS jurusan_nama 
                FROM mahasiswa m
                LEFT JOIN jurusan j ON m.jurusan_id = j.id
                ORDER BY m.id ASC
            ");
        }

        while ($data = mysqli_fetch_array($query)) {
            echo "
            <tr>
                <td>$no</td>
                <td>$data[nim]</td>
                <td>$data[nama]</td>
                <td>$data[jurusan_nama]</td>
                <td>$data[umur]</td>
                <td>$data[created_at]</td>
                <td>$data[updated_at]</td>
                <td>
                    <a href='edit.php?id=$data[id]' class='btn-action edit'>Edit</a>
                    <a href='hapus.php?id=$data[id]' class='btn-action hapus' 
                       onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                </td>
            </tr>
            ";
            $no++;
        }
        ?>
    </table>

    <div class="bottom-buttons">
        <a href="../index.php" class="btn btn-secondary">← Kembali</a>
        <a href="../index.php" class="btn btn-success">Selesai ✓</a>
    </div>
</div>

</body>
</html>
