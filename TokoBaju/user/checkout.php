<?php
session_start();
include_once __DIR__ . '/../includes/koneksi.php';

if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $id => $item) {

        $qty = $item['qty'];

        $cek = mysqli_query($koneksi, "SELECT stok FROM products WHERE id='$id'");
        $data = mysqli_fetch_assoc($cek);

        if ($data['stok'] >= $qty) {
            mysqli_query($koneksi, "UPDATE products SET stok = stok - $qty WHERE id='$id'");
        }
    }

    unset($_SESSION['cart']);

    echo "<script>
        alert('Checkout berhasil');
        window.location='dashboard.php';
    </script>";

} else {
    echo "<script>
        alert('Keranjang kosong');
        window.location='dashboard.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>