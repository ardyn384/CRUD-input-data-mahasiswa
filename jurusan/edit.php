<?php
include "../koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jurusan</title>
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
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<header>
    <h1>Edit Jurusan</h1>
</header>

<main>
    <form action="" method="POST">
        <label>Nama Jurusan</label>
        <input type="text" name="nama" value="<?php echo $d['nama']; ?>" required>

        <button type="submit" name="update">Update</button>
        <a href="index.php"><-- Kembali</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nama = $_POST['nama'];
        $updated_at = date('Y-m-d H:i:s');

        $query = mysqli_query($koneksi, "UPDATE jurusan SET nama='$nama', updated_at='$updated_at' WHERE id='$id'");
        if ($query) {
            echo "<script>alert('Data jurusan berhasil diperbarui!'); window.location='index.php';</script>";
        } else {
            echo "<p style='color:red;'>Gagal memperbarui data.</p>";
        }
    }
    ?>
</main>

</body>
</html>
