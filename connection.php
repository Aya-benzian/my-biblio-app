<?php

require_once __DIR__ . '/models/fonctions.php';

$db_host = 'sql106.infinityfree.com';
$db_name = 'if0_40619577_biblioapp_db';
$db_user = 'if0_40619577';
$db_password = 'Cdpf90909090';

try {
    $pdo = new PDO("mysql:host=" . $db_host . ";dbname=" . $db_name . ";charset=utf8mb4", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    handleError("Database connection failed. Please try again later.", "Database connection failed: " . $e->getMessage());
}
