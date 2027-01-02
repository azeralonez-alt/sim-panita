<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("location: data_tugas.php");
    exit;
}

$login_error = "";
if (isset($_SESSION['login_error'])) {
    $login_error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login [SIM-PANITIA] </title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>SIM-PANITIA</h1>
        <p class="subtitle">Masuk dengan NIM dan password panitia</p>

        <?php if ($login_error !== "") { ?>
            <p class="alert alert-gagal"><?= htmlspecialchars($login_error); ?></p>
        <?php } ?>

        <form action="proses_login.php" method="POST">
            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" maxlength="20" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
</body>
</html>
