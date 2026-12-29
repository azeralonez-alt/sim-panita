<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$nim      = isset($_POST['nim']) ? trim($_POST['nim']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($nim === '' || $password === '') {
    $_SESSION['login_error'] = "NIM dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

$query = "SELECT id, nim, nama_lengkap, divisi, role, password FROM panitia WHERE nim = ?";
$stmt  = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    $_SESSION['login_error'] = "Terjadi kesalahan query login.";
    mysqli_close($koneksi);
    header("Location: login.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);

    $_SESSION['user_id']      = $user['id'];
    $_SESSION['nim']          = $user['nim'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['divisi']       = $user['divisi'];
    $_SESSION['role']         = $user['role'];

    header("Location: data_tugas.php");
    exit;
}

$_SESSION['login_error'] = "NIM atau password salah.";
header("Location: login.php");
exit;
