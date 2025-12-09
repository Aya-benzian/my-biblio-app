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
<h1>Gestion des Prêts</h1>

<?php if ($message != '') {
    echo '<p><strong>'.htmlspecialchars($message).'</strong></p>';
} ?>

<h2>Emprunter un livre</h2>
<form method="POST" action="index.php?page=prets">
    Utilisateur:
    <select name="id_user" required>
        <option value="">--Choisir--</option>
        <?php foreach ($utilisateurs as $u) {
            echo '<option value="'.htmlspecialchars($u['id']).'">'.htmlspecialchars($u['prenom']).' '.htmlspecialchars($u['nom']).'</option>';
        } ?>
    </select>
    Livre:
    <select name="id_livre" required>
        <option value="">--Choisir--</option>
        <?php foreach ($livres as $l) {
            if ($l['statut'] == 'disponible' || $l['statut'] == 'reservé') {
                $status = ($l['statut'] == 'reservé') ? ' (reservé)' : '';
                echo '<option value="'.htmlspecialchars($l['id']).'">'.htmlspecialchars($l['titre']).$status.'</option>';
            }
        } ?>
    </select>
    <button name="emprunter">Emprunter</button>
</form>

<h2>Prêts en cours</h2>
<table>
    <tr><th>Livre</th><th>Emprunté par</th><th>Date d'emprunt</th><th>Action</th></tr>
    <?php foreach ($emprunts as $e): ?>
    <tr>
        <td><?php echo htmlspecialchars($e['titre']); ?></td>
        <td><?php echo htmlspecialchars($e['prenom']).' '.htmlspecialchars($e['nom']); ?></td>
        <td><?php echo htmlspecialchars($e['date_emprunt']); ?></td>
        <td>
            <form method="POST" action="index.php?page=prets" style="display:inline;">
                <input type="hidden" name="retourner" value="1">
                <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($e['id_user']); ?>">
                <input type="hidden" name="id_livre" value="<?php echo htmlspecialchars($e['id_livre']); ?>">
                <button type="submit">Retourner</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
