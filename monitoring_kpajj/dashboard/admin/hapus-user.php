<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login/login.php");
    exit;
}

/* =========================
   CEK ID USER
========================= */
if (!isset($_GET["id"])) {
    header("Location: data-user.php");
    exit;
}

$id = (int) $_GET["id"];

/* =========================
   CEGAH ADMIN MENGHAPUS AKUN SENDIRI
========================= */
if ($id == $_SESSION["id_user"]) {

    echo "
    <script>
        alert('Anda tidak dapat menghapus akun yang sedang digunakan.');
        window.location='data-user.php';
    </script>
    ";

    exit;
}

/* =========================
   HAPUS USER
========================= */
$query = mysqli_query($conn,"
    DELETE FROM user
    WHERE id_user='$id'
");

if($query){

    header("Location: data-user.php?pesan=dihapus");

}else{

    echo "
    <script>
        alert('Data gagal dihapus.');
        window.location='data-user.php';
    </script>
    ";

}
?>