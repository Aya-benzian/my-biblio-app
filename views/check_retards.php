<?php
require_once 'connection.php';
require_once 'fonctions.php';

$emprunts = getEmpruntsDetails($pdo);

foreach ($emprunts as $emprunt) {
    $date_emprunt = new DateTime($emprunt['date_emprunt']);
    $today = new DateTime();
    $interval = $today->diff($date_emprunt);
    $jours_de_retard = $interval->days;

    if ($jours_de_retard > 5) {
        $utilisateur = getUserById($pdo, $emprunt['id_user']);
        $livre = getLivreById($pdo, $emprunt['id_livre']);

        sendOverdueReminderEmail($utilisateur['email'], $utilisateur['prenom'] . ' ' . $utilisateur['nom'], $livre['titre']);
    }
}
