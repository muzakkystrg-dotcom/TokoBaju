<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <h1>Keranjang</h1>
    <div>
        <a href="dashboard.php">Kembali</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

<div class="cart-box">

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $subtotal = $item['harga'] * $item['qty'];
        $total += $subtotal;
?>
        <div class="cart-item">
            <strong><?php echo $item['nama']; ?></strong><br>
            <?php echo $item['qty']; ?> x Rp <?php echo number_format($item['harga']); ?><br>
            Subtotal: Rp <?php echo number_format($subtotal); ?>
        </div>
<?php
    }
?>

    <div class="total">
        Total: Rp <?php echo number_format($total); ?>
    </div>

    <form method="POST" action="checkout.php">
        <button class="checkout-btn">Checkout</button>
    </form>

<?php
} else {
    echo "Keranjang kosong";
}
?>

</div>

</div>

</body>
</html>