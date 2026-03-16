<?php
session_start();

function checkLogin($requiredRole = null) {
    // Jika belum login
    if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || !isset($_SESSION['id_user'])) {
        echo "<script>alert('Anda belum login!'); window.location='../../login.php';</script>";
        exit;
    }

    // Jika role tidak sesuai (kalau dibutuhkan)
    if ($requiredRole && $_SESSION['role'] !== $requiredRole) {
        echo "<script>alert('Akses ditolak!'); window.location='../../login.php';</script>";
        exit;
    }

    // Kembalikan array user (optional)
    return [
        'Username' => $_SESSION['username'],
        'Role' => $_SESSION['role'],
        'IdUsers' => $_SESSION['id_user']
    ];
}
