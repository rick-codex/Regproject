<?php
// db.php — MySQL connection

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $host    = 'localhost';
        $dbname  = 'login_system';      // ← must match your SQL file
        $username = 'root';
        $password = '';

        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}