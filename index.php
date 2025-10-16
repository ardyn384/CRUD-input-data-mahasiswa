<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Data Mahasiswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        .menu {
            text-align: center;
            margin-bottom: 25px;
        }
        .menu a {
            display: inline-block;
            background: #007BFF;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            margin: 5px;
            transition: 0.3s;
        }
        .menu a:hover {
            background: #0056b3;
        }

        /* bagian judul dan pencarian sejajar */
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .header-bar h3 {
            color: #333;
            margin: 0;
        }

        .search-box form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        input[type=text] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 8px 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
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
        .no-data {
            text-align: center;
            color: #999;
            padding: 20px 0;
        }
        footer {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🎓 Dashboard Data Mahasiswa</h1>

    <div class="menu">
        <a href="mahasiswa/index.php">📋 Kelola Mahasiswa</a>
        <a href="jurusan/index.php">🏫 Kelola Jurusan</a>
    </div>

    <div class="header-bar">
        <h3>Daftar Mahasiswa Terdaftar</h3>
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
            <th>Tanggal Dibuat</th>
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
                ORDER BY m.id DESC
            ");
        } else {
            $query = mysqli_query($koneksi, "
                SELECT m.*, j.nama AS jurusan_nama 
                FROM mahasiswa m
                LEFT JOIN jurusan j ON m.jurusan_id = j.id
                
            ");
        }

        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
                echo "
                <tr>
                    <td>$no</td>
                    <td>$data[nim]</td>
                    <td>$data[nama]</td>
                    <td>$data[jurusan_nama]</td>
                    <td>$data[umur]</td>
                    <td>$data[created_at]</td>
                </tr>
                ";
                $no++;
            }
        } else {
            echo "<tr><td colspan='6' class='no-data'>Tidak ada data ditemukan.</td></tr>";
        }
        ?>
    </table>

    <footer>© <?= date('Y') ?> - Sistem Data Mahasiswa by Ardiansyah</footer>
</div>

</body>
</html>
