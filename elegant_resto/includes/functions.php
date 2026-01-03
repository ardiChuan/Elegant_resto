<?php

// Pastikan constants.php di-load pertama
require_once __DIR__ . '/../config/constants.php';
// Kemudian database.php
require_once __DIR__ . '/../config/database.php';

/* Validasi nomor telepon Indonesia */
function validatePhone($phone) {
    // Hapus spasi dan karakter khusus
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    
    // Pattern untuk nomor Indonesia
    $pattern = '/^(\+62|62|0)8[1-9][0-9]{6,12}$/';
    return preg_match($pattern, $phone);
}

/* Validasi tanggal reservasi (tidak boleh hari kemarin)*/
function validateReservationDate($date) {
    $today = date('Y-m-d');
    return $date >= $today;
}

/* Format tanggal Indonesia */
function formatIndonesianDate($date) {
    $months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $day = date('d', strtotime($date));
    $month = $months[date('n', strtotime($date)) - 1];
    $year = date('Y', strtotime($date));
    
    return $day . ' ' . $month . ' ' . $year;
}

/* Validasi jam reservasi (10:00 - 22:00) */
function validateReservationTime($time) {
    $opening_hour = "10:00";
    $closing_hour = "22:00";
    return ($time >= $opening_hour && $time <= $closing_hour);
}

/* Get status label dengan warna */
function getStatusLabel($status) {
    $labels = [
        'pending' => '<span style="background: #ffc107; color: #212529; padding: 3px 8px; border-radius: 4px; font-size: 12px;">Pending</span>',
        'accepted' => '<span style="background: #28a745; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px;">Diterima</span>',
        'rejected' => '<span style="background: #dc3545; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px;">Ditolak</span>'
    ];
    return $labels[$status] ?? '<span style="background: #6c757d; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px;">Unknown</span>';
}

/* Add new reservation */
function addReservation($data) {
    try {
        $db = getDatabaseConnection();
        $sql = "INSERT INTO reservations (name, phone, reservation_date, reservation_time, total_guest, notes) 
                VALUES (:name, :phone, :reservation_date, :reservation_time, :total_guest, :notes)";
        
        $stmt = $db->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':name', sanitize($data['name']));
        $stmt->bindParam(':phone', sanitize($data['phone']));
        $stmt->bindParam(':reservation_date', sanitize($data['reservation_date']));
        $stmt->bindParam(':reservation_time', sanitize($data['reservation_time']));
        $stmt->bindParam(':total_guest', $data['total_guest'], PDO::PARAM_INT);
        $stmt->bindParam(':notes', sanitize($data['notes'] ?? ''));
        
        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        return false;
    } catch (PDOException $e) {
        error_log("Error adding reservation: " . $e->getMessage());
        return false;
    }
}

/* Get all reservations */
function getAllReservations() {
    try {
        $db = getDatabaseConnection();
        $sql = "SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting reservations: " . $e->getMessage());
        return [];
    }
}

/* Get reservation by ID */
function getReservationById($id) {
    try {
        $db = getDatabaseConnection();
        $sql = "SELECT * FROM reservations WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting reservation by ID: " . $e->getMessage());
        return null;
    }
}

/* Update reservation status */
function updateReservationStatus($id, $status) {
    try {
        $db = getDatabaseConnection();
        $sql = "UPDATE reservations SET status = :status WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error updating reservation status: " . $e->getMessage());
        return false;
    }
}

/* Delete reservation */
function deleteReservation($id) {
    try {
        $db = getDatabaseConnection();
        $sql = "DELETE FROM reservations WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error deleting reservation: " . $e->getMessage());
        return false;
    }
}

/* Admin authentication */
function authenticateAdmin($username, $password) {
    try {
        $db = getDatabaseConnection();
        $sql = "SELECT * FROM admin WHERE username = :username";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':username', sanitize($username));
        $stmt->execute();
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Error authenticating admin: " . $e->getMessage());
        return false;
    }
}

/* Get today's reservations */
function getTodaysReservations() {
    try {
        $db = getDatabaseConnection();
        $today = date('Y-m-d');
        $sql = "SELECT * FROM reservations WHERE reservation_date = :today ORDER BY reservation_time ASC";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':today', $today);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting today's reservations: " . $e->getMessage());
        return [];
    }
}

/* Count reservations by status */
function countReservationsByStatus($status = null) {
    try {
        $db = getDatabaseConnection();
        
        if ($status) {
            $sql = "SELECT COUNT(*) as count FROM reservations WHERE status = :status";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':status', $status);
        } else {
            $sql = "SELECT COUNT(*) as count FROM reservations";
            $stmt = $db->prepare($sql);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    } catch (PDOException $e) {
        error_log("Error counting reservations: " . $e->getMessage());
        return 0;
    }
}
?>