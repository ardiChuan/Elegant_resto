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
if (empty($_POST['id']) || empty($_POST['status'])) {
    $_SESSION['error'] = "Data tidak lengkap!";
    redirect('../admin/dashboard.php');
}

$id = intval(sanitize($_POST['id']));
$status = sanitize($_POST['status']);

// Validasi status
$allowed_statuses = [STATUS_PENDING, STATUS_ACCEPTED, STATUS_REJECTED];
if (!in_array($status, $allowed_statuses)) {
    $_SESSION['error'] = "Status tidak valid!";
    redirect('../admin/dashboard.php');
}

// Update status
if (updateReservationStatus($id, $status)) {
    $_SESSION['success'] = "Status reservasi berhasil diupdate!";
} else {
    $_SESSION['error'] = "Gagal mengupdate status reservasi!";
}

// Redirect kembali ke dashboard
redirect('../admin/dashboard.php');
?>