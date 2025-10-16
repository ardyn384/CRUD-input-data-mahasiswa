<?php
include "../koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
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
            background: #28a745;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #218838;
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
    <h1>Edit Mahasiswa</h1>
</header>

<main>
    <form method="POST" action="">
        <label>NIM</label>
        <input type="text" name="nim" value="<?php echo $data['nim']; ?>" required>

        <label>Nama</label>
        <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>

        <label>Jurusan</label>
        <select name="jurusan_id" required>
            <?php
            $jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama ASC");
            while ($j = mysqli_fetch_array($jurusan)) {
                $selected = ($j['id'] == $data['jurusan_id']) ? "selected" : "";
                echo "<option value='$j[id]' $selected>$j[nama]</option>";
            }
            ?>
        </select>

        <label>Umur</label>
        <input type="number" name="umur" value="<?php echo $data['umur']; ?>" required>

        <button type="submit" name="update">Update</button>
        <a href="index.php"><-- Kembali</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan_id = $_POST['jurusan_id'];
        $umur = $_POST['umur'];
        $updated_at = date('Y-m-d H:i:s');

        $query = mysqli_query($koneksi, "UPDATE mahasiswa 
            SET nim='$nim', nama='$nama', jurusan_id='$jurusan_id', umur='$umur', updated_at='$updated_at' 
            WHERE id='$id'");
        if ($query) {
            echo "<script>alert('Data mahasiswa berhasil diperbarui!'); window.location='index.php';</script>";
        } else {
            echo "<p style='color:red;'>Gagal memperbarui data.</p>";
        }
    }
    ?>
</main>

</body>
</html>
