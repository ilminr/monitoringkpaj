<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login/login.php");
    exit;
}

/* =========================
   AMBIL ID USER
========================= */
if (!isset($_GET["id"])) {
    header("Location: data-user.php");
    exit;
}

$id = (int)$_GET["id"];

/* =========================
   AMBIL DATA USER
========================= */
$query = mysqli_query($conn, "
    SELECT *
    FROM user
    WHERE id_user='$id'
");

if (mysqli_num_rows($query) == 0) {
    header("Location: data-user.php");
    exit;
}

$user = mysqli_fetch_assoc($query);

/* =========================
   UPDATE DATA
========================= */
if (isset($_POST["update"])) {

    $nama_user = mysqli_real_escape_string($conn, $_POST["nama_user"]);
    $username  = mysqli_real_escape_string($conn, $_POST["username"]);
    $role      = mysqli_real_escape_string($conn, $_POST["role"]);
    $password  = trim($_POST["password"]);

    // Password dikosongkan = tidak diubah
    if ($password == "") {

        mysqli_query($conn,"
            UPDATE user SET
                nama_user='$nama_user',
                username='$username',
                role='$role'
            WHERE id_user='$id'
        ");

    } else {

        mysqli_query($conn,"
            UPDATE user SET
                nama_user='$nama_user',
                username='$username',
                password='$password',
                role='$role'
            WHERE id_user='$id'
        ");

    }

    header("Location: data-user.php?pesan=diubah");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit User</title>

<link rel="stylesheet" href="../../assets/css/data-user.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">

</head>

<body>
<button class="menu-toggle" id="menuToggle">
    <i class="fa-solid fa-bars"></i>
</button>

<div class="overlay" id="overlay"></div>
<div class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i>
        <h2>SIPHA</h2>
    </div>

    <ul>

        <li>
            <a href="dash2.php">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="data-user.php" class="active">
                <i class="fa-solid fa-user"></i>
                Data User
            </a>
        </li>

        <li>
            <a href="data-anak.php">
                <i class="fa-solid fa-users"></i>
                Data Anak
            </a>
        </li>

        <li>
            <a href="data-pendamping.php">
                <i class="fa-solid fa-user-group"></i>
                Data Pendamping
            </a>
        </li>

        <li>
            <a href="perkembangan.php">
                <i class="fa-solid fa-chart-line"></i>
                Perkembangan
            </a>
        </li>

        <li>
            <a href="laporan.php">
                <i class="fa-solid fa-file-lines"></i>
                Visualisasi Hasil Belajar
            </a>
        </li>

        <li>
            <a href="../../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<div class="main-content">

<div class="container">

<h1>Edit Data User</h1>

<div class="form-box">

<form method="POST">

<label>Nama Lengkap</label>

<input
type="text"
name="nama_user"
value="<?= htmlspecialchars($user["nama_user"]); ?>"
required>

<label>Username</label>

<input
type="text"
name="username"
value="<?= htmlspecialchars($user["username"]); ?>"
required>

<label>Password Baru</label>

<input
type="password"
name="password"
placeholder="Kosongkan jika tidak ingin mengganti password">

<label>Role</label>

<select name="role" required>

<option value="admin"
<?= $user["role"]=="admin" ? "selected":"" ?>>
Admin
</option>

<option value="pendamping"
<?= $user["role"]=="pendamping" ? "selected":"" ?>>
Pendamping
</option>

<option value="relawan"
<?= $user["role"]=="relawan" ? "selected":"" ?>>
Relawan
</option>

</select>

<button
type="submit"
name="update"
class="btn-simpan">

Simpan Perubahan

</button>

</form>

</div>

</div>

</div>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>