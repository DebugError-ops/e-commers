<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

require_once 'koneksi.php';

$user_id = (int)$_SESSION['id_user'];

// Handle checkout process
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Start transaction
    mysqli_begin_transaction($koneksi);
    try {
        // Check if user has items in cart
        $check_cart = "SELECT COUNT(*) as count FROM carts WHERE id_user = ?";
        $stmt = mysqli_prepare($koneksi, $check_cart);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $cart_count = mysqli_fetch_assoc($result)['count'];

        if ($cart_count > 0) {
            // Calculate total price from cart
            $cart_query = "SELECT SUM(p.price * c.quantity) as total 
                          FROM carts c 
                          JOIN products p ON c.id_product = p.id_product 
                          WHERE c.id_user = ?";
            
            $stmt = mysqli_prepare($koneksi, $cart_query);
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            $total_price = $row['total'];

            // Create order with correct column names
            $order_query = "INSERT INTO orders (id_user, total_price, order_date) 
                          VALUES (?, ?, NOW())";
            $stmt = mysqli_prepare($koneksi, $order_query);
            mysqli_stmt_bind_param($stmt, "id", $user_id, $total_price);
            
            if (mysqli_stmt_execute($stmt)) {
                $order_id = mysqli_insert_id($koneksi);

                // Transfer items to order_items with correct column names
                $move_items_query = "INSERT INTO order_items (id_order, id_product, quantity, price)
                                   SELECT ?, c.id_product, c.quantity, p.price
                                   FROM carts c
                                   JOIN products p ON c.id_product = p.id_product
                                   WHERE c.id_user = ?";
                $stmt = mysqli_prepare($koneksi, $move_items_query);
                mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
                
                if (mysqli_stmt_execute($stmt)) {
                    // Clear user's cart after successful transfer
                    $clear_cart = "DELETE FROM carts WHERE id_user = ?";
                    $stmt = mysqli_prepare($koneksi, $clear_cart);
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    
                    mysqli_commit($koneksi);
                    header("Location: checkout.php?success=1");
                    exit();
                } else {
                    throw new Exception("Gagal memindahkan item ke order");
                }
            } else {
                // Show MySQL error for easier debugging
                throw new Exception("Gagal membuat order baru: " . mysqli_error($koneksi));
            }
        } else {
            throw new Exception("Keranjang belanja kosong");
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $error = "Checkout gagal: " . $e->getMessage();
    }
}

// Get cart items for display
$cart_query = "SELECT p.*, c.quantity
               FROM carts c 
               JOIN products p ON c.id_product = p.id_product 
               WHERE c.id_user = ?";

$cart_items = false;
if ($stmt = mysqli_prepare($koneksi, $cart_query)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $cart_items = mysqli_stmt_get_result($stmt);
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - CihuyStore</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="image/13773989.webp">
</head>
<body>
    <div class="judul">
        <h2>CihuyStore | <?php echo htmlspecialchars($_SESSION['username']); ?> | Checkout</h2>
        <div class="tab">
            <a href="index.php">Home</a>
            <a href="cart.php">Keranjang</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="content">
        <h1>Checkout</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="popup popup-success">Pesanan berhasil dibuat!</div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="popup popup-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($cart_items && mysqli_num_rows($cart_items) > 0): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($cart_items)): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-image"></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>Rp <?php echo number_format($item['price']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>Rp <?php echo number_format($subtotal); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    <tr class="total-row">
                        <td colspan="4" align="right"><strong>Total:</strong></td>
                        <td><strong>Rp <?php echo number_format($total); ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <form method="POST" action="" style="margin: 20px 0;">
                <button type="submit" class="btn-checkout">Konfirmasi Pesanan</button>
            </form>
        <?php else: ?>
            <p>Keranjang belanja masih kosong</p>
            <a href="index.php" class="btn-checkout">Kembali Berbelanja</a>
        <?php endif; ?>
    </div>

    <footer class="bawah">
        <p>&copy; 2025 CihuyStore</p>
    </footer>
</body>
</html>