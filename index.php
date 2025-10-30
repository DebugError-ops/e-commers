<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

require_once 'koneksi.php';
// Fetch products from database
$query = "SELECT * FROM products";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="image/13773989.webp">
</head>
<body>
    <div class = "judul">
        <h2>CihuyStore | Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
           <div class = tab >
                <a href = index.php>Home</a>
                <?php if(isset($_SESSION['username'])): ?>
                    <a href="cart.php">Keranjang</a>
                    <a href="checkout.php">Checkout</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
    </div>
    <div class="content">
        <h1>Welcome to CihuyStore</h1>
        <p>Toko Stiker Absurd Anti Sarkas dan Terpercaya Seluruh Grub Facebook</p>
    </div>
    <div class="grid">
        <?php while($product = mysqli_fetch_assoc($result)): ?>
            <div class="container-m1">
                <div class="card-body">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="gambar-produk">
                    <div class="card-body">
                        <h3 class="nama-produk"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="harga-produk">Rp <?php echo number_format($product['price']); ?></p>
                        <p class="deskripsi-produk"><?php echo htmlspecialchars($product['description']); ?></p>
                        <a href="add_to_cart.php?id=<?php echo $product['id_product']; ?>" class="tombol-tambah">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
    <footer class= "bawah">
        <p>&copy; 2025 CihuyStore</p>
    </footer>
</html>