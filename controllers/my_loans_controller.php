<?php

checkAuth(); // Ensure user is logged in

if ($_SESSION['role'] !== 'user') {
    header('Location: index.php?page=home');
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$myEmprunts = getEmpruntsDetails($pdo, $_SESSION['user_id']);

// Load the view
require __DIR__ . '/../views/my_loans.php';
