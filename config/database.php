<?php
// ================= DATABASE CONFIGURATION =================
// Default XAMPP settings: host=localhost, user=root, password=""
define('DB_HOST', 'localhost');
define('DB_NAME', 'realestate_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL of the project as it sits in htdocs, e.g. http://localhost/realestate
define('BASE_URL', 'http://localhost/realestate-platform');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage() . "<br>Make sure XAMPP's MySQL is running and you imported database.sql.");
}
