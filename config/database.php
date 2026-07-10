<?php

require_once __DIR__ . '/config.php';

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'emu_japan');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);

$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

if ($conn->connect_error) {
    die("Koneksi database gagal : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");