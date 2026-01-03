<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['error'] = "❌ Anda harus login sebagai admin!";
    header("Location: ../admin/login.php");
    exit();
}

// Koneksi ke Database
$host = 'localhost';
$dbname = 'reservasi_resto'; 
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    $_SESSION['error'] = "❌ Koneksi database gagal!";
    header("Location: ../admin/dashboard.php");
    exit();
}

// Validasi Data dari Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari form
    $reservation_id = intval($_POST['id'] ?? 0);
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $reservation_date = $_POST['reservation_date'] ?? '';
    $reservation_time = $_POST['reservation_time'] ?? '';
    $total_guest = intval($_POST['total_guest'] ?? 1);
    $status = $_POST['status'] ?? 'pending';
    $notes = htmlspecialchars(trim($_POST['notes'] ?? ''));
    
    // Validasi sederhana
    $errors = [];
    
    if ($reservation_id <= 0) $errors[] = "ID reservasi tidak valid";
    if (empty($name)) $errors[] = "Nama harus diisi";
    if (empty($phone)) $errors[] = "Nomor telepon harus diisi";
    if (empty($reservation_date)) $errors[] = "Tanggal harus diisi";
    if (empty($reservation_time)) $errors[] = "Jam harus diisi";
    if ($total_guest < 1 || $total_guest > 20) $errors[] = "Jumlah tamu harus 1-20 orang";
    
    // Validasi status
    $allowed_statuses = ['pending', 'accepted', 'rejected'];
    if (!in_array($status, $allowed_statuses)) {
        $errors[] = "Status tidak valid";
    }
    
    // Validasi tanggal (tidak boleh hari kemarin)
    $today = date('Y-m-d');
    if ($reservation_date < $today) {
        $errors[] = "Tanggal reservasi tidak boleh hari kemarin";
    }
    
    // Validasi jam (10:00 - 22:00) - FUNGSI SEDERHANA
    if ($reservation_time < '10:00' || $reservation_time > '22:00') {
        $errors[] = "Jam harus antara 10:00 - 22:00";
    }
    
    // Jika ada error, kembali ke dashboard
    if (!empty($errors)) {
        $_SESSION['error'] = "❌ " . implode("<br>", $errors);
        header("Location: ../admin/dashboard.php?action=edit&id=" . $reservation_id);
        exit();
    }
    
    // UPDATE DATA DI DATABASE
    try {
        // Query SQL untuk update data
        $sql = "UPDATE reservations 
                SET name = :name, 
                    phone = :phone, 
                    reservation_date = :reservation_date, 
                    reservation_time = :reservation_time, 
                    total_guest = :total_guest,
                    status = :status,
                    notes = :notes,
                    updated_at = NOW()
                WHERE id = :id";
        
        // Prepare statement
        $stmt = $conn->prepare($sql);
        
        // Bind parameters (mencegah SQL injection)
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':reservation_date', $reservation_date);
        $stmt->bindParam(':reservation_time', $reservation_time);
        $stmt->bindParam(':total_guest', $total_guest, PDO::PARAM_INT);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':notes', $notes);
        $stmt->bindParam(':id', $reservation_id, PDO::PARAM_INT);
        
        // Execute query
        if ($stmt->execute()) {
            $_SESSION['success'] = "✅ Reservasi berhasil diupdate!<br>
                                   <strong>ID:</strong> $reservation_id<br>
                                   <strong>Nama:</strong> $name<br>
                                   <strong>Status:</strong> " . ucfirst($status);
        } else {
            $_SESSION['error'] = "❌ Gagal mengupdate data";
        }
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "❌ Error database: " . $e->getMessage();
    }
    
} else {
    // Jika bukan POST request
    $_SESSION['error'] = "❌ Metode request tidak valid";
}

// Redirect kembali ke dashboard admin
header("Location: ../admin/dashboard.php");
exit();
?>