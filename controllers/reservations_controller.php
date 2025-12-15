<?php

checkAuth(); // Ensure user is logged in

// For members, redirect if they try to access this page directly to manage others' reservations
if ($_SESSION['role'] !== 'admin' && !isset($_POST['action'])) {
    header('Location: index.php?page=home'); // Redirect members to home for now
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = ($_SESSION['role'] === 'admin' && isset($_POST['id_user'])) ? $_POST['id_user'] : $_SESSION['user_id'];

    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'reserver') {
            reserverLivre($pdo, $userId, $_POST['id_livre']);
            $_SESSION['message'] = 'Livre reservé !';
        } elseif ($_POST['action'] == 'annuler') {
            annulerReservation($pdo, $userId, $_POST['id_livre']);
            $_SESSION['message'] = 'Reservation annulé !';
        }
    }
    // Redirect based on role after action
    if ($_SESSION['role'] === 'admin') {
        header('Location: index.php?page=reservations');
    } else {
        header('Location: index.php?page=livres'); // Members go back to livres after reservation/cancellation
    }
    exit;
}

// This part will only be reached by admins (due to the redirect above for members)
$reservations = getReservationsDetails($pdo);
$utilisateurs = getUtilisateurs($pdo);
$livres = getLivres($pdo);

// Load the view
require __DIR__ . '/../views/reservations.php';
