<?php
session_start();

// Jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login/index.php");
    exit;
}
?>