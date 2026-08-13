<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login/login.php");
    exit;
}

/* ===========================
   SIMPAN USER
=========================== */
if (isset($_POST["simpan"])) {

    $nama_user = mysqli_real_escape_string($conn, $_POST["nama_user"]);
    $username  = mysqli_real_escape_string($conn, $_POST["username"]);
    $password  = mysqli_real_escape_string($conn, $_POST["password"]);
    $role      = mysqli_real_escape_string($conn, $_POST["role"]);

    $cek = mysqli_query($conn,"
        SELECT *
        FROM user
        WHERE username='$username'
    ");

    if(mysqli_num_rows($cek)>0){

        echo "<script>
                alert('Username sudah digunakan');
              </script>";

    }else{

        mysqli_query($conn,"
            INSERT INTO user
            (
                nama_user,
                username,
                password,
                role
            )
            VALUES
            (
                '$nama_user',
                '$username',
                '$password',
                '$role'
            )
        ");

        header("Location:data-user.php?pesan=berhasil");
        exit;
    }
}

/* ===========================
   HAPUS USER
=========================== */
if(isset($_GET["hapus"])){

    $id=(int)$_GET["hapus"];

    mysqli_query($conn,"
        DELETE FROM user
        WHERE id_user='$id'
    ");

    header("Location:data-user.php?pesan=dihapus");
    exit;
}

/* ===========================
   DATA USER
=========================== */

$data=mysqli_query($conn,"
    SELECT *
    FROM user
    ORDER BY nama_user ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data User</title>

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

<h1>Data User</h1>

<div class="form-box">

<h2>Tambah User</h2>

<form method="POST">

<label>Nama User</label>

<input
type="text"
name="nama_user"
required>

<label>Username</label>

<input
type="text"
name="username"
required>

<label>Password</label>

<input
type="text"
name="password"
required>

<label>Role</label>

<select
name="role"
required>

<option value="">Pilih Role</option>

<option value="admin">Admin</option>

<option value="pendamping">Pendamping</option>

<option value="relawan">Relawan</option>

</select>

<button
class="btn-simpan"
type="submit"
name="simpan">

Simpan

</button>

</form>

</div>

<div class="table-box">

<h2>Daftar User</h2>

<table>

<thead>

<tr>

<th>ID</th>

<th>Nama</th>

<th>Username</th>

<th>Role</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row["id_user"] ?></td>

<td><?= htmlspecialchars($row["nama_user"]) ?></td>

<td><?= htmlspecialchars($row["username"]) ?></td>

<td><?= ucfirst($row["role"]) ?></td>

<td>

<a
href="edit-user.php?id=<?= $row['id_user']; ?>"
class="edit-btn">
Edit
</a>

<a
href="data-user.php?hapus=<?= $row['id_user']; ?>"
class="hapus-btn"
onclick="return confirm('Yakin ingin menghapus user ini?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<?php

$pesan = "";

if(isset($_GET["pesan"])){

    if($_GET["pesan"]=="berhasil"){
        $pesan="Data user berhasil ditambahkan.";
    }

    if($_GET["pesan"]=="diubah"){
        $pesan="Data user berhasil diubah.";
    }

    if($_GET["pesan"]=="dihapus"){
        $pesan="Data user berhasil dihapus.";
    }
}

if($pesan!=""){
    echo "
    <script>
        alert('$pesan');
    </script>
    ";
}

?>
<script src="../../assets/js/dashboard.js"></script>
</body>

</html>