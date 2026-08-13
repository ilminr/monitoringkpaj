<?php
include "../../config/koneksi.php";

if (!isset($_GET["id"])) {
    header("Location: data-anak.php");
    exit;
}

$id_anak = (int) $_GET["id"];

/* Ambil data anak berdasarkan ID */
$query = mysqli_query($conn, "SELECT * FROM anak WHERE id_anak = $id_anak");
$anak = mysqli_fetch_assoc($query);

if (!$anak) {
    header("Location: data-anak.php");
    exit;
}

/* Proses update data */
if (isset($_POST["update"])) {
    $nama_anak = mysqli_real_escape_string($conn, $_POST["nama_anak"]);
    $usia = (int) $_POST["usia"];
    $jenjang_pendidikan = mysqli_real_escape_string($conn, $_POST["jenjang_pendidikan"]);
    $area_binaan = mysqli_real_escape_string($conn, $_POST["area_binaan"]);

    $sql_update = "
        UPDATE anak SET
            nama_anak = '$nama_anak',
            usia = $usia,
            jenjang_pendidikan = '$jenjang_pendidikan',
            area_binaan = '$area_binaan'
        WHERE id_anak = $id_anak
    ";

    if (mysqli_query($conn, $sql_update)) {
        header("Location: data-anak.php?pesan=diubah");
        exit;
    } else {
        $pesan_error = "Data gagal diubah: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anak</title>

    <link rel="stylesheet" href="../../assets/css/data-anak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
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
            <h1>Edit Data Anak</h1>

            <?php if (isset($pesan_error)) : ?>
                <p class="pesan gagal"><?= htmlspecialchars($pesan_error); ?></p>
            <?php endif; ?>

            <div class="form-box">
                <h2>Ubah Data Anak</h2>

                <form method="POST">
                    <div class="form-group">
                        <label>Nama Anak</label>
                        <input 
                            type="text" 
                            name="nama_anak"
                            value="<?= htmlspecialchars($anak["nama_anak"]); ?>" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Usia</label>
                        <input 
                            type="number" 
                            name="usia" 
                            min="1" 
                            max="25"
                            value="<?= $anak["usia"]; ?>" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Jenjang Pendidikan</label>
                        <select name="jenjang_pendidikan" required>
                            <?php
                            $jenjang_list = [
                                "Belum Sekolah",
                                "SD",
                                "SMP",
                                "SMA/SMK",
                                "Tidak Sekolah"
                            ];

                            foreach ($jenjang_list as $jenjang) {
                                $selected = $anak["jenjang_pendidikan"] == $jenjang ? "selected" : "";
                                echo "<option value='$jenjang' $selected>$jenjang</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Area Binaan</label>
                        <textarea name="area_binaan" required><?= htmlspecialchars($anak["area_binaan"]); ?></textarea>
                    </div>

                    <button type="submit" name="update" class="simpan-btn">
                        Simpan Perubahan
                    </button>

                    <a href="data-anak.php" class="batal-btn">
                        Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>