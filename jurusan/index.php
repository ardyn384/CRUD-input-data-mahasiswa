<?php
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jurusan</title>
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
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            margin: 0;
            font-size: 26px;
        }
        main {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        a.btn {
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        a.btn:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .aksi a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }
        .edit {
            background: #28a745;
        }
        .hapus {
            background: #dc3545;
        }
        footer {
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<header>
    <h1>Kelola Data Jurusan</h1>
</header>

<main>
    <div class="top-bar">
        <a href="../index.php" class="btn"><-- Kembali ke Dashboard</a>
        <a href="tambah.php" class="btn"> + Tambah Jurusan</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Jurusan</th>
            <th>Dibuat</th>
            <th>Diperbarui</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY id ASC");
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
                echo "
                <tr>
                    <td>$no</td>
                    <td>$data[nama]</td>
                    <td>$data[created_at]</td>
                    <td>$data[updated_at]</td>
                    <td class='aksi'>
                        <a href='edit.php?id=$data[id]' class='edit'>Edit</a>
                        <a href='hapus.php?id=$data[id]' class='hapus' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                    </td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada data jurusan</td></tr>";
        }
        ?>
    </table>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Sistem Data Mahasiswa | Dibuat oleh Ardiansyah
</footer>

</body>
</html>
