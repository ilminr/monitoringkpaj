<?php
session_start();
require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: signup.php");
    exit;
}

$nama_user = mysqli_real_escape_string($conn, trim($_POST["nama_user"]));
$username  = mysqli_real_escape_string($conn, trim($_POST["username"]));
$password  = mysqli_real_escape_string($conn, trim($_POST["password"]));
$role      = mysqli_real_escape_string($conn, trim($_POST["role"]));

/* Validasi */
if (
    empty($nama_user) ||
    empty($username) ||
    empty($password) ||
    empty($role)
) {
    $_SESSION["gagal"] = "Semua data harus diisi.";
    header("Location: signup.php");
    exit;
}

/* Cek username */
$cek = mysqli_query($conn,"
    SELECT id_user
    FROM user
    WHERE username='$username'
");

if(mysqli_num_rows($cek) > 0){

    $_SESSION["gagal"] = "Username sudah digunakan.";
    header("Location: signup.php");
    exit;
}

/* Simpan ke database */
$query = mysqli_query($conn,"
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

if($query){

    $_SESSION["berhasil"] = "Pendaftaran berhasil. Silakan login.";
    header("Location: login.php");
    exit;

}else{

    $_SESSION["gagal"] = "Pendaftaran gagal : ".mysqli_error($conn);
    header("Location: signup.php");
    exit;
}
?>