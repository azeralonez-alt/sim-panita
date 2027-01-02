<?php
require_once "auth.php";

if ($_SESSION['role'] !== 'bph') {
    header("Location: data_tugas.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_tugas.php");
    exit;
}

// 1. Ambil dan rapikan input
$divisi      = isset($_POST["divisi"]) ? trim($_POST["divisi"]) : "";
$judul_tugas = isset($_POST["judul_tugas"]) ? trim($_POST["judul_tugas"]) : "";
$pic         = isset($_POST["pic"]) ? trim($_POST["pic"]) : "";
$deadline    = isset($_POST["deadline"]) ? trim($_POST["deadline"]) : "";
$status      = isset($_POST["status"]) ? trim($_POST["status"]) : "";

// 2. Validasi di sisi server
$daftar_divisi = array("BPH", "Acara", "Perlengkapan", "Humas", "Media", "Konsumsi", "Danus", "Korlap");
$daftar_status = array("Belum", "Proses", "Selesai");
$errors        = array();

if (!in_array($divisi, $daftar_divisi, true)) {
    $errors[] = "Divisi tidak valid.";
}

if (empty($judul_tugas) || strlen($judul_tugas) > 150) {
    $errors[] = "Judul tugas wajib diisi (maksimal 150 karakter).";
}

if (empty($pic) || strlen($pic) > 100) {
    $errors[] = "Nama PIC wajib diisi (maksimal 100 karakter).";
}

$tgl = explode("-", $deadline);
if (count($tgl) !== 3 || !checkdate((int) $tgl[1], (int) $tgl[2], (int) $tgl[0])) {
    $errors[] = "Format tanggal deadline tidak valid.";
}

if (!in_array($status, $daftar_status, true)) {
    $errors[] = "Status tidak valid.";
}

// 3. Simpan ke database dengan Prepared Statement
$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $sql  = "INSERT INTO tugas (divisi, judul_tugas, pic, deadline, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $divisi, $judul_tugas, $pic, $deadline, $status);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data_tugas.php?status=tambah");
            exit;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Gagal Menyimpan Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="card form-card">
            <h1>Data Tidak Dapat Disimpan</h1>
            <?php if (!empty($errors)) { ?>
                <p class="alert alert-gagal">Perbaiki kesalahan berikut:</p>
                <ul>
                    <?php foreach ($errors as $pesan) { ?>
                        <li><?= htmlspecialchars($pesan); ?></li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p class="alert alert-gagal"><?= htmlspecialchars($pesan_db); ?></p>
            <?php } ?>
            <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>

</html>