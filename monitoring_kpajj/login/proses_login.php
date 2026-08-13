<?php
session_start();
require_once "../config/koneksi.php";

$username = mysqli_real_escape_string($conn, trim($_POST["username"]));
$password = mysqli_real_escape_string($conn, trim($_POST["password"]));

$query = mysqli_query($conn,"
    SELECT *
    FROM user
    WHERE username='$username'
      AND password='$password'
    LIMIT 1
");

if(mysqli_num_rows($query) > 0){

    $user = mysqli_fetch_assoc($query);

    $_SESSION["id_user"]   = $user["id_user"];
    $_SESSION["username"]  = $user["username"];
    $_SESSION["nama_user"] = $user["nama_user"];
    $_SESSION["role"]      = $user["role"];

    if($user["role"]=="admin"){

        header("Location: ../dashboard/admin/dash2.php");

    }elseif($user["role"]=="pendamping"){

        header("Location: ../dashboard/pendamping/dash1.php");

    }elseif($user["role"]=="relawan"){

        header("Location: ../dashboard/relawan/dash3.php");

    }

    exit;

}else{

    echo "
    <script>
        alert('Username atau password salah!');
        window.location='login.php';
    </script>";
}
?>