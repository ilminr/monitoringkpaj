<?php
include "../../config/koneksi.php";

/* =========================
   AMBIL DATA ANAK
========================= */
$data_anak = mysqli_query($conn, "
    SELECT 
        id_anak,
        nama_anak,
        usia,
        jenjang_pendidikan,
        area_binaan
    FROM anak
    ORDER BY id_anak ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anak - SIPHA</title>

    <link rel="stylesheet" href="../../assets/css/data-anak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">

    <style>
        .info-relawan {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding: 16px 20px;
            border-left: 5px solid #2563eb;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e3a8a;
            line-height: 1.5;
        }

        .info-relawan i {
            font-size: 22px;
        }

        .table-box {
            margin-top: 25px;
        }

        .table-box table th:last-child,
        .table-box table td:last-child {
            text-align: left;
        }
    </style>
</head>

<body>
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
            <a href="dash3.php">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="data-anak.php" class="active">
                <i class="fa-solid fa-users"></i>
                Data Anak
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

            <h1>Data Anak</h1>

            <div class="info-relawan">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    Anda masuk sebagai <strong>Relawan</strong>. Halaman ini hanya dapat digunakan untuk melihat data anak.
                </div>
            </div>
            <div class="table-box">
                <h2>Daftar Data Anak</h2>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Anak</th>
                            <th>Usia</th>
                            <th>Jenjang Pendidikan</th>
                            <th>Area Binaan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($data_anak) > 0) : ?>
                            <?php while ($anak = mysqli_fetch_assoc($data_anak)) : ?>
                                <tr>
                                    <td><?= $anak["id_anak"]; ?></td>
                                    <td><?= htmlspecialchars($anak["nama_anak"]); ?></td>
                                    <td><?= $anak["usia"]; ?> tahun</td>
                                    <td><?= htmlspecialchars($anak["jenjang_pendidikan"]); ?></td>
                                    <td><?= htmlspecialchars($anak["area_binaan"]); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">
                                    Belum ada data anak.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            </div>

        </div>
    </div>
</div>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>