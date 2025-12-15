<?php

checkAuth(); // Ensure user is logged in

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php?page=home');
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['emprunter'])) {
        emprunterLivre($pdo, $_POST['id_user'], $_POST['id_livre']);
        $_SESSION['message'] = 'Livre emprunté !';
    }
    if (isset($_POST['retourner'])) {
        retournerLivre($pdo, $_POST['id_user'], $_POST['id_livre']);
        $_SESSION['message'] = 'Livre retourné !';
    }

    header('Location: index.php?page=prets');
    exit;
}

$livres = getLivres($pdo);
$utilisateurs = getUtilisateurs($pdo);
$emprunts = getEmpruntsDetails($pdo);

// Load the view
require __DIR__ . '/../views/prets.php';
