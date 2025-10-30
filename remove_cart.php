<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

require_once 'koneksi.php';

if(isset($_GET['id'])) {
    $cart_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['id_user'];
    
    // Use prepared statement for security
    $stmt = mysqli_prepare($koneksi, "DELETE FROM carts WHERE id_cart = ? AND id_user = ?");
    mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
    mysqli_stmt_execute($stmt);
    
    if(mysqli_affected_rows($koneksi) > 0) {
        header("Location: cart.php?delete=success");
    } else {
        header("Location: cart.php?delete=error");
    }
} else {
    header("Location: cart.php");
}
exit();
