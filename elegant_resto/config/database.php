<?php

class Database {
    private $host = 'localhost';
    private $db_name = 'reservasi_resto';
    private $username = 'root';
    private $password = '';
    private static $conn = null;

    // Singleton koneksi
    public static function connect() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=localhost;dbname=reservasi_resto;charset=utf8mb4",
                    "root",
                    "",
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                die("Koneksi database gagal: " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}

// Helper ambil koneksi //
function getDatabaseConnection() {
    return Database::connect();
}
