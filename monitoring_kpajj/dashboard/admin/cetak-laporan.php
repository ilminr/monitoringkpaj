<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: laporan.php");
    exit;
}

$id_anak = (int) $_GET["id"];

/* DATA ANAK */
$query_anak = mysqli_query($conn, "
    SELECT 
        id_anak,
        nama_anak,
        usia,
        jenjang_pendidikan,
        area_binaan
    FROM anak
    WHERE id_anak = '$id_anak'
");

$anak = mysqli_fetch_assoc($query_anak);

if (!$anak) {
    echo "Data anak tidak ditemukan.";
    exit;
}

/* RINGKASAN NILAI */
$query_ringkasan = mysqli_query($conn, "
    SELECT
        COUNT(dm.id_detail_monitoring) AS total_penilaian,
        COUNT(DISTINCT m.id_monitoring) AS total_sesi,
        ROUND(AVG(dm.skor), 2) AS rata_rata,
        MAX(dm.skor) AS skor_tertinggi,
        MIN(dm.skor) AS skor_terendah,
        MIN(m.tanggal_monitoring) AS tanggal_awal,
        MAX(m.tanggal_monitoring) AS tanggal_akhir
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    WHERE m.id_anak = '$id_anak'
");

$ringkasan = mysqli_fetch_assoc($query_ringkasan);

$total_penilaian = $ringkasan["total_penilaian"] ?? 0;
$total_sesi = $ringkasan["total_sesi"] ?? 0;
$rata_rata = $ringkasan["rata_rata"] ?? 0;
$skor_tertinggi = $ringkasan["skor_tertinggi"] ?? 0;
$skor_terendah = $ringkasan["skor_terendah"] ?? 0;

/* DATA GRAFIK / ANALISIS PERKEMBANGAN */
$data_periode = [];

$query_periode = mysqli_query($conn, "
    SELECT
        m.tanggal_monitoring,
        ROUND(AVG(dm.skor), 2) AS rata_skor
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    WHERE m.id_anak = '$id_anak'
    GROUP BY m.tanggal_monitoring
    ORDER BY m.tanggal_monitoring ASC
");

while ($periode = mysqli_fetch_assoc($query_periode)) {
    $data_periode[] = $periode;
}

$skor_awal = 0;
$skor_akhir = 0;
$delta = 0;
$status = "Belum Cukup Data";

if (count($data_periode) >= 2) {
    $skor_awal = (float) $data_periode[0]["rata_skor"];
    $skor_akhir = (float) $data_periode[count($data_periode) - 1]["rata_skor"];
    $delta = $skor_akhir - $skor_awal;

    if ($delta > 0) {
        $status = "Meningkat";
    } elseif ($delta < 0) {
        $status = "Menurun";
    } else {
        $status = "Stabil";
    }
}

/* RATA-RATA PER MODUL */
$query_modul = mysqli_query($conn, "
    SELECT
        md.nama_modul,
        ROUND(AVG(dm.skor), 2) AS rata_modul
    FROM tb_monitoring m
    JOIN tb_detail_monitoring dm
        ON m.id_monitoring = dm.id_monitoring
    JOIN tb_indikator i
        ON dm.id_indikator = i.id_indikator
    JOIN tb_modul md
        ON i.id_modul = md.id_modul
    WHERE m.id_anak = '$id_anak'
    GROUP BY md.id_modul, md.nama_modul
    ORDER BY md.nama_modul ASC
");

/* RIWAYAT MONITORING */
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
    WHERE m.id_anak = '$id_anak'
    ORDER BY m.tanggal_monitoring DESC, dm.id_detail_monitoring DESC
");

if ($total_penilaian == 0) {
    $kesimpulan = "Belum terdapat data monitoring untuk anak ini.";
} elseif (count($data_periode) < 2) {
    $kesimpulan = "Data monitoring belum cukup untuk dianalisis. Minimal diperlukan dua periode monitoring.";
} else {
    $kesimpulan = "Berdasarkan analisis deskriptif kuantitatif, skor rata-rata periode awal adalah "
        . number_format($skor_awal, 2, ",", ".")
        . " dan skor rata-rata periode akhir adalah "
        . number_format($skor_akhir, 2, ",", ".")
        . ". Nilai perubahan perkembangan (Δ) = "
        . number_format($delta, 2, ",", ".")
        . ". Status perkembangan hasil belajar anak adalah "
        . strtolower($status)
        . ".";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perkembangan <?= htmlspecialchars($anak["nama_anak"]); ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 35px;
            font-size: 13px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #1e3a8a;
            font-size: 24px;
        }

        .header p {
            margin: 7px 0 0;
            color: #555;
        }

        h2 {
            color: #1e3a8a;
            font-size: 17px;
            margin-top: 28px;
            border-left: 5px solid #1e3a8a;
            padding-left: 10px;
        }

        .info-table,
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .info-table td {
            padding: 8px;
            border: 1px solid #d1d5db;
        }

        .info-table td:first-child {
            width: 30%;
            font-weight: bold;
            background: #f3f6ff;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        .data-table th {
            background: #1e3a8a;
            color: white;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 12px;
        }

        .summary-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }

        .summary-box h3 {
            font-size: 12px;
            margin: 0 0 7px;
            color: #64748b;
        }

        .summary-box p {
            margin: 0;
            font-size: 19px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .kesimpulan {
            background: #f3f6ff;
            border-left: 5px solid #1e3a8a;
            padding: 15px;
            line-height: 1.7;
            margin-top: 12px;
        }

        .status {
            font-weight: bold;
            color: #1e3a8a;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            line-height: 1.7;
        }

        .print-btn {
            position: fixed;
            right: 25px;
            bottom: 25px;
            background: #1e3a8a;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 14px;
        }

        @media print {
            .print-btn {
                display: none;
            }

            body {
                margin: 20px;
            }
        }
    </style>
</head>

<body>

<button class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>

<div class="header">
    <h1>LAPORAN PERKEMBANGAN HASIL BELAJAR ANAK</h1>
    <p>Sistem Informasi Perkembangan Hasil Belajar Anak Jalanan (SIPHA)</p>
</div>

<h2>Identitas Anak</h2>

<table class="info-table">
    <tr>
        <td>Nama Anak</td>
        <td><?= htmlspecialchars($anak["nama_anak"]); ?></td>
    </tr>
    <tr>
        <td>Usia</td>
        <td><?= htmlspecialchars($anak["usia"]); ?> tahun</td>
    </tr>
    <tr>
        <td>Jenjang Pendidikan</td>
        <td><?= htmlspecialchars($anak["jenjang_pendidikan"]); ?></td>
    </tr>
    <tr>
        <td>Area Binaan</td>
        <td><?= htmlspecialchars($anak["area_binaan"]); ?></td>
    </tr>
</table>

<h2>Ringkasan Hasil Monitoring</h2>

<div class="summary">
    <div class="summary-box">
        <h3>Total Sesi Monitoring</h3>
        <p><?= $total_sesi; ?></p>
    </div>

    <div class="summary-box">
        <h3>Total Penilaian</h3>
        <p><?= $total_penilaian; ?></p>
    </div>

    <div class="summary-box">
        <h3>Rata-rata Skor</h3>
        <p><?= number_format((float)$rata_rata, 2, ",", "."); ?></p>
    </div>

    <div class="summary-box">
        <h3>Skor Tertinggi</h3>
        <p><?= $skor_tertinggi; ?></p>
    </div>

    <div class="summary-box">
        <h3>Skor Terendah</h3>
        <p><?= $skor_terendah; ?></p>
    </div>

    <div class="summary-box">
        <h3>Status Perkembangan</h3>
        <p class="status"><?= $status; ?></p>
    </div>
</div>

<h2>Rata-rata Skor per Modul</h2>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Modul</th>
            <th>Rata-rata Skor</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php while ($modul = mysqli_fetch_assoc($query_modul)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($modul["nama_modul"]); ?></td>
                <td><?= number_format((float)$modul["rata_modul"], 2, ",", "."); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h2>Analisis Perkembangan</h2>

<div class="kesimpulan">
    <strong>Skor Periode Awal:</strong> <?= number_format($skor_awal, 2, ",", "."); ?><br>
    <strong>Skor Periode Akhir:</strong> <?= number_format($skor_akhir, 2, ",", "."); ?><br>
    <strong>Nilai Perubahan (Δ):</strong> <?= number_format($delta, 2, ",", "."); ?><br>
    <strong>Status:</strong> <?= $status; ?><br><br>

    <?= htmlspecialchars($kesimpulan); ?>
</div>

<h2>Riwayat Monitoring</h2>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Pendamping</th>
            <th>Modul</th>
            <th>Indikator</th>
            <th>Skor</th>
            <th>Catatan</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php while ($riwayat = mysqli_fetch_assoc($query_riwayat)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= date("d-m-Y", strtotime($riwayat["tanggal_monitoring"])); ?></td>
                <td><?= htmlspecialchars($riwayat["nama_pendamping"]); ?></td>
                <td><?= htmlspecialchars($riwayat["nama_modul"]); ?></td>
                <td><?= htmlspecialchars($riwayat["nama_indikator"]); ?></td>
                <td><?= htmlspecialchars($riwayat["skor"]); ?></td>
                <td><?= htmlspecialchars($riwayat["catatan"] ?? "-"); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div class="footer">
    <p>Dicetak pada: <?= date("d F Y"); ?></p>
    <br><br><br>
    <p>______________________________</p>
    <p>Pendamping / Pengelola</p>
</div>

</body>
</html>