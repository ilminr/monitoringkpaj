<?php
include "../../config/koneksi.php";

/* =========================
   SIMPAN DATA ANAK
========================= */
if (isset($_POST["simpan"])) {
    $nama_anak = mysqli_real_escape_string($conn, $_POST["nama_anak"]);
    $usia = (int) $_POST["usia"];
    $jenjang_pendidikan = mysqli_real_escape_string($conn, $_POST["jenjang_pendidikan"]);
    $area_binaan = mysqli_real_escape_string($conn, $_POST["area_binaan"]);

    $query_simpan = "INSERT INTO anak 
        (nama_anak, usia, jenjang_pendidikan, area_binaan)
        VALUES 
        ('$nama_anak', '$usia', '$jenjang_pendidikan', '$area_binaan')";

    if (mysqli_query($conn, $query_simpan)) {
        header("Location: data-anak.php?pesan=berhasil");
        exit;
    } else {
        $pesan_error = "Data gagal disimpan: " . mysqli_error($conn);
    }
}

/* =========================
   HAPUS DATA ANAK
========================= */
if (isset($_GET["hapus"])) {
    $id_anak = (int) $_GET["hapus"];

    $query_hapus = "DELETE FROM anak WHERE id_anak = $id_anak";

    if (mysqli_query($conn, $query_hapus)) {
        header("Location: data-anak.php?pesan=dihapus");
        exit;
    } else {
        $pesan_error = "Data tidak dapat dihapus karena masih terhubung dengan data lain.";
    }
}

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
    <title>Data Anak</title>

    <link rel="stylesheet" href="../../assets/css/data-anak.css">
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
            <a href="data-anak.php" class="active">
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

<div class="main-content">
    <div class="container">
        <div class="data-box">

            <h1>Data Anak</h1>

            <div class="form-box">
                <h2>Input Data Anak</h2>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Nama Anak</label>
                        <input type="text" name="nama_anak" required>
                    </div>

                    <div class="form-group">
                        <label>Usia</label>
                        <input type="number" name="usia" min="1" max="25" required>
                    </div>

                    <div class="form-group">
                        <label>Jenjang Pendidikan</label>
                        <select name="jenjang_pendidikan" required>
                            <option value="">Pilih</option>
                            <option value="Belum Sekolah">Belum Sekolah</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA/SMK">SMA/SMK</option>
                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Area Binaan</label>
                        <textarea name="area_binaan" required></textarea>
                    </div>

                    <button type="submit" name="simpan" class="simpan-btn">
                        Simpan Data
                    </button>
                </form>
            </div>

            <div class="table-box">
    <h2>Daftar Data Anak</h2>

    <div class="table-responsive">

        <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Usia</th>
                            <th>Pendidikan</th>
                            <th>Area Binaan</th>
                            <th>Aksi</th>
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
                                    <td>
                                        <a href="edit-anak.php?id=<?= $anak["id_anak"]; ?>" class="edit-btn">
                                            Edit
                                        </a>

                                        <a href="data-anak.php?hapus=<?= $anak["id_anak"]; ?>"
                                           class="hapus-btn"
                                           onclick="return confirm('Yakin ingin menghapus data anak ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6">Belum ada data anak.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$judul_popup = "";
$isi_popup = "";
$tipe_popup = "";

if (isset($_GET["pesan"])) {
    if ($_GET["pesan"] === "berhasil") {
        $judul_popup = "Berhasil!";
        $isi_popup = "Data anak berhasil disimpan.";
        $tipe_popup = "sukses";
    } elseif ($_GET["pesan"] === "diubah") {
        $judul_popup = "Berhasil!";
        $isi_popup = "Data anak berhasil diubah.";
        $tipe_popup = "sukses";
    } elseif ($_GET["pesan"] === "dihapus") {
        $judul_popup = "Berhasil!";
        $isi_popup = "Data anak berhasil dihapus.";
        $tipe_popup = "sukses";
    }
}

if (isset($pesan_error)) {
    $judul_popup = "Gagal!";
    $isi_popup = $pesan_error;
    $tipe_popup = "gagal";
}
?>

<?php if ($judul_popup !== "") : ?>
    <style>
        .notifikasi-overlay {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            z-index: 99999 !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            background: rgba(0, 0, 0, 0.45) !important;
        }

        .notifikasi-box {
            width: 360px !important;
            max-width: calc(100% - 40px) !important;
            padding: 30px !important;
            text-align: center !important;
            border-radius: 18px !important;
            background: white !important;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25) !important;
            font-family: Arial, sans-serif !important;
        }

        .notifikasi-icon {
            width: 65px !important;
            height: 65px !important;
            margin: 0 auto 15px !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            border-radius: 50% !important;
            font-size: 30px !important;
            font-weight: bold !important;
        }

        .notifikasi-box.sukses .notifikasi-icon {
            color: #15803d !important;
            background: #dcfce7 !important;
        }

        .notifikasi-box.gagal .notifikasi-icon {
            color: #b91c1c !important;
            background: #fee2e2 !important;
        }

        .notifikasi-box h2 {
            margin: 0 0 10px !important;
            color: #1f2937 !important;
            font-size: 23px !important;
        }

        .notifikasi-box p {
            margin: 0 0 22px !important;
            color: #6b7280 !important;
            line-height: 1.5 !important;
        }

        .notifikasi-box button {
            width: 100% !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 12px !important;
            cursor: pointer !important;
            color: white !important;
            background: #2563eb !important;
            font-size: 14px !important;
            font-weight: bold !important;
        }
    </style>

    <div class="notifikasi-overlay" id="notifikasiPopup">
        <div class="notifikasi-box <?= $tipe_popup; ?>">
            <div class="notifikasi-icon">
                <?= $tipe_popup === "sukses" ? "✓" : "!" ?>
            </div>

            <h2><?= htmlspecialchars($judul_popup); ?></h2>
            <p><?= htmlspecialchars($isi_popup); ?></p>

            <button type="button" onclick="tutupNotifikasi()">
                OK, Mengerti
            </button>
        </div>
    </div>

    <script>
        function tutupNotifikasi() {
            document.getElementById("notifikasiPopup").remove();

            window.history.replaceState(
                {},
                document.title,
                "data-anak.php"
            );
        }
    </script>
<?php endif; ?>

<script src="../../assets/js/dashboard.js"></script>
</body>
</html>