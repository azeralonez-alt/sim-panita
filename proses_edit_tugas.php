<?php
require_once "auth.php";
require_once "koneksi.php";

const DIVISI = ['BPH', 'Acara', 'Perlengkapan', 'Humas', 'Media', 'Konsumsi', 'Danus', 'Korlap'];
const STATUS = ['Belum', 'Proses', 'Selesai'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data_tugas.php");
    exit;
}

$bph = $_SESSION['role'] === 'bph';
$id  = (int) ($_POST['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tugas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$lama || (!$bph && $lama['divisi'] !== $_SESSION['divisi'])) {
    http_response_code(404);
    exit('Tugas tidak ditemukan. <a href="data_tugas.php">Kembali</a>');
}

$data = [];
foreach (['divisi', 'judul_tugas', 'pic', 'deadline', 'status'] as $kolom) {
    $nilai = $_POST[$kolom] ?? '';
    $data[$kolom] = is_string($nilai) ? trim($nilai) : '';
}
if (!$bph) {
    $data = array_merge($lama, ['status' => $data['status']]);
}

$tgl = DateTime::createFromFormat('Y-m-d', $data['deadline']);
$error = '';

if ($data['judul_tugas'] === '' || $data['pic'] === '') {
    $error = "Judul tugas dan PIC wajib diisi.";
} elseif (mb_strlen($data['judul_tugas']) > 150 || mb_strlen($data['pic']) > 100) {
    $error = "Judul maksimal 150 karakter, PIC maksimal 100.";
} elseif (!in_array($data['divisi'], DIVISI, true) || !in_array($data['status'], STATUS, true)) {
    $error = "Divisi atau status tidak valid.";
} elseif (!$tgl || $tgl->format('Y-m-d') !== $data['deadline']) {
    $error = "Deadline tidak valid.";
} else {
    $stmt = mysqli_prepare($koneksi, "UPDATE tugas SET divisi=?, judul_tugas=?, pic=?, deadline=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $data['divisi'], $data['judul_tugas'], $data['pic'], $data['deadline'], $data['status'], $id);
    if (!mysqli_stmt_execute($stmt)) {
        $error = "Tugas gagal disimpan.";
    }
}

if ($error !== '') {
    exit(htmlspecialchars($error) . ' <a href="edit_tugas.php?id=' . $id . '">Kembali</a>');
}

$_SESSION['pesan'] = "Tugas diubah.";
header("Location: data_tugas.php");
exit;