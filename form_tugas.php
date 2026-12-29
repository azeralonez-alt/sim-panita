<?php
require_once "auth.php";
require_once "koneksi.php";

const DIVISI = ['BPH', 'Acara', 'Perlengkapan', 'Humas', 'Media', 'Konsumsi', 'Danus', 'Korlap'];
const STATUS = ['Belum', 'Proses', 'Selesai'];

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function token_csrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function cek_csrf() {
    if (!hash_equals(token_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Sesi form tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

$bph = $_SESSION['role'] === 'bph';
$id  = (int) ($_GET['id'] ?? 0);
$error = '';
$data = [
    'divisi' => $_SESSION['divisi'], 'judul_tugas' => '', 'pic' => '',
    'deadline' => '', 'status' => 'Belum'
];

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tugas WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$data || (!$bph && $data['divisi'] !== $_SESSION['divisi'])) {
        http_response_code(404);
        exit('Tugas tidak ditemukan. <a href="data_tugas.php">Kembali</a>');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach (['divisi', 'judul_tugas', 'pic', 'deadline', 'status'] as $kolom) {
        $nilai = $_POST[$kolom] ?? '';
        $data[$kolom] = is_string($nilai) ? trim($nilai) : '';
    }
    // Anggota tidak bisa memindahkan tugas ke divisi lain
    if (!$bph) {
        $data['divisi'] = $_SESSION['divisi'];
    }

    $tgl = DateTime::createFromFormat('Y-m-d', $data['deadline']);

    if ($data['judul_tugas'] === '' || $data['pic'] === '') {
        $error = "Judul tugas dan PIC wajib diisi.";
    } elseif (mb_strlen($data['judul_tugas']) > 150 || mb_strlen($data['pic']) > 100) {
        $error = "Judul maksimal 150 karakter, PIC maksimal 100.";
    } elseif (!in_array($data['divisi'], DIVISI, true) || !in_array($data['status'], STATUS, true)) {
        $error = "Divisi atau status tidak valid.";
    } elseif (!$tgl || $tgl->format('Y-m-d') !== $data['deadline']) {
        $error = "Deadline tidak valid.";
    } else {
        $isi = [$data['divisi'], $data['judul_tugas'], $data['pic'], $data['deadline'], $data['status']];
        if ($id > 0) {
            $stmt = mysqli_prepare($koneksi, "UPDATE tugas SET divisi=?, judul_tugas=?, pic=?, deadline=?, status=? WHERE id=?");
            $isi[] = $id;
            mysqli_stmt_bind_param($stmt, "sssssi", ...$isi);
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO tugas (divisi, judul_tugas, pic, deadline, status) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", ...$isi);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan'] = "Tugas disimpan.";
            header("Location: data_tugas.php");
            exit;
        }
        $error = "Tugas gagal disimpan.";
    }
}

$judul = $id > 0 ? "Ubah tugas" : "Tambah tugas";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> — SIM-PANITIA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="wadah sempit">
        <h1><?= e($judul) ?></h1>

        <?php if ($error !== '') { ?>
            <p class="alert alert-gagal"><?= e($error) ?></p>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="csrf" value="<?= e(token_csrf()) ?>">

            <label for="divisi">Divisi</label>
            <select id="divisi" name="divisi" <?= $bph ? '' : 'disabled' ?>>
                <?php foreach (DIVISI as $d) { ?>
                    <option <?= $data['divisi'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                <?php } ?>
            </select>

            <label for="judul_tugas">Judul tugas</label>
            <input type="text" id="judul_tugas" name="judul_tugas" maxlength="150" value="<?= e($data['judul_tugas']) ?>" required>

            <label for="pic">PIC</label>
            <input type="text" id="pic" name="pic" maxlength="100" value="<?= e($data['pic']) ?>" required>

            <label for="deadline">Deadline</label>
            <input type="date" id="deadline" name="deadline" value="<?= e($data['deadline']) ?>" required>

            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (STATUS as $s) { ?>
                    <option <?= $data['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php } ?>
            </select>

            <button type="submit" class="btn btn-primary btn-block">Simpan</button>
        </form>
        <p><a href="data_tugas.php">Batal</a></p>
    </main>
</body>
</html>
