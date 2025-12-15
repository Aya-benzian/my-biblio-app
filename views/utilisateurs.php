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
<h1>Gestion des Utilisateurs</h1>

<?php if ($message != '') {
    echo '<p><strong>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</strong></p>';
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
        <td><?php echo htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($u['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($u['prenom'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($u['livres_empruntes'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($u['livres_reserves'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td>
            <?php if ($u['livres_empruntes'] == 0 && $u['livres_reserves'] == 0): ?>
            <form method="POST" action="index.php?page=utilisateurs" style="display:inline;">
                <input type="hidden" name="supprimer_user" value="1">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8'); ?>">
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
