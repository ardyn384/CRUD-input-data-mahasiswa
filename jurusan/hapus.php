<?php
include "../koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jurusan WHERE id='$id'");
echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
?>
