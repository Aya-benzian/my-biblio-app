<?php

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: index.php?page=admin');
    exit();
}

// 1. Get Data
$total_livres = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
$total_utilisateurs = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$total_emprunts = $pdo->query("SELECT COUNT(*) FROM emprunts")->fetchColumn();
$total_reservations = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();

// 2. Load the View
require __DIR__ . '/../views/home.php';
