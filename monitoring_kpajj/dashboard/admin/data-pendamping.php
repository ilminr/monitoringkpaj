<?php
session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../../login.php");
    exit;
}

/* =========================
   SIMPAN DATA PENDAMPING
========================= */
if (isset($_POST["simpan"])) {

    $nama_pendamping = mysqli_real_escape_string($conn, $_POST["nama_pendamping"]);
    $no_hp = mysqli_real_escape_string($conn, $_POST["no_hp"]);

    $query_simpan = mysqli_query($conn, "
        INSERT INTO pendamping (nama_pendamping, no_hp)
        VALUES ('$nama_pendamping', '$no_hp')
    ");

    if ($query_simpan) {
        header("Location: data-pendamping.php?pesan=berhasil");
        exit;
    } else {
        $pesan_error = "Data pendamping gagal disimpan: " . mysqli_error($conn);
    }
}

/* =========================
   HAPUS DATA PENDAMPING
========================= */
if (isset($_GET["hapus"])) {

    $id_pendamping = (int) $_GET["hapus"];

    $cek_monitoring = mysqli_query($conn, "
        SELECT id_monitoring
        FROM tb_monitoring
        WHERE id_pendamping = '$id_pendamping'
    ");

    if (mysqli_num_rows($cek_monitoring) > 0) {
        $pesan_error = "Data pendamping tidak dapat dihapus karena sudah digunakan pada data monitoring.";
    } else {

        $query_hapus = mysqli_query($conn, "
            DELETE FROM pendamping
            WHERE id_pendamping = '$id_pendamping'
        ");

        if ($query_hapus) {
            header("Location: data-pendamping.php?pesan=dihapus");
            exit;
        } else {
            $pesan_error = "Data pendamping gagal dihapus.";
        }
    }
}

/* =========================
   AMBIL DATA PENDAMPING
========================= */
$data_pendamping = mysqli_query($conn, "
    SELECT id_pendamping, nama_pendamping, no_hp
    FROM pendamping
    ORDER BY id_pendamping ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendamping - SIPHA</title>

    <link rel="stylesheet" href="../../assets/css/data-anak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">

    <style>
        .popup-notifikasi {
            position: fixed;
            top: 25px;
            right: 25px;
            min-width: 320px;
            padding: 18px 20px;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            z-index: 9999;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: muncul 0.4s ease;
        }

        .popup-berhasil {
            background: linear-gradient(135deg, #16a34a, #22c55e);
        }

        .popup-gagal {
            background: linear-gradient(135deg, #dc2626, #ef4444);
        }

        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>

<body>

<?php if (isset($_GET["pesan"]) && $_GET["pesan"] == "berhasil") : ?>
    <div class="popup-notifikasi popup-berhasil" id="notifikasi">
        <i class="fa-solid fa-circle-check"></i>
        Data pendamping berhasil disimpan.
    </div>
<?php endif; ?>

<?php if (isset($_GET["pesan"]) && $_GET["pesan"] == "diubah") : ?>
    <div class="popup-notifikasi popup-berhasil" id="notifikasi">
        <i class="fa-solid fa-pen-to-square"></i>
        Data pendamping berhasil diubah.
    </div>
<?php endif; ?>

<?php if (isset($_GET["pesan"]) && $_GET["pesan"] == "dihapus") : ?>
    <div class="popup-notifikasi popup-berhasil" id="notifikasi">
        <i class="fa-solid fa-trash"></i>
        Data pendamping berhasil dihapus.
    </div>
<?php endif; ?>

<?php if (isset($pesan_error)) : ?>
    <div class="popup-notifikasi popup-gagal" id="notifikasi">
        <i class="fa-solid fa-circle-exclamation"></i>
        <?= htmlspecialchars($pesan_error); ?>
    </div>
<?php endif; ?>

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

            <h1>Data Pendamping</h1>

            <div class="form-box">
                <h2>Input Data Pendamping</h2>

                <form method="POST">

                    <div class="form-group">
                        <label>Nama Pendamping</label>
                        <input type="text" name="nama_pendamping" required>
                    </div>

                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" placeholder="Contoh: 081234567890" required>
                    </div>

                    <button type="submit" name="simpan" class="simpan-btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Data
                    </button>

                </form>
            </div>

            <div class="table-box">
                <h2>Daftar Data Pendamping</h2>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pendamping</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($data_pendamping) > 0) : ?>
                            <?php while ($pendamping = mysqli_fetch_assoc($data_pendamping)) : ?>
                                <tr>
                                    <td><?= $pendamping["id_pendamping"]; ?></td>
                                    <td><?= htmlspecialchars($pendamping["nama_pendamping"]); ?></td>
                                    <td><?= htmlspecialchars($pendamping["no_hp"]); ?></td>
                                    <td>
                                        <a href="edit-pendamping.php?id=<?= $pendamping["id_pendamping"]; ?>" class="edit-btn">
                                            Edit
                                        </a>

                                        <a href="data-pendamping.php?hapus=<?= $pendamping["id_pendamping"]; ?>"
                                           class="hapus-btn"
                                           onclick="return confirm('Yakin ingin menghapus data pendamping ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    Belum ada data pendamping.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    const notifikasi = document.getElementById("notifikasi");

    if (notifikasi) {
        setTimeout(function () {
            notifikasi.style.opacity = "0";
            notifikasi.style.transform = "translateX(100px)";

            setTimeout(function () {
                notifikasi.remove();
            }, 400);

        }, 3500);
    }
</script>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>