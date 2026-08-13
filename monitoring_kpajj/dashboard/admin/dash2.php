<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

/* =========================
   TOTAL ANAK
========================= */
$query_total_anak = mysqli_query($conn, "
    SELECT COUNT(*) AS total_anak
    FROM anak
");

$data_total_anak = mysqli_fetch_assoc($query_total_anak);
$total_anak = $data_total_anak["total_anak"] ?? 0;

/* =========================
   TOTAL PENDAMPING
========================= */
$query_total_pendamping = mysqli_query($conn, "
    SELECT COUNT(*) AS total_pendamping
    FROM pendamping
");

$data_total_pendamping = mysqli_fetch_assoc($query_total_pendamping);
$total_pendamping = $data_total_pendamping["total_pendamping"] ?? 0;

/* =========================
   TOTAL DATA PERKEMBANGAN
========================= */
$query_total_monitoring = mysqli_query($conn, "
    SELECT COUNT(*) AS total_monitoring
    FROM tb_monitoring
");

$data_total_monitoring = mysqli_fetch_assoc($query_total_monitoring);
$total_monitoring = $data_total_monitoring["total_monitoring"] ?? 0;

/* =========================
   TOTAL LAPORAN
========================= */
$query_total_laporan = mysqli_query($conn, "
    SELECT COUNT(DISTINCT id_anak) AS total_laporan
    FROM tb_monitoring
");

$data_total_laporan = mysqli_fetch_assoc($query_total_laporan);
$total_laporan = $data_total_laporan["total_laporan"] ?? 0;

/* =========================
   AKTIVITAS TERBARU
========================= */
$query_aktivitas = mysqli_query($conn, "
    SELECT 
        m.tanggal_monitoring,
        a.nama_anak,
        p.nama_pendamping
    FROM tb_monitoring m
    JOIN anak a ON m.id_anak = a.id_anak
    JOIN pendamping p ON m.id_pendamping = p.id_pendamping
    ORDER BY m.tanggal_monitoring DESC, m.id_monitoring DESC
    LIMIT 5
");

/* =========================
   NAMA USER LOGIN
========================= */
$nama_user = $_SESSION["nama_user"] ?? "Admin";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin SIPHA</title>

    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
</head>

<body>

<!-- Overlay -->
<div class="overlay"></div>

<!-- Tombol Hamburger -->
<button class="menu-toggle">
    <i class="fa-solid fa-bars"></i>
</button>

<div class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i>
        <h2>SIPHA</h2>
    </div>

    <ul>
        <li>
            <a href="dash2.php" class="active">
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
            <a href="data-pendamping.php">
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

<div class="content">

    <div class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p>
                Selamat datang di Sistem Informasi Perkembangan
                Hasil Belajar Anak Jalanan
            </p>
        </div>

        <div class="user-box">
            <i class="fa-solid fa-user"></i>
            <?= htmlspecialchars($nama_user); ?>
        </div>
    </div>

    <div class="cards">

        <div class="card blue">
            <div class="card-top">
                <div class="icon-box">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <h3>Total Anak</h3>
                    <h2><?= $total_anak; ?></h2>
                </div>
            </div>

            <p>Data anak terdaftar</p>
            <div class="wave"></div>
        </div>

        <div class="card orange">
            <div class="card-top">
                <div class="icon-box">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <div>
                    <h3>Total Pendamping</h3>
                    <h2><?= $total_pendamping; ?></h2>
                </div>
            </div>

            <p>Data pendamping terdaftar</p>
            <div class="wave"></div>
        </div>

        <div class="card green">
            <div class="card-top">
                <div class="icon-box">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div>
                    <h3>Data Perkembangan</h3>
                    <h2><?= $total_monitoring; ?></h2>
                </div>
            </div>

            <p>Total sesi monitoring</p>
            <div class="wave"></div>
        </div>

        <div class="card purple">
            <div class="card-top">
                <div class="icon-box">
                    <i class="fa-solid fa-file-lines"></i>
                </div>

                <div>
                    <h3>Laporan</h3>
                    <h2><?= $total_laporan; ?></h2>
                </div>
            </div>

            <p>Anak yang sudah memiliki laporan</p>
            <div class="wave"></div>
        </div>

    </div>

    <div class="welcome-box">
        <div class="welcome-text">
            <h2>Tentang Sistem</h2>

            <p>
                Sistem Informasi Perkembangan Hasil Belajar Anak Jalanan
                (SIPHA) digunakan untuk mengelola data anak, data pendamping,
                mencatat perkembangan hasil belajar secara longitudinal,
                melakukan monitoring perkembangan, serta menghasilkan laporan
                perkembangan anak secara berkala.
            </p>
        </div>

        <img
            src="../../assets/css/anak.png"
            class="welcome-img"
            alt="Ilustrasi anak belajar"
        >
    </div>

    <div class="activity-box">

    <h2>Aktivitas Terbaru</h2>

    <div class="table-responsive">

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kegiatan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($query_aktivitas) > 0) : ?>

                    <?php while ($aktivitas = mysqli_fetch_assoc($query_aktivitas)) : ?>
                        <tr>
                            <td>
                                <?= date("d/m/Y", strtotime($aktivitas["tanggal_monitoring"])); ?>
                            </td>

                            <td>
                                Monitoring perkembangan anak
                                <strong><?= htmlspecialchars($aktivitas["nama_anak"]); ?></strong>
                                oleh
                                <?= htmlspecialchars($aktivitas["nama_pendamping"]); ?>
                            </td>

                            <td>
                                <span class="status-selesai">Selesai</span>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else : ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">
                            Belum ada aktivitas monitoring.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>