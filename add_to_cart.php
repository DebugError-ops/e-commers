<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

require_once 'koneksi.php';

if(isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['id_user'];

    // Pastikan user ada
$user_check = mysqli_query($koneksi, "SELECT id_user FROM users WHERE id_user = $user_id");
if(mysqli_num_rows($user_check) == 0){
    die("User tidak ditemukan di database!");
}

// Pastikan product ada
$product_check = mysqli_query($koneksi, "SELECT id_product FROM products WHERE id_product = $product_id");
if(mysqli_num_rows($product_check) == 0){
    die("Product tidak ditemukan di database!");
}


    // Ambil data produk dari database
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM products WHERE id_product = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($product = mysqli_fetch_assoc($result)) {
        // Produk ditemukan, cek apakah sudah ada di keranjang
        $check_stmt = mysqli_prepare($koneksi, "SELECT * FROM carts WHERE id_user = ? AND id_product = ?");
        mysqli_stmt_bind_param($check_stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if(mysqli_num_rows($check_result) > 0) {
            // Update quantity jika sudah ada di keranjang
            $update_stmt = mysqli_prepare($koneksi, "UPDATE carts SET quantity = quantity + 1 WHERE id_user = ? AND id_product = ?");
            mysqli_stmt_bind_param($update_stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($update_stmt);
        } else {
            // Insert baru ke keranjang
            $insert_stmt = mysqli_prepare($koneksi, "INSERT INTO carts (id_user, id_product, quantity) VALUES (?, ?, 1)");
            mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($insert_stmt);
        }
        header("Location: cart.php?success=added");
        exit();
    } else {
        // Produk tidak ditemukan
        header("Location: cart.php?error=notfound");
        exit();
    }
}

// header("Location: cart.php");
exit();
