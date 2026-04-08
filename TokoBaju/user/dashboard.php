<?php
session_start();
include_once __DIR__ . '/../includes/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Katalog Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <h1>TokoBaju</h1>
    <div>
        <a href="keranjang.php">Keranjang</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="katalog">

    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <div class="card">
            <img src="../uploads/<?php echo $row['gambar']; ?>">

            <div class="card-body">
                <h3><?php echo $row['nama_produk']; ?></h3>
                <p>Rp <?php echo number_format($row['harga']); ?></p>

                <form method="POST" action="cart.php">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="nama" value="<?php echo $row['nama_produk']; ?>">
                    <input type="hidden" name="harga" value="<?php echo $row['harga']; ?>">
                    <button type="submit" name="tambah">+ Keranjang</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>

    </div>
</div>

</body>
</html>