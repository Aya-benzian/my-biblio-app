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
<h1>Gestion des Utilisateurs</h1>

<?php if ($message != '') {
    echo '<p><strong>'.htmlspecialchars($message).'</strong></p>';
} ?>

<h2>Ajouter un utilisateur</h2>
<form method="POST" action="index.php?page=utilisateurs">
    <input name="nom" placeholder="Nom" required>
    <input name="prenom" placeholder="Prénom" required>
    <input name="email" placeholder="Email" required>
    <button name="ajouter_user">Ajouter</button>
</form>

<h2>Liste des utilisateurs</h2>
<table>
    <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Livres empruntés</th><th>Livres réservés</th><th>Action</th></tr>
    <?php foreach ($utilisateurs as $u): ?>
    <tr>
        <td><?php echo htmlspecialchars($u['id']); ?></td>
        <td><?php echo htmlspecialchars($u['nom']); ?></td>
        <td><?php echo htmlspecialchars($u['prenom']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['livres_empruntes']); ?></td>
        <td><?php echo htmlspecialchars($u['livres_reserves']); ?></td>
        <td>
            <?php if ($u['livres_empruntes'] == 0 && $u['livres_reserves'] == 0): ?>
            <form method="POST" action="index.php?page=utilisateurs" style="display:inline;">
                <input type="hidden" name="supprimer_user" value="1">
                <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                <button type="submit">Supprimer</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
