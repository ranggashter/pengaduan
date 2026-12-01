<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

// Redirect sesuai role
switch ($_SESSION['role'] ?? '') {
    case 'pelapor':
        header('Location: pelapor/dashboard.php');
        break;
    case 'petugas':
        header('Location: petugas/dashboard.php');
        break;
    case 'admin':
        header('Location: admin/dashboard.php');
        break;
    default:
        // Role tidak dikenal → paksa logout
        session_destroy();
        header('Location: auth/login.php');
        exit;
}