<?php
session_start();
include_once __DIR__ . '/../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $desc = $_POST['deskripsi'];

    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../uploads/" . $gambar);

        mysqli_query($koneksi, "UPDATE products SET 
            nama_produk='$nama',
            harga='$harga',
            stok='$stok',
            deskripsi='$desc',
            gambar='$gambar'
            WHERE id='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE products SET 
            nama_produk='$nama',
            harga='$harga',
            stok='$stok',
            deskripsi='$desc'
            WHERE id='$id'");
    }

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="navbar">
    <h2>Edit Produk</h2>
    <div>
        <a href="dashboard.php">Kembali</a>
    </div>
</div>

<div class="container">

<form method="POST" enctype="multipart/form-data">

    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="<?php echo $row['nama_produk']; ?>">

    <label>Harga</label>
    <input type="number" name="harga" value="<?php echo $row['harga']; ?>">

    <label>Stok</label>
    <input type="number" name="stok" value="<?php echo $row['stok']; ?>">

    <label>Deskripsi</label>
    <textarea name="deskripsi"><?php echo $row['deskripsi']; ?></textarea>

    <label>Gambar Baru</label>
    <input type="file" name="gambar">

    <button type="submit">Update</button>

</form>

</div>

</body>
</html>