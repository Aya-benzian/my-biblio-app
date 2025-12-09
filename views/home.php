<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>📚 Gestion de Bibliothèque</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php?page=home" class="nav-brand">BiblioApp</a>
    <ul class="nav-links">
        <li><a href="index.php?page=home">Accueil</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="index.php?page=livres">Livres</a></li>
            <li><a href="index.php?page=utilisateurs">Utilisateurs</a></li>
            <li><a href="index.php?page=prets">Prêts</a></li>
            <li><a href="index.php?page=reservations">Réservations</a></li>
            <li><a href="index.php?page=signout">Sign Out</a></li>
        <?php else: ?>
            <li><a href="index.php?page=signin">Sign In</a></li>
            <li><a href="index.php?page=signup">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>
<div class="container">
<?php
if (isset($_SESSION['error_message'])) {
    echo '<div class="error-message">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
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