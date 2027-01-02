<?php
require_once "auth.php";
require_once "koneksi.php";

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    if (!$bph) {
        http_response_code(403);
        exit('Hanya BPH yang boleh menghapus tugas.');
    }
    $id = (int) ($_POST['hapus_id'] ?? 0);
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tugas WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $_SESSION['pesan'] = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0
        ? "Tugas dihapus." : "Tugas gagal dihapus.";
    header("Location: data_tugas.php");
    exit;
}

$sql = "SELECT * FROM tugas" . ($bph ? "" : " WHERE divisi = ?") . " ORDER BY deadline, id";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$bph) {
    mysqli_stmt_bind_param($stmt, "s", $_SESSION['divisi']);
}
mysqli_stmt_execute($stmt);
$tugas = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tugas - SIM-PANITIA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="wadah">
        <header class="atas">
            <h1>Data tugas</h1>
            <p>
                <?= e($_SESSION['nama_lengkap']) ?> (<?= e($_SESSION['divisi']) ?>)
                | <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
            </p>
        </header>

        <?php if ($pesan !== '') { ?>
            <p class="alert"><?= e($pesan) ?></p>
        <?php } ?>

        <p><a class="btn btn-primary" href="form_tugas.php">Tambah tugas</a></p>

        <div class="geser">
            <table border="1" cellpadding="8">
                <tr><th>Divisi</th><th>Tugas</th><th>PIC</th><th>Deadline</th><th>Status</th><th>Aksi</th></tr>
                <?php if (!$tugas) { ?>
                    <tr><td colspan="6">Belum ada tugas. Klik "Tambah tugas" untuk membuat.</td></tr>
                <?php } ?>
                <?php foreach ($tugas as $t) { ?>
                    <tr>
                        <td><?= e($t['divisi']) ?></td>
                        <td><?= e($t['judul_tugas']) ?></td>
                        <td><?= e($t['pic']) ?></td>
                        <td><?= e(date('d-m-Y', strtotime($t['deadline']))) ?></td>
                        <td><span class="status <?= e(strtolower($t['status'])) ?>"><?= e($t['status']) ?></span></td>
                        <td>
                            <a href="form_tugas.php?id=<?= (int) $t['id'] ?>">Ubah</a>
                            <?php if ($bph) { ?>
                                <form method="POST" class="inline" onsubmit="return confirm('Hapus tugas ini?')">
                                    <input type="hidden" name="csrf" value="<?= e(token_csrf()) ?>">
                                    <input type="hidden" name="hapus_id" value="<?= (int) $t['id'] ?>">
                                    <button type="submit" class="btn btn-hapus">Hapus</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>
</html>
