<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIPHA</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<script src="assets/js/login.js"></script>
<body>

    <header class="header">
        Komunitas Peduli Anak Jalanan Makassar
    </header>

    <main class="main-content">

        <div class="login-box">

            <div class="logo-container">
                <img src="../assets/css/kpaj.jpg" alt="Logo SIPHA">
            </div>

            <h1>SIPHA</h1>

            <p class="subtitle">
                Sistem Informasi Perkembangan Hasil Belajar Anak Jalanan
            </p>

            <form id="loginForm" action="proses_login.php" method="POST">

                <label>Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username">
                <small class="error" id="usernameError"></small>

               <label>Password</label>

                <div class="password-container">
                <input type="password"
                id="password"
                name="password"
                placeholder="Masukkan password">

                <span id="togglePassword" class="toggle-password">
                 👁
                </span>
                </div>

                <small class="error" id="passwordError"></small>

                <div class="forgot-password">
                     <a href="forgot-password.php">Lupa Password?</a>
                </div>

                <div class="login-btn">
                    <button type="submit">
                        Login
                    </button>
                </div>

                <div class="signup-box">
                    <p>Belum memiliki akun?</p>
                        <a href="signup.php">Sign Up</a>
                </div>

            </form>

        </div>

    </main>

    <footer class="footer">
        © 2026 KPAJ - Hak Cipta Dilindungi. Seluruh isi sistem ini dilindungi oleh peraturan perundang-undangan yang berlaku.
    </footer>

</body>
</html>