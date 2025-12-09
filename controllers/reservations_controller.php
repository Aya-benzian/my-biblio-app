<?php

checkAuth(); // Ensure user is logged in

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'reserver') {
            reserverLivre($pdo, $_POST['id_user'], $_POST['id_livre']);
            $_SESSION['message'] = 'Livre reservé !';
        } elseif ($_POST['action'] == 'annuler') {
            annulerReservation($pdo, $_POST['id_user'], $_POST['id_livre']);

            $_SESSION['message'] = 'Reservation annulé !';
        }
    }
    header('Location: index.php?page=reservations');
    exit;
}

$reservations = getReservationsDetails($pdo);
$utilisateurs = getUtilisateurs($pdo);
$livres = getLivres($pdo);

// Load the view
require __DIR__ . '/../views/reservations.php';
