<?php

checkAuth(); // Ensure user is logged in

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']); // Clear message after displaying

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_SESSION['role'] !== 'admin') {
        header('Location: index.php?page=home');
        exit();
    }
    if (isset($_POST['ajouter_livre'])) {
        ajouterLivre($pdo, $_POST['titre'], $_POST['auteur'], $_POST['genre'], $_POST['description']);
        $_SESSION['message'] = 'Livre ajouté avec succès !';
    }
    if (isset($_POST['supprimer_livre'])) {
        supprimerLivre($pdo, $_POST['id']);
        $_SESSION['message'] = 'Livre supprimé !';
    }
    header('Location: index.php?page=livres');
    exit;
}

$livres = getLivres($pdo);
$utilisateurs = getUtilisateurs($pdo); // Needed for reservation form in the view

// Load the view
require __DIR__ . '/../views/livres.php';
