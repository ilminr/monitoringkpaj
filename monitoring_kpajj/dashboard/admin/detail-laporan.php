<?php
include "../../config/koneksi.php";

if (!isset($_GET["id"]) || $_GET["id"] == "") {
    header("Location: laporan.php");
    exit;
}

$id_anak = (int) $_GET["id"];

/* =========================
   DATA ANAK
========================= */
$query_anak = mysqli_query($conn, "
    SELECT *
    FROM anak
    WHERE id_anak = $id_anak
");

$anak = mysqli_fetch_assoc($query_anak);

if (!$anak) {
    header("Location: laporan.php");
    exit;
}

/* =========================
   RINGKASAN MONITORING
========================= */
$query_ringkasan = mysqli_query($conn, "
    SELECT
        COUNT(dm.id_detail_monitoring) AS total_penilaian,
        ROUND(AVG(dm.skor), 1) AS rata_rata,
        MAX(dm.skor) AS skor_tertinggi,
        MIN(dm.skor) AS skor_terendah,
        COUNT(DISTINCT m.id_monitoring) AS total_sesi,
        MIN(m.tanggal_monitoring) AS tanggal_awal,
        MAX(m.tanggal_monitoring) AS tanggal_akhir
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    WHERE m.id_anak = $id_anak
");

$ringkasan = mysqli_fetch_assoc($query_ringkasan);

$total_penilaian = (int) ($ringkasan["total_penilaian"] ?? 0);
$rata_rata = (float) ($ringkasan["rata_rata"] ?? 0);
$skor_tertinggi = (int) ($ringkasan["skor_tertinggi"] ?? 0);
$skor_terendah = (int) ($ringkasan["skor_terendah"] ?? 0);
$total_sesi = (int) ($ringkasan["total_sesi"] ?? 0);

/* =========================
   DATA GRAFIK PER PERIODE
========================= */
$data_grafik = [];

$query_grafik = mysqli_query($conn, "
    SELECT
        m.tanggal_monitoring,
        ROUND(AVG(dm.skor), 2) AS rata_skor
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    WHERE m.id_anak = $id_anak
    GROUP BY m.tanggal_monitoring
    ORDER BY m.tanggal_monitoring ASC
");

if ($query_grafik) {
    while ($grafik = mysqli_fetch_assoc($query_grafik)) {
        $data_grafik[] = $grafik;
    }
}

/* =========================
   ANALISIS PERKEMBANGAN
========================= */
$skor_awal = 0;
$skor_akhir = 0;
$selisih_perkembangan = 0;
$status = "Belum Ada Data";

if (count($data_grafik) >= 2) {
    $skor_awal = (float) $data_grafik[0]["rata_skor"];
    $skor_akhir = (float) $data_grafik[count($data_grafik) - 1]["rata_skor"];
    $selisih_perkembangan = $skor_akhir - $skor_awal;

    if ($selisih_perkembangan > 0) {
        $status = "Meningkat";
    } elseif ($selisih_perkembangan == 0) {
        $status = "Stabil";
    } else {
        $status = "Menurun";
    }

} elseif (count($data_grafik) == 1) {
    $skor_awal = (float) $data_grafik[0]["rata_skor"];
    $skor_akhir = $skor_awal;
    $status = "Belum Cukup Data";
}

/* =========================
   DATA RATA-RATA PER MODUL
========================= */
$query_modul = mysqli_query($conn, "
    SELECT
        md.nama_modul,
        ROUND(AVG(dm.skor), 1) AS rata_modul,
        COUNT(dm.id_detail_monitoring) AS jumlah_penilaian
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    JOIN tb_indikator i
        ON dm.id_indikator = i.id_indikator
    JOIN tb_modul md
        ON i.id_modul = md.id_modul
    WHERE m.id_anak = $id_anak
    GROUP BY md.id_modul, md.nama_modul
    ORDER BY md.nama_modul ASC
");

/* =========================
   PAGINATION RIWAYAT
========================= */
$batas_data = 10;

$halaman = isset($_GET["halaman"]) ? (int) $_GET["halaman"] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

/* Hitung seluruh data riwayat */
$query_total_riwayat = mysqli_query($conn, "
    SELECT COUNT(dm.id_detail_monitoring) AS total_data
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    WHERE m.id_anak = $id_anak
");

$data_total_riwayat = mysqli_fetch_assoc($query_total_riwayat);
$total_riwayat = (int) ($data_total_riwayat["total_data"] ?? 0);

$total_halaman = ceil($total_riwayat / $batas_data);

if ($total_halaman < 1) {
    $total_halaman = 1;
}

if ($halaman > $total_halaman) {
    $halaman = $total_halaman;
}

$mulai_data = ($halaman - 1) * $batas_data;

/* Ambil riwayat berdasarkan halaman */
$query_riwayat = mysqli_query($conn, "
    SELECT
        m.tanggal_monitoring,
        p.nama_pendamping,
        md.nama_modul,
        i.nama_indikator,
        dm.skor,
        dm.catatan
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    JOIN pendamping p
        ON m.id_pendamping = p.id_pendamping
    JOIN tb_indikator i
        ON dm.id_indikator = i.id_indikator
    JOIN tb_modul md
        ON i.id_modul = md.id_modul
    WHERE m.id_anak = $id_anak
    ORDER BY m.tanggal_monitoring DESC, dm.id_detail_monitoring DESC
    LIMIT $mulai_data, $batas_data
");

/* =========================
   DATA PENDAMPING TERAKHIR
========================= */
$query_pendamping = mysqli_query($conn, "
    SELECT p.nama_pendamping
    FROM tb_monitoring m
    JOIN pendamping p
        ON m.id_pendamping = p.id_pendamping
    WHERE m.id_anak = $id_anak
    ORDER BY m.tanggal_monitoring DESC
    LIMIT 1
");

$pendamping_terakhir = $query_pendamping
    ? mysqli_fetch_assoc($query_pendamping)
    : null;

$nama_pendamping = $pendamping_terakhir["nama_pendamping"] ?? "-";

/* =========================
   KESIMPULAN OTOMATIS
========================= */
if ($total_penilaian == 0) {
    $kesimpulan = "Belum terdapat data monitoring untuk anak ini.";

} elseif (count($data_grafik) < 2) {
    $kesimpulan = "Data monitoring belum cukup untuk melakukan analisis perkembangan. Minimal diperlukan dua periode monitoring agar skor periode awal dan skor periode akhir dapat dibandingkan.";

} else {
    $nilai_awal = number_format($skor_awal, 2, ",", ".");
    $nilai_akhir = number_format($skor_akhir, 2, ",", ".");
    $nilai_delta = number_format($selisih_perkembangan, 2, ",", ".");

    if ($status == "Meningkat") {
        $kesimpulan = "Berdasarkan analisis deskriptif kuantitatif, rata-rata skor periode awal adalah $nilai_awal dan rata-rata skor periode akhir adalah $nilai_akhir. Nilai perubahan perkembangan (Δ) = $nilai_akhir − $nilai_awal = $nilai_delta. Karena Δ > 0, hasil belajar anak menunjukkan peningkatan.";

    } elseif ($status == "Menurun") {
        $kesimpulan = "Berdasarkan analisis deskriptif kuantitatif, rata-rata skor periode awal adalah $nilai_awal dan rata-rata skor periode akhir adalah $nilai_akhir. Nilai perubahan perkembangan (Δ) = $nilai_akhir − $nilai_awal = $nilai_delta. Karena Δ < 0, hasil belajar anak menunjukkan penurunan. Pendamping dapat memberikan perhatian lebih pada indikator dengan skor rendah.";

    } else {
        $kesimpulan = "Berdasarkan analisis deskriptif kuantitatif, rata-rata skor periode awal adalah $nilai_awal dan rata-rata skor periode akhir adalah $nilai_akhir. Nilai perubahan perkembangan (Δ) = $nilai_akhir − $nilai_awal = 0,00. Karena Δ = 0, perkembangan hasil belajar anak berada pada kondisi stabil.";
    }
}

/* =========================
   DATA UNTUK CHART.JS
========================= */
$label_grafik = [];
$nilai_grafik = [];

foreach ($data_grafik as $item) {
    $label_grafik[] = date("d M Y", strtotime($item["tanggal_monitoring"]));
    $nilai_grafik[] = (float) $item["rata_skor"];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Perkembangan Anak</title>

    <link rel="stylesheet" href="../../assets/css/detail-laporan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="overlay"></div>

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
            <a href="laporan.php" class="active">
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

    <a href="laporan.php" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Laporan
    </a>

    <h1>Detail Perkembangan Anak</h1>
    <p class="subtitle">Analisis perkembangan hasil belajar berdasarkan data monitoring</p>

    <div class="profile-box">
        <div class="profile-left">
            <div class="avatar">
                <i class="fa-solid fa-child-reaching"></i>
            </div>

            <div>
                <h2><?= htmlspecialchars($anak["nama_anak"]); ?></h2>
                <p>
                    <i class="fa-solid fa-graduation-cap"></i>
                    <?= htmlspecialchars($anak["jenjang_pendidikan"]); ?>
                </p>
                <p>
                    <i class="fa-solid fa-cake-candles"></i>
                    <?= htmlspecialchars($anak["usia"]); ?> Tahun
                </p>
                <p>
                    <i class="fa-solid fa-location-dot"></i>
                    <?= htmlspecialchars($anak["area_binaan"]); ?>
                </p>
            </div>
        </div>

        <div class="profile-right">
            <p>
                <i class="fa-solid fa-calendar-days"></i>
                <b>Data Monitoring</b>
            </p>

            <span>
                <?= !empty($ringkasan["tanggal_awal"]) ? date("d M Y", strtotime($ringkasan["tanggal_awal"])) : "-"; ?>
                -
                <?= !empty($ringkasan["tanggal_akhir"]) ? date("d M Y", strtotime($ringkasan["tanggal_akhir"])) : "-"; ?>
            </span>

            <p class="sesi">(<?= $total_sesi; ?> sesi monitoring)</p>

            <hr>

            <p>
                <i class="fa-solid fa-user"></i>
                <b>Pendamping</b>
            </p>

            <span><?= htmlspecialchars($nama_pendamping); ?></span>
        </div>
    </div>

    <div class="statistik">

    <!-- Rata-rata -->
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-arrow-trend-up"></i>
        </div>

        <div>
            <p>Rata-rata Skor Keseluruhan</p>
            <h2><?= $rata_rata; ?></h2>
            <span>Skala 1 - 5</span>
        </div>
    </div>

    <!-- Total -->
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>

        <div>
            <p>Total Penilaian</p>
            <h2><?= $total_penilaian; ?></h2>
            <span>Data indikator</span>
        </div>
    </div>

    <!-- Tertinggi -->
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fa-solid fa-arrow-up"></i>
        </div>

        <div>
            <p>Skor Tertinggi</p>
            <h2><?= $skor_tertinggi; ?></h2>
            <span>Skala 1 - 5</span>
        </div>
    </div>

    <!-- Terendah -->
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fa-solid fa-arrow-down"></i>
        </div>

        <div>
            <p>Skor Terendah</p>
            <h2><?= $skor_terendah; ?></h2>
            <span>Skala 1 - 5</span>
        </div>
    </div>

    <!-- Status -->
    <div class="stat-card">
        <div class="stat-icon teal">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <div>
            <p>Status Perkembangan</p>
            <h2 class="status-text <?= strtolower($status); ?>">
                <?= htmlspecialchars($status); ?>
            </h2>
            <span>Berdasarkan monitoring</span>
        </div>
    </div>

    <!-- Delta -->
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fa-solid fa-chart-simple"></i>
        </div>

        <div>
            <p>Nilai Perubahan (Δ)</p>

            <h2>
                <?= count($data_grafik) >= 2
                    ? number_format($selisih_perkembangan,2,",",".")
                    : "-"; ?>
            </h2>

            <span>Skor akhir − skor awal</span>
        </div>
    </div>

</div>

 <div class="analysis-section">

    <div class="chart-box">

        <h2>Grafik Perkembangan Anak</h2>

        <p>Rata-rata skor pada setiap sesi monitoring</p>

        <div class="chart-wrapper">
            <canvas id="grafikPerkembangan"></canvas>
        </div>

    </div>

    <div class="modul-box">

        <h2>Rata-rata Skor per Modul</h2>

        <div class="table-responsive">

            <table>

                <thead>
                    <tr>
                        <th>Modul</th>
                        <th>Rata-rata Skor</th>
                        <th>Jumlah Penilaian</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($query_modul && mysqli_num_rows($query_modul) > 0) : ?>

                        <?php while ($modul = mysqli_fetch_assoc($query_modul)) : ?>

                        <tr>

                            <td><?= htmlspecialchars($modul["nama_modul"]); ?></td>

                            <td class="nilai-modul">
                                <?= $modul["rata_modul"]; ?>
                            </td>

                            <td>
                                <?= $modul["jumlah_penilaian"]; ?>
                            </td>

                        </tr>

                        <?php endwhile; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="3">
                                Belum ada data penilaian modul.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <tr class="total-row">

                        <td>Rata-rata Total</td>

                        <td><?= $rata_rata; ?></td>

                        <td><?= $total_penilaian; ?></td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

    <div class="kesimpulan-box">
        <div class="kesimpulan-icon">
            <i class="fa-solid fa-arrow-trend-up"></i>
        </div>

        <div class="kesimpulan-text">
            <h2>Kesimpulan Analisis</h2>
            <p><?= htmlspecialchars($kesimpulan); ?></p>
        </div>

        <div class="status-box">
            <p>Status Perkembangan</p>
            <h2><?= htmlspecialchars($status); ?></h2>
            <span>Perkembangan berdasarkan hasil monitoring</span>
        </div>
    </div>

    <div class="riwayat-box">
        <h2>Riwayat Monitoring</h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Monitoring</th>
                        <th>Pendamping</th>
                        <th>Modul</th>
                        <th>Indikator</th>
                        <th>Skor</th>
                        <th>Catatan Perkembangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = $mulai_data + 1; ?>

                    <?php if ($query_riwayat && mysqli_num_rows($query_riwayat) > 0) : ?>
                        <?php while ($riwayat = mysqli_fetch_assoc($query_riwayat)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= date("d M Y", strtotime($riwayat["tanggal_monitoring"])); ?></td>
                                <td><?= htmlspecialchars($riwayat["nama_pendamping"]); ?></td>
                                <td><?= htmlspecialchars($riwayat["nama_modul"]); ?></td>
                                <td><?= htmlspecialchars($riwayat["nama_indikator"]); ?></td>
                                <td>
                                    <span class="skor skor-<?= (int) $riwayat["skor"]; ?>">
                                        <?= (int) $riwayat["skor"]; ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($riwayat["catatan"]); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7">Belum ada riwayat monitoring.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PAGINATION: tampil sebelum tombol cetak laporan -->
    <div class="pagination-wrapper">

        <a href="detail-laporan.php?id=<?= $id_anak; ?>&halaman=<?= max(1, $halaman - 1); ?>"
           class="pagination-btn <?= $halaman <= 1 ? "disabled" : ""; ?>">
            <i class="fa-solid fa-chevron-left"></i>
            Sebelumnya
        </a>

        <div class="pagination-number">
            <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                <a href="detail-laporan.php?id=<?= $id_anak; ?>&halaman=<?= $i; ?>"
                   class="<?= $i == $halaman ? "active" : ""; ?>">
                    <?= $i; ?>
                </a>
            <?php endfor; ?>
        </div>

        <a href="detail-laporan.php?id=<?= $id_anak; ?>&halaman=<?= min($total_halaman, $halaman + 1); ?>"
           class="pagination-btn <?= $halaman >= $total_halaman ? "disabled" : ""; ?>">
            Selanjutnya
            <i class="fa-solid fa-chevron-right"></i>
        </a>

    </div>

    <div class="cetak-laporan-wrapper">
        <a href="cetak-laporan.php?id=<?= $id_anak; ?>"
           target="_blank"
           class="btn-cetak">
            <i class="fa-solid fa-print"></i>
            Cetak Laporan PDF
        </a>
    </div>

</div>

<script>
const labels = <?= json_encode($label_grafik); ?>;
const dataSkor = <?= json_encode($nilai_grafik); ?>;

const ctx = document.getElementById("grafikPerkembangan");

new Chart(ctx, {
    type: "line",
    data: {
        labels: labels,
        datasets: [{
            label: "Rata-rata Skor",
            data: dataSkor,
            borderColor: "#2563eb",
            backgroundColor: "rgba(37, 99, 235, 0.12)",
            borderWidth: 3,
            fill: true,
            tension: 0.35,
            pointBackgroundColor: "#2563eb",
            pointBorderColor: "#ffffff",
            pointBorderWidth: 2,
            pointRadius: 5
        }]
    },
  options: {
    responsive: true,
    maintainAspectRatio: false,

    plugins: {
        legend: {
            display: false
        }
    },

    scales: {
        y: {
            beginAtZero: true,
            max: 5,
            ticks: {
                stepSize: 1
            },
            title: {
                display: true,
                text: "Rata-rata Skor"
            }
        },
        x: {
            title: {
                display: true,
                text: "Tanggal Monitoring"
            }
        }
    }
}
});
</script>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>