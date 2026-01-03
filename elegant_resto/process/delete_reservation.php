<?php

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

// Hanya admin yang bisa akses
requireAdminLogin();

// Cek jika request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Invalid request method!";
    redirect('../admin/dashboard.php');
}

// Validasi input
if (empty($_POST['id'])) {
    $_SESSION['error'] = "ID reservasi tidak ditemukan!";
    redirect('../admin/dashboard.php');
}

$id = intval(sanitize($_POST['id']));

// Konfirmasi delete
if (deleteReservation($id)) {
    $_SESSION['success'] = "Reservasi berhasil dihapus!";
} else {
    $_SESSION['error'] = "Gagal menghapus reservasi!";
}

// Redirect kembali ke dashboard
redirect('../admin/dashboard.php');
?>