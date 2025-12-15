<nav class="navbar">
    <a href="index.php?page=home" class="nav-brand">BiblioApp</a>
    <ul class="nav-links">
        <li><a href="index.php?page=home">Accueil</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="index.php?page=livres">Gérer Livres</a></li>
                <li><a href="index.php?page=utilisateurs">Gérer Utilisateurs</a></li>
                <li><a href="index.php?page=prets">Gérer Prêts</a></li>
                <li><a href="index.php?page=reservations">Gérer Réservations</a></li>
            <?php else: ?>
                <li><a href="index.php?page=livres">Voir Livres</a></li>
                <li><a href="index.php?page=my_loans">Mes Emprunts</a></li> <!-- New page for users -->
                <li><a href="index.php?page=my_reservations">Mes Réservations</a></li> <!-- New page for users -->
            <?php endif; ?>
            <li><a href="index.php?page=signout">Déconnexion</a></li>
        <?php else: ?>
            <li><a href="index.php?page=signin">Connexion</a></li>
            <li><a href="index.php?page=signup">Inscription</a></li>
        <?php endif; ?>
    </ul>
</nav>
