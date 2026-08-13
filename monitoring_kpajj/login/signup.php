<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun SIPHA</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

<header class="header">
    Komunitas Peduli Anak Jalanan Makassar
</header>

<main class="main-content">
    <div class="login-box">
        <h1>Sign Up</h1>

        <p class="subtitle">
            Pendaftaran akun pengguna SIPHA
        </p>

        <form action="proses_signup.php" method="POST">

            <label>Nama Lengkap</label>
            <input type="text" name="nama_user" placeholder="Masukkan nama lengkap" required>

            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <label>Role</label>
            <select name="role" required>
                <option value="">Pilih role</option>
                <option value="pendamping">Pendamping</option>
                <option value="relawan">Relawan</option>
            </select>

            <div class="login-btn">
                <button type="submit">Daftar</button>
            </div>

            <div class="signup-box">
                <p>Sudah memiliki akun?</p>
                <a href="login.php">Login</a>
            </div>

        </form>
    </div>
</main>

<footer class="footer">
    © 2026 KPAJ - Hak Cipta Dilindungi.
</footer>

</body>
</html>