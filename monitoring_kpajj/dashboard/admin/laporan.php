<?php
include "../../config/koneksi.php";

/* =========================
   FILTER
========================= */
$cari_nama = isset($_GET["nama_anak"]) ? mysqli_real_escape_string($conn, $_GET["nama_anak"]) : "";
$status_filter = isset($_GET["status"]) ? mysqli_real_escape_string($conn, $_GET["status"]) : "";
$id_pendamping_filter = isset($_GET["id_pendamping"]) ? (int) $_GET["id_pendamping"] : 0;
$tanggal_awal = isset($_GET["tanggal_awal"]) ? $_GET["tanggal_awal"] : "";
$tanggal_akhir = isset($_GET["tanggal_akhir"]) ? $_GET["tanggal_akhir"] : "";

/* =========================
   DATA PENDAMPING UNTUK FILTER
========================= */
$data_pendamping = mysqli_query($conn, "
    SELECT id_pendamping, nama_pendamping
    FROM pendamping
    ORDER BY nama_pendamping ASC
");

/* =========================
   AMBIL DATA LAPORAN
========================= */
$query_laporan = "
    SELECT 
        a.id_anak,
        a.nama_anak,
        a.usia,
        a.jenjang_pendidikan,
        a.area_binaan,

        p.nama_pendamping,

        MAX(m.tanggal_monitoring) AS monitoring_terakhir,

        (
            SELECT AVG(dm1.skor)
            FROM tb_monitoring m1
            JOIN tb_detail_monitoring dm1 
                ON m1.id_monitoring = dm1.id_monitoring
            WHERE m1.id_anak = a.id_anak
            AND m1.id_monitoring = (
                SELECT MIN(m2.id_monitoring)
                FROM tb_monitoring m2
                WHERE m2.id_anak = a.id_anak
            )
        ) AS skor_awal,

        (
            SELECT AVG(dm2.skor)
            FROM tb_monitoring m3
            JOIN tb_detail_monitoring dm2 
                ON m3.id_monitoring = dm2.id_monitoring
            WHERE m3.id_anak = a.id_anak
            AND m3.id_monitoring = (
                SELECT MAX(m4.id_monitoring)
                FROM tb_monitoring m4
                WHERE m4.id_anak = a.id_anak
            )
        ) AS skor_akhir

    FROM anak a

    LEFT JOIN tb_monitoring m 
        ON a.id_anak = m.id_anak

    LEFT JOIN pendamping p 
        ON m.id_pendamping = p.id_pendamping

    WHERE 1=1
";

/* Filter nama anak */
if ($cari_nama != "") {
    $query_laporan .= " AND a.nama_anak LIKE '%$cari_nama%'";
}

/* Filter pendamping */
if ($id_pendamping_filter > 0) {
    $query_laporan .= " AND m.id_pendamping = $id_pendamping_filter";
}

/* Filter tanggal awal */
if ($tanggal_awal != "") {
    $query_laporan .= " AND m.tanggal_monitoring >= '$tanggal_awal'";
}

/* Filter tanggal akhir */
if ($tanggal_akhir != "") {
    $query_laporan .= " AND m.tanggal_monitoring <= '$tanggal_akhir'";
}


$query_laporan .= "
    GROUP BY 
        a.id_anak,
        a.nama_anak,
        a.usia,
        a.jenjang_pendidikan,
        a.area_binaan,
        p.nama_pendamping
    ORDER BY a.nama_anak ASC
";

$data_laporan = mysqli_query($conn, $query_laporan);

/* =========================
   HITUNG STATISTIK
========================= */
$total_anak = 0;
$total_meningkat = 0;
$total_stabil = 0;
$total_menurun = 0;

$hasil_laporan = [];

while ($row = mysqli_fetch_assoc($data_laporan)) {

    $skor_awal = $row["skor_awal"] ?? 0;
    $skor_akhir = $row["skor_akhir"] ?? 0;

    if ($skor_awal == 0 || $skor_akhir == 0) {
        $status = "Belum Ada Data";
    } elseif ($skor_akhir > $skor_awal) {
        $status = "Meningkat";
        $total_meningkat++;
    } elseif ($skor_akhir < $skor_awal) {
        $status = "Menurun";
        $total_menurun++;
    } else {
        $status = "Stabil";
        $total_stabil++;
    }

    $row["status"] = $status;
    $hasil_laporan[] = $row;
    $total_anak++;
}

/* Filter status setelah perhitungan */
if ($status_filter != "") {
    $hasil_laporan = array_filter($hasil_laporan, function ($item) use ($status_filter) {
        return $item["status"] == $status_filter;
    });
}
/* =========================
   PAGINATION
========================= */

$limit = 10; // jumlah data per halaman

$halaman = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$total_data = count($hasil_laporan);

$total_halaman = ceil($total_data / $limit);

$offset = ($halaman - 1) * $limit;

/* Data yang ditampilkan pada halaman aktif */
$hasil_laporan = array_slice($hasil_laporan, $offset, $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualisasi Hasil Belajar</title>

    <link rel="stylesheet" href="../../assets/css/laporan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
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
<div class="container">

    <h1>Visualisasi Hasil Belajar Anak</h1>

    <p class="subtitle">
        Monitoring perkembangan hasil belajar anak berdasarkan indikator pembelajaran
    </p>

    <div class="statistik">

        <div class="stat-card">
            <h3>Total Anak</h3>
            <h2><?= $total_anak; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Meningkat</h3>
            <h2 class="green"><?= $total_meningkat; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Stabil</h3>
            <h2 class="orange"><?= $total_stabil; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Menurun</h3>
            <h2 class="red"><?= $total_menurun; ?></h2>
        </div>

    </div>

    <div class="filter-box">

        <h2>Filter Pencarian</h2>

        <form method="GET">

            <div class="filter-grid">

                <div>
                    <label>Nama Anak</label>
                    <input 
                        type="text" 
                        name="nama_anak"
                        placeholder="Cari nama anak"
                        value="<?= htmlspecialchars($cari_nama); ?>"
                    >
                </div>

                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="Meningkat" <?= $status_filter == "Meningkat" ? "selected" : ""; ?>>
                            Meningkat
                        </option>
                        <option value="Stabil" <?= $status_filter == "Stabil" ? "selected" : ""; ?>>
                            Stabil
                        </option>
                        <option value="Menurun" <?= $status_filter == "Menurun" ? "selected" : ""; ?>>
                            Menurun
                        </option>
                    </select>
                </div>

                <div>
                    <label>Pendamping</label>
                    <select name="id_pendamping">
                        <option value="">Semua Pendamping</option>

                        <?php while ($pendamping = mysqli_fetch_assoc($data_pendamping)) : ?>
                            <option 
                                value="<?= $pendamping["id_pendamping"]; ?>"
                                <?= $id_pendamping_filter == $pendamping["id_pendamping"] ? "selected" : ""; ?>
                            >
                                <?= htmlspecialchars($pendamping["nama_pendamping"]); ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

            </div>

            <div class="tanggal">

                <div>
                    <label>Tanggal Awal</label>
                    <input 
                        type="date" 
                        name="tanggal_awal"
                        value="<?= $tanggal_awal; ?>"
                    >
                </div>

                <div>
                    <label>Tanggal Akhir</label>
                    <input 
                        type="date" 
                        name="tanggal_akhir"
                        value="<?= $tanggal_akhir; ?>"
                    >
                </div>

            </div>

            <button type="submit" class="btn-cari">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari Data
            </button>

        </form>

    </div>
<div class="table-box">

    <h2>Daftar Perkembangan Anak</h2>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anak</th>
                    <th>Pendidikan</th>
                    <th>Pendamping</th>
                    <th>Monitoring Terakhir</th>
                    <th>Skor Awal</th>
                    <th>Skor Terakhir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($hasil_laporan) > 0) : ?>

                    <?php $no = $offset + 1; ?>

                    <?php foreach ($hasil_laporan as $laporan) : ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td><?= htmlspecialchars($laporan["nama_anak"]); ?></td>

                            <td><?= htmlspecialchars($laporan["jenjang_pendidikan"]); ?></td>

                            <td>
                                <?= $laporan["nama_pendamping"] 
                                    ? htmlspecialchars($laporan["nama_pendamping"]) 
                                    : "-"; 
                                ?>
                            </td>

                            <td>
                                <?= $laporan["monitoring_terakhir"] 
                                    ? date("d F Y", strtotime($laporan["monitoring_terakhir"])) 
                                    : "-"; 
                                ?>
                            </td>

                            <td>
                                <?= $laporan["skor_awal"] 
                                    ? number_format($laporan["skor_awal"], 1) 
                                    : "-"; 
                                ?>
                            </td>

                            <td>
                                <?= $laporan["skor_akhir"] 
                                    ? number_format($laporan["skor_akhir"], 1) 
                                    : "-"; 
                                ?>
                            </td>

                            <td>

                                <?php if ($laporan["status"] == "Meningkat") : ?>
                                    <span class="status-naik">🟢 Meningkat</span>

                                <?php elseif ($laporan["status"] == "Menurun") : ?>
                                    <span class="status-turun">🔴 Menurun</span>

                                <?php elseif ($laporan["status"] == "Stabil") : ?>
                                    <span class="status-stabil">🟡 Stabil</span>

                                <?php else : ?>
                                    <span>⚪ Belum Ada Data</span>
                                <?php endif; ?>

                            </td>

                            <td>
                                <a href="detail-laporan.php?id=<?= $laporan["id_anak"]; ?>">
                                    <button class="detail-btn">
                                        Detail
                                    </button>
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="9">
                            Data perkembangan anak belum tersedia.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
        <div class="pagination">

<?php if ($halaman > 1): ?>
    <a class="page-btn"
       href="?<?= http_build_query(array_merge($_GET, ['halaman' => $halaman - 1])) ?>">
        &laquo; Sebelumnya
    </a>
<?php endif; ?>

<?php
$awal = max(1, $halaman - 1);
$akhir = min($total_halaman, $halaman + 2);

for ($i = $awal; $i <= $akhir; $i++):
?>

    <a
        href="?<?= http_build_query(array_merge($_GET, ['halaman' => $i])) ?>"
        class="<?= $i == $halaman ? 'active-page' : '' ?>">

        <?= $i ?>

    </a>

<?php endfor; ?>

<?php if ($halaman < $total_halaman): ?>
    <a class="page-btn"
       href="?<?= http_build_query(array_merge($_GET, ['halaman' => $halaman + 1])) ?>">
        Selanjutnya &raquo;
    </a>
<?php endif; ?>

</div>
</div>
    </div>

</div>
</div>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>