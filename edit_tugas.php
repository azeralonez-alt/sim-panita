<?php
require_once "auth.php";
require_once "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: data_tugas.php");
    exit;
}

$id    = (int) $_GET['id'];
$query = "SELECT * FROM tugas WHERE id = ?";
$stmt  = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if (!$data) {
    echo "Data tugas tidak ditemukan. <a href='data_tugas.php'>Kembali</a>";
    exit;
}

$daftar_divisi = array("BPH", "Acara", "Perlengkapan", "Humas", "Media", "Konsumsi", "Danus", "Korlap");
$daftar_status = array("Belum", "Proses", "Selesai");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - SIM-PANITIA</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-inner">
            <a href="data_tugas.php" class="brand">SIM-PANITIA</a>
            <div class="nav-user">
                <span><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <form action="logout.php" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin logout?');">
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card form-card">
            <h1><?= $_SESSION['role'] === 'bph' ? 'Edit Tugas Panitia' : 'Update Status Tugas'; ?></h1>
            <form action="proses_edit_tugas.php" method="POST">
                <input type="hidden" name="id" value="<?= (int) $data['id']; ?>">

                <?php if ($_SESSION['role'] === 'bph') { ?>
                    <label for="divisi">Divisi</label>
                    <select id="divisi" name="divisi" required>
                        <?php foreach ($daftar_divisi as $div) { ?>
                            <option value="<?= htmlspecialchars($div); ?>" <?= $data['divisi'] === $div ? "selected" : ""; ?>>
                                <?= htmlspecialchars($div); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label for="judul_tugas">Judul Tugas</label>
                    <input type="text" id="judul_tugas" name="judul_tugas" value="<?= htmlspecialchars($data['judul_tugas']); ?>" maxlength="150" required>

                    <label for="pic">Penanggung Jawab (PIC)</label>
                    <input type="text" id="pic" name="pic" value="<?= htmlspecialchars($data['pic']); ?>" maxlength="100" required>

                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="<?= htmlspecialchars($data['deadline']); ?>" required>
                <?php } else { ?>
                    <div class="readonly-info">
                        <strong>Divisi:</strong> <?= htmlspecialchars($data['divisi']); ?><br>
                        <strong>Tugas:</strong> <?= htmlspecialchars($data['judul_tugas']); ?><br>
                        <strong>PIC:</strong> <?= htmlspecialchars($data['pic']); ?><br>
                        <strong>Deadline:</strong> <?= htmlspecialchars($data['deadline']); ?>
                    </div>
                <?php } ?>

                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <?php foreach ($daftar_status as $st) { ?>
                        <option value="<?= htmlspecialchars($st); ?>" <?= $data['status'] === $st ? "selected" : ""; ?>>
                            <?= htmlspecialchars($st); ?>
                        </option>
                    <?php } ?>
                </select>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="data_tugas.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
