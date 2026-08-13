<?php
include "../../config/koneksi.php";

/* =========================
   AMBIL DATA UNTUK FORM
========================= */
$data_anak = mysqli_query($conn, "
    SELECT id_anak, nama_anak
    FROM anak
    ORDER BY nama_anak ASC
");

$data_pendamping = mysqli_query($conn, "
    SELECT id_pendamping, nama_pendamping
    FROM pendamping
    ORDER BY nama_pendamping ASC
");

$data_modul = mysqli_query($conn, "
    SELECT id_modul, nama_modul
    FROM tb_modul
    ORDER BY id_modul ASC
");

/* =========================
   SIMPAN MONITORING
========================= */
if (isset($_POST["simpan"])) {

    $id_anak = isset($_POST["id_anak"]) ? (int) $_POST["id_anak"] : 0;
    $id_pendamping = isset($_POST["id_pendamping"]) ? (int) $_POST["id_pendamping"] : 0;
    $tanggal_monitoring = $_POST["tanggal_monitoring"] ?? "";

    if ($id_anak <= 0 || $id_pendamping <= 0 || empty($tanggal_monitoring)) {
        $pesan_error = "Nama anak, nama pendamping, dan tanggal monitoring wajib diisi.";
    } else {

        mysqli_begin_transaction($conn);

        try {

            $query_modul = mysqli_query($conn, "
                SELECT id_modul
                FROM tb_modul
                ORDER BY id_modul ASC
            ");

            if (!$query_modul) {
                throw new Exception(mysqli_error($conn));
            }

            while ($modul = mysqli_fetch_assoc($query_modul)) {

                $id_modul = (int) $modul["id_modul"];

                $query_monitoring = "
                    INSERT INTO tb_monitoring
                    (id_anak, id_pendamping, id_modul, tanggal_monitoring)
                    VALUES
                    ('$id_anak', '$id_pendamping', '$id_modul', '$tanggal_monitoring')
                ";

                if (!mysqli_query($conn, $query_monitoring)) {
                    throw new Exception(mysqli_error($conn));
                }

                $id_monitoring = mysqli_insert_id($conn);

                $query_indikator = mysqli_query($conn, "
                    SELECT id_indikator
                    FROM tb_indikator
                    WHERE id_modul = '$id_modul'
                    ORDER BY id_indikator ASC
                ");

                if (!$query_indikator) {
                    throw new Exception(mysqli_error($conn));
                }

                while ($indikator = mysqli_fetch_assoc($query_indikator)) {

                    $id_indikator = (int) $indikator["id_indikator"];

                  if (
                    !isset($_POST["skor"][$id_indikator]) ||
                    $_POST["skor"][$id_indikator] === ""
                    ) {
                    continue;
                    }

                    $skor = (int) $_POST["skor"][$id_indikator];

                    if ($skor < 1 || $skor > 5) {
                        throw new Exception("Skor harus bernilai 1 sampai 5.");
                    }

                    $catatan = isset($_POST["catatan"][$id_indikator])
                        ? mysqli_real_escape_string($conn, $_POST["catatan"][$id_indikator])
                        : "";

                    if (trim($catatan) === "") {
                        throw new Exception("Catatan perkembangan untuk seluruh indikator wajib diisi.");
                    }

                    $query_detail = "
                        INSERT INTO tb_detail_monitoring
                        (id_monitoring, id_indikator, skor, catatan)
                        VALUES
                        ('$id_monitoring', '$id_indikator', '$skor', '$catatan')
                    ";

                    if (!mysqli_query($conn, $query_detail)) {
                        throw new Exception(mysqli_error($conn));
                    }
                }
            }

            mysqli_commit($conn);

            header("Location: perkembangan.php?pesan=berhasil");
            exit;

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $pesan_error = "Data monitoring gagal disimpan: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Perkembangan</title>

    <link rel="stylesheet" href="../../assets/css/perkembangan.css">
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
            <a href="perkembangan.php" class="active">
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
        <div class="form-box">

            <h1>Input Perkembangan Hasil Belajar</h1>

            <p class="subtitle">
                Monitoring perkembangan hasil belajar anak jalanan berdasarkan indikator pembelajaran
            </p>

            <form method="POST" action="" id="formMonitoring">

                <div class="form-group">
                    <label>Nama Anak</label>

                    <input
                        type="text"
                        id="nama_anak"
                        list="daftar_anak"
                        placeholder="Ketik nama anak..."
                        autocomplete="off"
                        required
                    >

                    <input type="hidden" name="id_anak" id="id_anak">

                    <datalist id="daftar_anak">
                        <?php while ($anak = mysqli_fetch_assoc($data_anak)) : ?>
                            <option
                                value="<?= htmlspecialchars($anak["nama_anak"]); ?>"
                                data-id="<?= $anak["id_anak"]; ?>">
                            </option>
                        <?php endwhile; ?>
                    </datalist>
                </div>

                <div class="form-group">
                    <label>Tanggal Monitoring</label>
                    <input type="date" name="tanggal_monitoring" required>
                </div>

                <div class="form-group">
                    <label>Nama Pendamping</label>

                    <input
                        type="text"
                        id="nama_pendamping"
                        list="daftar_pendamping"
                        placeholder="Ketik nama pendamping..."
                        autocomplete="off"
                        required
                    >

                    <input type="hidden" name="id_pendamping" id="id_pendamping">

                    <datalist id="daftar_pendamping">
                        <?php while ($pendamping = mysqli_fetch_assoc($data_pendamping)) : ?>
                            <option
                                value="<?= htmlspecialchars($pendamping["nama_pendamping"]); ?>"
                                data-id="<?= $pendamping["id_pendamping"]; ?>">
                            </option>
                        <?php endwhile; ?>
                    </datalist>
                </div>

                <?php while ($modul = mysqli_fetch_assoc($data_modul)) : ?>

                    <div class="section">
                        <h2><?= htmlspecialchars($modul["nama_modul"]); ?></h2>

                        <?php
                        $id_modul = (int) $modul["id_modul"];

                        $data_indikator = mysqli_query($conn, "
                            SELECT id_indikator, nama_indikator
                            FROM tb_indikator
                            WHERE id_modul = '$id_modul'
                            ORDER BY id_indikator ASC
                        ");
                        ?>

                        <?php if (mysqli_num_rows($data_indikator) > 0) : ?>

                            <?php while ($indikator = mysqli_fetch_assoc($data_indikator)) : ?>
                                <div class="indikator-box">

                                    <label class="nama-indikator">
                                        <?= htmlspecialchars($indikator["nama_indikator"]); ?>
                                    </label>

                                    <label class="label-kecil">Skor</label>

                                    <input
                                        type="hidden"
                                        name="skor[<?= $indikator["id_indikator"]; ?>]"
                                        id="skor-<?= $indikator["id_indikator"]; ?>"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="btn-pilih-skor"
                                        data-indikator="<?= $indikator["id_indikator"]; ?>"
                                        data-nama-indikator="<?= htmlspecialchars($indikator["nama_indikator"]); ?>"
                                        onclick="bukaPopupSkor(this)"
                                    >
                                        Pilih Skor
                                    </button>

                                    <div
                                        class="pengukuran-skor"
                                        id="pengukuran-<?= $indikator["id_indikator"]; ?>"
                                    >
                                        Belum ada skor yang dipilih.
                                    </div>

                                    <label class="label-kecil">Catatan Perkembangan</label>

                                    <textarea
                                        name="catatan[<?= $indikator["id_indikator"]; ?>]"
                                        placeholder="Tuliskan catatan perkembangan anak pada indikator ini..."
                                        required
                                    ></textarea>

                                </div>
                            <?php endwhile; ?>

                        <?php else : ?>
                            <p class="info-kosong">
                                Belum ada indikator pada modul ini.
                            </p>
                        <?php endif; ?>

                    </div>

                <?php endwhile; ?>

                <div class="button-group">
                    <button type="reset" class="btn-reset">
                        Reset
                    </button>

                    <button type="submit" name="simpan" class="btn-save">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Data Monitoring
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="popup-skor-overlay" id="popupSkor">
    <div class="popup-skor-box">

        <button type="button" class="popup-tutup" onclick="tutupPopupSkor()">
            ×
        </button>

        <h2 id="judulPopupSkor">Pilih Skor</h2>

        <p class="popup-keterangan">
            Pilih satu skor yang paling sesuai dengan perkembangan anak.
        </p>

        <div id="daftarPilihanSkor"></div>

    </div>
</div>

<?php
$judul_popup = "";
$isi_popup = "";
$tipe_popup = "";

if (isset($_GET["pesan"]) && $_GET["pesan"] === "berhasil") {
    $judul_popup = "Berhasil!";
    $isi_popup = "Data perkembangan anak berhasil disimpan.";
    $tipe_popup = "sukses";
}

if (isset($pesan_error)) {
    $judul_popup = "Gagal!";
    $isi_popup = $pesan_error;
    $tipe_popup = "gagal";
}
?>

<?php if ($judul_popup !== "") : ?>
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
<?php endif; ?>

<script>
const dataAnak = {
    <?php
    mysqli_data_seek($data_anak, 0);
    while ($anak = mysqli_fetch_assoc($data_anak)) {
        echo '"' . addslashes($anak["nama_anak"]) . '": "' . $anak["id_anak"] . '",';
    }
    ?>
};

const dataPendamping = {
    <?php
    mysqli_data_seek($data_pendamping, 0);
    while ($pendamping = mysqli_fetch_assoc($data_pendamping)) {
        echo '"' . addslashes($pendamping["nama_pendamping"]) . '": "' . $pendamping["id_pendamping"] . '",';
    }
    ?>
};

document.getElementById("nama_anak").addEventListener("input", function() {
    document.getElementById("id_anak").value = dataAnak[this.value] || "";
});

document.getElementById("nama_pendamping").addEventListener("input", function() {
    document.getElementById("id_pendamping").value = dataPendamping[this.value] || "";
});

const namaSkor = {
    1: "Sangat Perlu Pendampingan",
    2: "Perlu Pendampingan",
    3: "Cukup Berkembang",
    4: "Berkembang Baik",
    5: "Berkembang Sangat Baik"
};

const pengukuranIndikator = {

    1: {
        1: "Anak belum mengenali materi agama dasar, seperti doa, nama ibadah, atau nilai kebaikan.",
        2: "Anak mulai mengenali sebagian materi agama dasar, tetapi masih membutuhkan arahan dan penjelasan berulang.",
        3: "Anak cukup memahami materi agama dasar dan dapat menjawab pertanyaan sederhana dengan bantuan pendamping.",
        4: "Anak mampu memahami materi agama dasar serta menjelaskan kembali dengan cukup mandiri.",
        5: "Anak sangat memahami materi agama dasar dan mampu menghubungkannya dengan perilaku sehari-hari."
    },

    2: {
        1: "Anak belum mampu melakukan praktik ibadah dasar termasuk BTHQ dan membutuhkan pendampingan penuh.",
        2: "Anak mulai mencoba melakukan praktik ibadah termasuk BTHQ, tetapi urutan atau gerakannya masih sering keliru.",
        3: "Anak cukup mampu melakukan praktik ibadah dasar termasuk BTHQ dengan sedikit arahan dari pendamping.",
        4: "Anak mampu melakukan praktik ibadah dasar termasuk BTHQ secara mandiri dan sesuai urutan.",
        5: "Anak sangat mampu melakukan praktik ibadah termasuk BTHQ secara mandiri, lancar, tertib, dan konsisten."
    },

    3: {
        1: "Anak belum menunjukkan kebiasaan berdoa, bersyukur, atau menghormati kegiatan keagamaan.",
        2: "Anak mulai menunjukkan sikap religius, tetapi masih perlu sering diingatkan.",
        3: "Anak cukup menunjukkan sikap religius dalam kegiatan belajar dengan sedikit arahan.",
        4: "Anak mampu menunjukkan sikap religius secara mandiri dan cukup konsisten.",
        5: "Anak sangat konsisten menunjukkan sikap religius serta dapat memberi contoh positif kepada teman."
    },

    4: {
        1: "Anak belum menunjukkan perilaku sopan, menghormati orang lain, atau menjaga perkataan dan tindakan.",
        2: "Anak mulai menunjukkan perilaku sopan, tetapi masih sering perlu diingatkan.",
        3: "Anak cukup mampu bersikap sopan dan menghormati orang lain dengan sedikit arahan.",
        4: "Anak mampu menunjukkan akhlak baik secara mandiri dan konsisten dalam kegiatan.",
        5: "Anak sangat konsisten menunjukkan akhlak baik serta mampu menjadi contoh bagi teman."
    },

    5: {
        1: "Anak belum mampu mengikuti jadwal, aturan, atau menyelesaikan kegiatan belajar dengan tertib.",
        2: "Anak mulai mengikuti aturan, tetapi masih sering terlambat atau perlu diingatkan.",
        3: "Anak cukup disiplin mengikuti kegiatan dan aturan dengan sedikit arahan.",
        4: "Anak mampu mengikuti jadwal, aturan, dan kegiatan belajar secara mandiri.",
        5: "Anak sangat disiplin, konsisten, dan mampu mengajak teman untuk mematuhi aturan."
    },

    6: {
        1: "Anak belum mampu menyelesaikan tugas atau menjaga barang miliknya sendiri.",
        2: "Anak mulai menyelesaikan tugas, tetapi masih sering meninggalkan tugas atau perlu diingatkan.",
        3: "Anak cukup bertanggung jawab menyelesaikan tugas dengan sedikit arahan.",
        4: "Anak mampu menyelesaikan tugas dan menjaga tanggung jawabnya secara mandiri.",
        5: "Anak sangat bertanggung jawab, konsisten, dan dapat dipercaya dalam menyelesaikan tugas."
    },

    7: {
        1: "Anak belum menunjukkan perilaku jujur dalam perkataan maupun tindakan.",
        2: "Anak mulai mencoba berkata jujur, tetapi masih perlu banyak arahan dari pendamping.",
        3: "Anak cukup jujur dalam kegiatan belajar dengan sedikit pengingat.",
        4: "Anak mampu bersikap jujur secara mandiri dalam perkataan dan tindakan.",
        5: "Anak sangat konsisten menunjukkan kejujuran dan berani mengakui kesalahan."
    },

    8: {
        1: "Anak belum mau terlibat atau bekerja sama dengan teman dalam kegiatan kelompok.",
        2: "Anak mulai terlibat dalam kelompok, tetapi masih sulit berbagi tugas atau berinteraksi.",
        3: "Anak cukup mampu bekerja sama dengan teman dengan sedikit arahan.",
        4: "Anak mampu bekerja sama, berbagi tugas, dan menghargai pendapat teman.",
        5: "Anak sangat aktif bekerja sama serta mampu membantu dan mengarahkan teman secara positif."
    },

    9: {
        1: "Anak belum menunjukkan ide atau minat untuk membuat karya maupun mencoba kegiatan baru.",
        2: "Anak mulai mencoba membuat karya, tetapi masih membutuhkan contoh dan bantuan penuh.",
        3: "Anak cukup mampu membuat karya atau menyampaikan ide sederhana dengan sedikit bantuan.",
        4: "Anak mampu menghasilkan ide atau karya secara mandiri dan cukup variatif.",
        5: "Anak sangat kreatif, mampu mengembangkan ide sendiri, dan menghasilkan karya yang menarik."
    },

    10: {
        1: "Anak belum berani berbicara, tampil, atau menyampaikan pendapat di depan pendamping maupun teman.",
        2: "Anak mulai berani tampil atau berbicara, tetapi masih sangat ragu-ragu.",
        3: "Anak cukup percaya diri menyampaikan pendapat dengan sedikit dukungan.",
        4: "Anak mampu berbicara, tampil, dan menyampaikan pendapat secara mandiri.",
        5: "Anak sangat percaya diri, aktif berpartisipasi, dan mampu memberi pengaruh positif kepada teman."
    },

    11: {
        1: "Anak mudah menyerah dan belum mampu menyelesaikan kegiatan atau tugas yang diberikan.",
        2: "Anak mulai berusaha menyelesaikan tugas, tetapi masih sering berhenti sebelum selesai.",
        3: "Anak cukup tekun menyelesaikan tugas dengan sedikit motivasi dari pendamping.",
        4: "Anak mampu menyelesaikan tugas dengan tekun dan tidak mudah menyerah.",
        5: "Anak sangat tekun, konsisten, dan tetap berusaha meskipun menghadapi kesulitan."
    },

    12: {
        1: "Anak belum menunjukkan perkembangan keterampilan dasar dalam kegiatan pembelajaran atau praktik.",
        2: "Anak mulai mencoba keterampilan dasar, tetapi masih membutuhkan contoh dan bantuan penuh.",
        3: "Anak cukup mampu melakukan keterampilan dasar dengan sedikit arahan.",
        4: "Anak mampu melakukan keterampilan sesuai kegiatan secara mandiri dan cukup baik.",
        5: "Anak sangat terampil, cepat memahami praktik, dan mampu membantu teman dalam kegiatan."
    },

    13: {
        1: "Anak belum mampu membaca atau memahami isi bacaan sederhana.",
        2: "Anak mulai membaca kata atau kalimat sederhana, tetapi masih kesulitan memahami isi bacaan.",
        3: "Anak cukup mampu membaca dan memahami sebagian isi bacaan dengan sedikit bantuan.",
        4: "Anak mampu membaca lancar, memahami isi bacaan, serta menjawab pertanyaan sederhana.",
        5: "Anak sangat mampu memahami bacaan, menceritakan kembali isi bacaan, dan menyampaikan pendapat."
    },

    14: {
        1: "Anak belum mampu mengenal angka atau melakukan perhitungan sederhana.",
        2: "Anak mulai mengenal angka dan berhitung sederhana, tetapi masih membutuhkan bantuan penuh.",
        3: "Anak cukup mampu melakukan penjumlahan atau pengurangan sederhana dengan sedikit arahan.",
        4: "Anak mampu melakukan perhitungan dasar secara mandiri dan cukup tepat.",
        5: "Anak sangat mampu berhitung, menyelesaikan soal dasar, dan menjelaskan cara memperoleh jawabannya."
    },

    15: {
        1: "Anak belum mampu memahami masalah sederhana atau menentukan cara menyelesaikannya.",
        2: "Anak mulai memahami masalah sederhana, tetapi masih membutuhkan bantuan penuh untuk mencari solusi.",
        3: "Anak cukup mampu mencari solusi sederhana dengan sedikit arahan.",
        4: "Anak mampu memahami masalah dan menentukan solusi sederhana secara mandiri.",
        5: "Anak sangat mampu menganalisis masalah, memilih solusi yang tepat, dan menjelaskan alasannya."
    },

    16: {
        1: "Anak belum mampu mengikuti kegiatan pembelajaran dan mudah meninggalkan kegiatan.",
        2: "Anak mulai mengikuti pembelajaran, tetapi fokusnya masih mudah teralihkan.",
        3: "Anak cukup mampu mengikuti pembelajaran dengan sedikit arahan dari pendamping.",
        4: "Anak mampu mengikuti pembelajaran dari awal hingga selesai secara mandiri.",
        5: "Anak sangat aktif, fokus, dan konsisten mengikuti seluruh kegiatan pembelajaran."
    }
};

let indikatorAktif = null;

function bukaPopupSkor(button) {
    indikatorAktif = button.dataset.indikator;

    const namaIndikator = button.dataset.namaIndikator;
    const daftarPilihan = document.getElementById("daftarPilihanSkor");
    const judulPopup = document.getElementById("judulPopupSkor");
    const skorSebelumnya = document.getElementById("skor-" + indikatorAktif).value;

    judulPopup.textContent = "Pilih Skor: " + namaIndikator;
    daftarPilihan.innerHTML = "";

    for (let skor = 1; skor <= 5; skor++) {

        const pengukuran =
            pengukuranIndikator[indikatorAktif] &&
            pengukuranIndikator[indikatorAktif][skor]
                ? pengukuranIndikator[indikatorAktif][skor]
                : "Pengukuran detail belum tersedia untuk indikator ini.";

        const checked = String(skor) === String(skorSebelumnya) ? "checked" : "";

        daftarPilihan.innerHTML += `
            <label class="opsi-skor">
                <input
                    type="radio"
                    name="pilihan_popup_skor"
                    value="${skor}"
                    ${checked}
                    onchange="pilihSkor(${skor})"
                >

                <div class="isi-opsi-skor">
                    <strong>${skor} — ${namaSkor[skor]}</strong>
                    <span>${pengukuran}</span>
                </div>
            </label>
        `;
    }

    document.getElementById("popupSkor").classList.add("aktif");
    document.body.style.overflow = "hidden";
}

function pilihSkor(skor) {
    if (!indikatorAktif) return;

    const inputSkor = document.getElementById("skor-" + indikatorAktif);
    const areaPengukuran = document.getElementById("pengukuran-" + indikatorAktif);

    inputSkor.value = skor;

    const pengukuran =
        pengukuranIndikator[indikatorAktif] &&
        pengukuranIndikator[indikatorAktif][skor]
            ? pengukuranIndikator[indikatorAktif][skor]
            : "Pengukuran detail belum tersedia.";

    areaPengukuran.innerHTML =
        "<strong>Skor " + skor + " — " + namaSkor[skor] + "</strong><br>" +
        pengukuran;

    const tombol = document.querySelector(
        '.btn-pilih-skor[data-indikator="' + indikatorAktif + '"]'
    );

    if (tombol) {
        tombol.innerHTML = "Skor " + skor + " — " + namaSkor[skor];
    }

    tutupPopupSkor();
}

function tutupPopupSkor() {
    document.getElementById("popupSkor").classList.remove("aktif");
    document.body.style.overflow = "auto";
    indikatorAktif = null;
}

document.getElementById("popupSkor").addEventListener("click", function(e) {
    if (e.target === this) {
        tutupPopupSkor();
    }
});

document.getElementById("formMonitoring").addEventListener("submit", function(e) {

    const idAnak = document.getElementById("id_anak").value;
    const idPendamping = document.getElementById("id_pendamping").value;

    if (!idAnak) {
        e.preventDefault();
        alert("Silakan pilih nama anak dari daftar yang tersedia.");
        document.getElementById("nama_anak").focus();
        return;
    }

    if (!idPendamping) {
        e.preventDefault();
        alert("Silakan pilih nama pendamping dari daftar yang tersedia.");
        document.getElementById("nama_pendamping").focus();
        return;
    }

});

document.querySelector(".btn-reset").addEventListener("click", function() {
    setTimeout(function() {
        document.querySelectorAll(".btn-pilih-skor").forEach(function(tombol) {
            tombol.innerHTML = "Pilih Skor";
        });

        document.querySelectorAll(".pengukuran-skor").forEach(function(area) {
            area.innerHTML = "Belum ada skor yang dipilih.";
        });

        document.getElementById("id_anak").value = "";
        document.getElementById("id_pendamping").value = "";
    }, 10);
});

function tutupNotifikasi() {
    const popup = document.getElementById("notifikasiPopup");

    if (popup) {
        popup.remove();
    }

    window.history.replaceState({}, document.title, "perkembangan.php");
}
</script>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>