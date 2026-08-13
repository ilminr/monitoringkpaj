<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

if (!isset($_GET["id"]) || $_GET["id"] == "") {
    header("Location: data-pendamping.php");
    exit;
}

$id_pendamping = (int) $_GET["id"];

/* =========================
   AMBIL DATA PENDAMPING
========================= */
$query_pendamping = mysqli_query($conn, "
    SELECT *
    FROM pendamping
    WHERE id_pendamping = '$id_pendamping'
");

$pendamping = mysqli_fetch_assoc($query_pendamping);

if (!$pendamping) {
    header("Location: data-pendamping.php");
    exit;
}

/* =========================
   UPDATE DATA PENDAMPING
========================= */
if (isset($_POST["update"])) {

    $nama_pendamping = mysqli_real_escape_string($conn, $_POST["nama_pendamping"]);
    $no_hp = mysqli_real_escape_string($conn, $_POST["no_hp"]);

    $query_update = mysqli_query($conn, "
        UPDATE pendamping
        SET 
            nama_pendamping = '$nama_pendamping',
            no_hp = '$no_hp'
        WHERE id_pendamping = '$id_pendamping'
    ");

    if ($query_update) {
        header("Location: data-pendamping.php?pesan=diubah");
        exit;
    } else {
        $pesan_error = "Data pendamping gagal diubah: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pendamping - SIPHA</title>

    <link rel="stylesheet" href="../../assets/css/data-anak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">

    <style>
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: #1e3a8a;
            background: #eaf0ff;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #dce7ff;
        }

        .error-box {
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 8px;
            background: #fee2e2;
            color: #b91c1c;
        }
    </style>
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
            <a href="data-user.php">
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
            <a href="data-pendamping.php" class="active">
                <i class="fa-solid fa-user-tie"></i>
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
        <div class="data-box">

            <a href="data-pendamping.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Data Pendamping
            </a>

            <h1>Edit Data Pendamping</h1>

            <div class="form-box">
                <h2>Perbarui Informasi Pendamping</h2>

                <?php if (isset($pesan_error)) : ?>
                    <div class="error-box">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <?= htmlspecialchars($pesan_error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="form-group">
                        <label>Nama Pendamping</label>
                        <input 
                            type="text" 
                            name="nama_pendamping"
                            value="<?= htmlspecialchars($pendamping["nama_pendamping"]); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>No. HP</label>
                        <input 
                            type="text" 
                            name="no_hp"
                            value="<?= htmlspecialchars($pendamping["no_hp"]); ?>"
                            required
                        >
                    </div>

                    <button type="submit" name="update" class="simpan-btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>