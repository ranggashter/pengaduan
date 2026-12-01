<?php
session_start();

// Jika sudah login, redirect ke dashboard sesuai role
if (!empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Pengaduan Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="login-wrap d-flex justify-content-center align-items-center">
    <div class="card login-card">
        <div class="card-body">
            <div class="login-brand">
                <span class="brand-mark" aria-hidden="true">PS</span>
                <h1>Sistem Pengaduan</h1>
                <p>SMK PGRI 2 Ponorogo</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 mb-3"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="proses_login.php" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required maxlength="50" autofocus placeholder="Masukkan username">
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required maxlength="255" placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Gunakan akun yang telah disediakan oleh sekolah.
            </p>
        </div>
    </div>
</div>
</body>
</html>