<?php

checkAuth(); // Ensure user is logged in

if ($_SESSION['role'] !== 'user') {
    header('Location: index.php?page=home');
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'annuler') {
        annulerReservation($pdo, $_SESSION['user_id'], $_POST['id_livre']);
        $_SESSION['message'] = 'Réservation annulée !';
    }
    header('Location: index.php?page=my_reservations');
    exit;
}

$myReservations = getReservationsDetails($pdo, $_SESSION['user_id']);

// Load the view
require __DIR__ . '/../views/my_reservations.php';
