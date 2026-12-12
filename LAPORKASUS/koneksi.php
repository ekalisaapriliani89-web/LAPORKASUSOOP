<?php
namespace App;

use PDO;
use PDOException;

class Koneksi {
    private static $host = "localhost";
    private static $dbname = "dblaporkasusekalisa";
    private static $user = "root";
    private static $pass = "";
    private static $conn = null;

    public static function getConnection(): PDO {
        if (self::$conn === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4";
                self::$conn = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]);
            } catch (PDOException $e) {
                die("Koneksi Database Gagal: " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}