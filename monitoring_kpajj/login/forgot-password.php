<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password</title>

<link rel="stylesheet" href="../assets/css/login.css">

<style>

.info-box{
    background:#eaf3ff;
    border-left:5px solid #1e40af;
    padding:15px;
    margin-bottom:25px;
    border-radius:8px;
    color:#1f2937;
    line-height:1.6;
}

.back-login{
    text-align:center;
    margin-top:20px;
}

.back-login a{
    color:#1e40af;
    text-decoration:none;
    font-weight:bold;
}

.back-login a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<header class="header">
    Komunitas Peduli Anak Jalanan Makassar
</header>

<main class="main-content">

<div class="login-box">

<div class="logo-container">
    <img src="../assets/css/kpaj.jpg" alt="Logo SIPHA">
</div>

<h1>Lupa Password</h1>

<p class="subtitle">
Sistem Informasi Perkembangan Hasil Belajar Anak Jalanan
</p>

<div class="info-box">

<b>Password Anda lupa?</b>

<br><br>

Demi menjaga keamanan akun pengguna SIPHA,
password tidak dapat diubah secara mandiri.

Silakan hubungi <b>Administrator SIPHA</b>
untuk melakukan reset password.

<br><br>

Setelah password direset oleh Administrator,
Anda dapat login kembali menggunakan password baru.

</div>

<div class="login-btn">
<button onclick="window.location.href='login.php'">
Kembali ke Login
</button>
</div>

<div class="back-login">

<p>
Hubungi Administrator apabila mengalami kendala login.
</p>

</div>

</div>

</main>

<footer class="footer">
© 2026 KPAJ - Hak Cipta Dilindungi. Seluruh isi sistem ini dilindungi oleh peraturan perundang-undangan yang berlaku.
</footer>

</body>
</html>