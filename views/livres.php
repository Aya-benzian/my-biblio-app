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
<h1>Gestion des Livres</h1>

<?php if ($message != '') {
    echo '<p><strong>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</strong></p>';
} ?>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
<h2>Ajouter un livre</h2>
<form method="POST" action="index.php?page=livres">
    <input name="titre" placeholder="Titre" required>
    <input name="auteur" placeholder="Auteur" required>
    <input name="genre" placeholder="Genre" required>
    <input name="description" placeholder="Description">
    <button name="ajouter_livre">Ajouter</button>
</form>
<?php endif; ?>

<h2>Liste des livres</h2>
<table>
    <tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Genre</th><th>Statut</th><th>Action</th></tr>
    <?php foreach ($livres as $l): ?>
    <tr>
        <td><?php echo htmlspecialchars($l['id'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($l['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($l['auteur'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($l['genre'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><span class="badge-<?php echo htmlspecialchars($l['statut'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($l['statut'], ENT_QUOTES, 'UTF-8'); ?></span></td>
        <td>
            <div class="action-cell">
            <?php if ($l['statut'] == 'disponible'): ?>
            <form method="POST" action="index.php?page=reservations" class="action-form">
                <input type="hidden" name="action" value="reserver">
                <input type="hidden" name="id_livre" value="<?php echo $l['id']; ?>">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <select name="id_user" required>
                    <option value="">Sélectionnez un utilisateur</option>
                    <?php foreach ($utilisateurs as $utilisateur) : ?>
                        <option value="<?php echo htmlspecialchars($utilisateur['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php else: // Member role ?>
                <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($_SESSION['user_id'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php endif; ?>
                <button type="submit">Réserver</button>
            </form>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <?php
                $stmt_check_reservations = $pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE livre_id = :id");
                $stmt_check_reservations->execute(['id' => $l['id']]);
                $row_reservations = $stmt_check_reservations->fetch(PDO::FETCH_ASSOC);

                if ($row_reservations['count'] == 0):
                ?>
                <form method="POST" action="index.php?page=livres" class="action-form">
                    <input type="hidden" name="supprimer_livre" value="1">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($l['id'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit">Supprimer</button>
                </form>
                <?php endif; ?>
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
