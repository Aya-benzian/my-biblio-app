<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>📚 Gestion de Bibliothèque</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="container">
<?php
if (isset($_SESSION['error_message'])) {
    echo '<div class="error-message">' . htmlspecialchars($_SESSION['error_message'], ENT_QUOTES, 'UTF-8') . '</div>';
    unset($_SESSION['error_message']); // Clear the message after displaying it
}
?>
<div class="hero">
    <h1>Bienvenue sur BiblioApp</h1>
    <p>Votre solution moderne pour une gestion de bibliothèque simple et efficace.</p>
    <a href="<?php echo isset($_SESSION['user_id']) ? 'index.php?page=livres' : 'index.php?page=signin'; ?>" class="cta-button">Voir les livres</a>
</div>


<div class="home-stats">
    <div class="stat-card">
        <div class="stat-icon">📖</div>
        <h3>Livres</h3>
        <p class="stat-number"><?php echo $total_livres; ?></p>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <h3>Utilisateurs</h3>
        <p class="stat-number"><?php echo $total_utilisateurs; ?></p>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔄</div>
        <h3>Prêts en cours</h3>
        <p class="stat-number"><?php echo $total_emprunts; ?></p>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <h3>Réservations</h3>
        <p class="stat-number"><?php echo $total_reservations; ?></p>
    </div>
</div>
</div>
</body>
</html>