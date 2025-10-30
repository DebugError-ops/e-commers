<?php
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($result) > 0) {
        $error = "Username atau email sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        if (mysqli_query($koneksi, $query)) {
            echo "<div class='popup popup-success'>Akun berhasil dibuat! Silahkan login.</div>";
            echo "<script>
                setTimeout(function(){ window.location.href = 'login.php'; }, 2000);
            </script>";     
            exit();
        } else {
            $error = "Registrasi gagal: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel ="stylesheet" href ="style.css">
</head>
<body> 
    <div class = "judul">
        <h2>CihuyStore</h2>
             <div class = tab >
                <a href = index.php>Home</a>
            </div>
    </div>
    <div class = "login">
        <h1>Register</h1>
        <?php if (isset($error)) echo "<p style='color: red'>$error</p>"; ?>
        <form method="POST" action="">
            <div class="input">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="button">
                <button type="submit">Buat Akun</button>
            </div>
        </form>
    </div>
    <div class="register">
        <p>Sudah punya akun ? <a class = "masukan" href="login.php">Login</a></p>
    </div>

    
</body>
<footer class="bawah">
        <p>&copy; 2025 CihuyStore</p>
</footer>
</html>