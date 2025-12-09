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
<h1>Gestion des Livres</h1>

<?php if ($message != '') {
    echo '<p><strong>'.htmlspecialchars($message).'</strong></p>';
} ?>

<h2>Ajouter un livre</h2>
<form method="POST" action="index.php?page=livres">
    <input name="titre" placeholder="Titre" required>
    <input name="auteur" placeholder="Auteur" required>
    <input name="genre" placeholder="Genre" required>
    <input name="description" placeholder="Description">
    <button name="ajouter_livre">Ajouter</button>
</form>

<h2>Liste des livres</h2>
<table>
    <tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Genre</th><th>Statut</th><th>Action</th></tr>
    <?php foreach ($livres as $l): ?>
    <tr>
        <td><?php echo htmlspecialchars($l['id']); ?></td>
        <td><?php echo htmlspecialchars($l['titre']); ?></td>
        <td><?php echo htmlspecialchars($l['auteur']); ?></td>
        <td><?php echo htmlspecialchars($l['genre']); ?></td>
        <td><span class="badge-<?php echo htmlspecialchars($l['statut']); ?>"><?php echo htmlspecialchars($l['statut']); ?></span></td>
        <td>
            <div class="action-cell">
            <?php if ($l['statut'] == 'disponible'): ?>
            <form method="POST" action="index.php?page=reservations" class="action-form">
                <input type="hidden" name="action" value="reserver">
                <input type="hidden" name="id_livre" value="<?php echo $l['id']; ?>">
                <select name="id_user" required>
                    <option value="">Sélectionnez un utilisateur</option>
                    <?php foreach ($utilisateurs as $utilisateur) : ?>
                        <option value="<?php echo $utilisateur['id']; ?>">
                            <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Réserver</button>
            </form>
            <?php
            $stmt_check_reservations = $pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE livre_id = :id");
            $stmt_check_reservations->execute(['id' => $l['id']]);
            $row_reservations = $stmt_check_reservations->fetch(PDO::FETCH_ASSOC);

            if ($row_reservations['count'] == 0):
            ?>
            <form method="POST" action="index.php?page=livres" class="action-form">
                <input type="hidden" name="supprimer_livre" value="1">
                <input type="hidden" name="id" value="<?php echo $l['id']; ?>">
                <button type="submit">Supprimer</button>
            </form>
            <?php endif; ?>
            <?php endif; ?>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
