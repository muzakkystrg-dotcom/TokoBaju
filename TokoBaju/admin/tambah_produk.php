<?php
session_start();
include_once __DIR__ . '/../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $desc = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/" . $gambar);

    mysqli_query($koneksi, "INSERT INTO products 
        (nama_produk, harga, stok, deskripsi, gambar) 
        VALUES 
        ('$nama', '$harga', '$stok', '$desc', '$gambar')");

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="navbar">
    <h2>Tambah Produk</h2>
    <div>
        <a href="dashboard.php">Kembali</a>
    </div>
</div>

<div class="container">

<form method="POST" enctype="multipart/form-data">

    <label>Nama Produk</label>
    <input type="text" name="nama_produk" required>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi"></textarea>

    <label>Gambar Produk</label>
    <input type="file" name="gambar" required>

    <button type="submit">Tambah</button>

</form>

</div>

</body>
</html>