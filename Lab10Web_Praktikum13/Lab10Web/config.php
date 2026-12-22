<?php
// Pengaturan database lokal (XAMPP default)
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'db_lab10web';

class Database {
    public mysqli $conn;

    public function __construct(string $host, string $user, string $pass, string $dbname) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($host, $user, $pass, $dbname);
        $this->conn->set_charset('utf8mb4');
    }
}

$db = new Database($host, $user, $pass, $dbname);
