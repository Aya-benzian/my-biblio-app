<?php

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=signin');
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php?page=home');
    exit();
}

require_once __DIR__ . '/../views/admin.php';
