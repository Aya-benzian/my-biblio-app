<?php

checkAuth(); // Ensure user is logged in

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php?page=home');
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']); // Clear message after displaying

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['ajouter_user'])) {
        ajouterUser($pdo, $_POST['nom'], $_POST['prenom'], $_POST['email']);
        $_SESSION['message'] = 'Utilisateur ajouté !';
    }
    if (isset($_POST['supprimer_user'])) {
        supprimerUser($pdo, $_POST['id']);
        $_SESSION['message'] = 'Utilisateur supprimé !';
    }
    // Redirect to the same page to avoid form resubmission and display message
    header('Location: index.php?page=utilisateurs');
    exit;
}

$utilisateurs = getUtilisateurs($pdo);

// Load the view
require __DIR__ . '/../views/utilisateurs.php';
