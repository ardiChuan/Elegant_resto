<?php

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
require_once __DIR__ . '/../config/database.php';
$conn = getDatabaseConnection();

// Cek jika request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil dan sanitasi data
    $name   = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone  = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $date   = $_POST['reservation_date'] ?? '';
    $time   = $_POST['reservation_time'] ?? '';
    $people = intval($_POST['total_guest'] ?? 0);
    $notes  = htmlspecialchars(trim($_POST['notes'] ?? ''));

    // Validasi
    $errors = [];
    
    if (empty($name)) $errors[] = "Nama harus diisi";
    if (empty($phone)) $errors[] = "Nomor telepon harus diisi";
    if (empty($date)) $errors[] = "Tanggal harus diisi";
    if (empty($time)) $errors[] = "Jam harus diisi";
    if ($people < 1 || $people > 20) $errors[] = "Jumlah tamu harus 1-20 orang";
    
    // Validasi telepon
    $clean_phone = preg_replace('/[^0-9+]/', '', $phone);
    if (!preg_match('/^(\+62|62|0)8[1-9][0-9]{6,12}$/', $clean_phone)) {
        $errors[] = "Format nomor telepon tidak valid";
    }
    
    // Validasi tanggal
    $today = date('Y-m-d');
    if ($date < $today) {
        $errors[] = "Tanggal reservasi tidak boleh hari kemarin";
    }
    
    // Validasi jam
    if ($time < '10:00' || $time > '22:00') {
        $errors[] = "Jam harus antara 10:00 - 22:00";
    }
    
    // Untuk hari ini, cek jam tidak boleh sudah lewat
    if ($date == $today) {
        $current_time = date('H:i');
        if ($time < $current_time) {
            $errors[] = "Untuk hari ini, jam reservasi tidak boleh sudah lewat";
        }
    }
    
    // Jika ada error
    if (!empty($errors)) {
        $_SESSION['error'] = "❌ " . implode("<br>❌ ", $errors);
        $_SESSION['form_data'] = $_POST;
        header("Location: ../index.php");
        exit();
    }
    
    // SIMPAN KE DATABASE
    try {
        $sql = "INSERT INTO reservations 
                (name, phone, reservation_date, reservation_time, total_guest, notes, status) 
                VALUES 
                (:name, :phone, :date, :time, :people, :notes, 'pending')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time', $time);
        $stmt->bindParam(':people', $people, PDO::PARAM_INT);
        $stmt->bindParam(':notes', $notes);
        
        if ($stmt->execute()) {
            // Ambil ID yang baru saja diinsert
            $reservation_id = $conn->lastInsertId();
            
            // Generate booking code
            $booking_code = 'BOOK-' . strtoupper(substr(md5($reservation_id), 0, 8));
            
            $update = $conn->prepare("
                UPDATE reservations 
                SET booking_code = :booking_code 
                WHERE id = :id
            ");
            $update->execute([
                ':booking_code' => $booking_code,
                ':id' => $reservation_id
            ]);
            // Simpan data untuk struk
            $_SESSION['booking_data'] = [
                'id' => $reservation_id,
                'booking_code' => $booking_code,
                'name' => $name,
                'phone' => $phone,
                'date' => $date,
                'time' => $time,
                'people' => $people,
                'notes' => $notes
            ];
            
            // Pesan sukses dengan booking code
            $_SESSION['success'] = "
                <strong>Kode Booking Anda:</strong> <span style='background: #FF6B6B; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold;'>$booking_code</span><br><br>
                
                Data Anda telah disimpan.<br>
                Admin akan menghubungi Anda dalam 1x24 jam untuk konfirmasi.<br><br>
                
                <em><small>Simpan kode booking ini untuk referensi.</small></em>
            ";
            
        } else {
            $_SESSION['error'] = "❌ Gagal menyimpan data ke database";
            $_SESSION['form_data'] = $_POST;
        }
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "❌ Error database: " . $e->getMessage();
        $_SESSION['form_data'] = $_POST;
    }
    
} else {
    $_SESSION['error'] = "❌ Metode request tidak valid";
}

// Redirect kembali ke halaman utama
header("Location: ../index.php");
exit();
?>