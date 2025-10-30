<?php
session_start();

// Check if already logged in
if(isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            
            // Show success message and redirect immediately
            ?>
            <div class='popup popup-success'>Login berhasil! Mengalihkan ke halaman utama...</div>
            <script>
                window.location.href = 'index.php';
            </script>
            <?php
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel ="stylesheet" href ="style.css">
</head>
<body> 
    <div class = "judul">
        <h2>CihuyStore</h2>
    </div>
    <div class = "login">
        <h1>Login</h1>
        <?php if (isset($error)) echo "<p style='color: red'>$error</p>"; ?>
        <form method="POST" action="">
            <div class="input">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="button">
                <button type="submit">Login</button>
            </div>
        </form>
    </div>
    <div class="register">
        <p>Belum punya akun? <a class="masukan" href="register.php">Daftar Sekarang</a></p>
    </div>
</body>
<footer class="bawah">
        <p>&copy; 2025 CihuyStore</p>
</footer>
</html>