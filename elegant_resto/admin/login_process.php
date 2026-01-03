<?php
session_start();

// Cek jika request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Metode request tidak valid!";
    header("Location: login.php");
    exit();
}

// Validasi input
if (empty($_POST['username']) || empty($_POST['password'])) {
    $_SESSION['error'] = "Username dan password harus diisi!";
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username']);
$password = $_POST['password'];

// Koneksi database
$host = 'localhost';
$dbname = 'reservasi_resto';
$db_username = 'root';
$db_password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $db_username, $db_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Cek user di database
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Set session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['login_time'] = time();
            
            // Remember me
            if (isset($_POST['remember'])) {
                setcookie('admin_remember', $admin['id'], time() + (86400 * 30), "/"); // 30 days
            }
            
            $_SESSION['success'] = "Login berhasil! Selamat datang " . htmlspecialchars($admin['username']);
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Password salah!";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
        header("Location: login.php");
        exit();
    }
    
} catch(PDOException $e) {
    $_SESSION['error'] = "Error database: " . $e->getMessage();
    header("Location: login.php");
    exit();
}