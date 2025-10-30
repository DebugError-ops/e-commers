<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

require_once 'koneksi.php';

// Handle adding product to cart
if(isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['id_user'];
    
    // Check if product exists using prepared statement
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM products WHERE id_product = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if($result && $product = mysqli_fetch_assoc($result)) {
        // Check if product already in cart
        $check_stmt = mysqli_prepare($koneksi, "SELECT * FROM carts WHERE id_user = ? AND id_product = ?");
        mysqli_stmt_bind_param($check_stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        
        if($check_result && mysqli_num_rows($check_result) > 0) {
            // Update quantity if already in cart
            $update_stmt = mysqli_prepare($koneksi, "UPDATE carts SET quantity = quantity + 1 
                                         WHERE id_user = ? AND id_product = ?");
            mysqli_stmt_bind_param($update_stmt, "ii", $user_id, $product_id);
            $success = mysqli_stmt_execute($update_stmt);
        } else {
            // Add new item to cart
            $insert_stmt = mysqli_prepare($koneksi, "INSERT INTO carts (id_user, id_product, quantity) 
                                         VALUES (?, ?, 1)");
            mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);
            $success = mysqli_stmt_execute($insert_stmt);
        }
        
        if(isset($success) && $success) {
            header("Location: cart.php?success=added");
            exit();
        } else {
            header("Location: cart.php?error=1");
            exit();
        }
    } else {
        header("Location: cart.php?error=1");
        exit();
    }
}

// Show success message

// Fetch cart items with error handling
$user_id = (int)$_SESSION['id_user']; // Cast to integer for security
$query = "SELECT p.*, c.quantity, c.id_cart as cart_id, p.price
          FROM carts c 
          JOIN products p ON c.id_product = p.id_product 
          WHERE c.id_user = ?";

$cart_items = false;
if($stmt = mysqli_prepare($koneksi, $query)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    if(mysqli_stmt_execute($stmt)) {
        $cart_items = mysqli_stmt_get_result($stmt);
    } else {
        die("Error executing query: " . mysqli_error($koneksi));
    }
    mysqli_stmt_close($stmt);
} else {
    die("Error preparing query: " . mysqli_error($koneksi));
}

// Initialize $total before the loop
$total = 0;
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
        <h2>CihuyStore | <?php echo htmlspecialchars($_SESSION['username']); ?> | Keranjang</h2>
           <div class = tab >
                <a href = index.php>Home</a>
                <a href = logout.php>Logout</a>
                <a href = checkout.php>Checkout</a>
            </div>
    </div>
    <div class="content">
        <h1>Keranjang Belanja</h1>
        
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($cart_items && mysqli_num_rows($cart_items) > 0):
                    while($item = mysqli_fetch_assoc($cart_items)): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-image"></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>Rp <?php echo number_format($item['price']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>
                            <a href="remove_cart.php?id=<?php echo $item['cart_id']; ?>" class="btn-remove">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                    endwhile;
                endif;
                ?>
                <tr class="total-row">
                    <td colspan="2" align="right"><strong>Total:</strong></td>
                    <td colspan="3"><strong>Rp <?php echo number_format($total); ?></strong></td>
                </tr>
            </tbody>
        </table>
        
        <?php if($cart_items && mysqli_num_rows($cart_items) > 0): ?>
            <a href="checkout.php" class="btn-checkout">Lanjut ke Pembayaran</a>
        <?php else: ?>
            <p>Keranjang belanja masih kosong</p>
        <?php endif; ?>
    </div>
</body>
 <footer class= "bawah">
        <p>&copy; 2025 CihuyStore</p>
    </footer>
</html>