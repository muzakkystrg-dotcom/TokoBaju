<?php
include '../includes/koneksi.php';
session_start();

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM products WHERE id='$id'");
    header("Location: dashboard.php");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

<div class="navbar">
    <h2>Admin Panel</h2>
    <div>
        <a href="tambah_produk.php" class="btn">+ Produk</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)): ?>
    <tr>
        <td>
            <img src="../uploads/<?php echo $row['gambar']; ?>">
        </td>
        <td><?php echo $row['nama_produk']; ?></td>
        <td>Rp <?php echo number_format($row['harga']); ?></td>
        <td><?php echo $row['stok']; ?></td>
        <td class="action">
            <a href="edit_produk.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="?hapus=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>

</body>
</html>