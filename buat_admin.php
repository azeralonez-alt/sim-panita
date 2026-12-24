<?php
require_once "koneksi.php";

$akun_awal = array(
    array(
        "nim"          => "250202100",
        "nama_lengkap" => "Aldian",
        "divisi"       => "BPH",
        "role"         => "bph",
        "password"     => "admin123"
    ),
    array(
        "nim"          => "250202101",
        "nama_lengkap" => "Salsa Bila",
        "divisi"       => "Acara",
        "role"         => "anggota",
        "password"     => "anggota123"
    )
);

$query = "INSERT INTO panitia (nim, nama_lengkap, divisi, role, password) VALUES (?, ?, ?, ?, ?)";
$stmt  = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}

foreach ($akun_awal as $akun) {
    $nim          = $akun["nim"];
    $nama_lengkap = $akun["nama_lengkap"];
    $divisi       = $akun["divisi"];
    $role         = $akun["role"];
    $password     = $akun["password"];
    $hash         = password_hash($password, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, "sssss", $nim, $nama_lengkap, $divisi, $role, $hash);

    if (mysqli_stmt_execute($stmt)) {
        echo "Berhasil dibuat: " . htmlspecialchars($nim) . " (" . htmlspecialchars($role) . ") — Password: " . htmlspecialchars($password) . "<br>";
    } elseif (mysqli_stmt_errno($stmt) === 1062) {
        echo "Sudah ada (dilewati): " . htmlspecialchars($nim) . "<br>";
    } else {
        echo "Gagal (" . htmlspecialchars($nim) . "): " . htmlspecialchars(mysqli_stmt_error($stmt)) . "<br>";
    }
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

echo "<br><a href='login.php'>Ke Halaman Login</a>";
