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
<h1>Gestion des Prêts</h1>

<?php if ($message != '') {
    echo '<p><strong>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</strong></p>';
} ?>

<h2>Emprunter un livre</h2>
<form method="POST" action="index.php?page=prets">
    Utilisateur:
    <select name="id_user" required>
        <option value="">--Choisir--</option>
        <?php foreach ($utilisateurs as $u) {
            echo '<option value="'.htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($u['prenom'], ENT_QUOTES, 'UTF-8').' '.htmlspecialchars($u['nom'], ENT_QUOTES, 'UTF-8').'</option>';
        } ?>
    </select>
    Livre:
    <select name="id_livre" required>
        <option value="">--Choisir--</option>
        <?php foreach ($livres as $l) {
            if ($l['statut'] == 'disponible' || $l['statut'] == 'reservé') {
                $status = ($l['statut'] == 'reservé') ? ' (reservé)' : '';
                echo '<option value="'.htmlspecialchars($l['id'], ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($l['titre'], ENT_QUOTES, 'UTF-8').$status.'</option>';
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
        <td><?php echo htmlspecialchars($e['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($e['prenom'], ENT_QUOTES, 'UTF-8').' '.htmlspecialchars($e['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($e['date_emprunt'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td>
            <form method="POST" action="index.php?page=prets" style="display:inline;">
                <input type="hidden" name="retourner" value="1">
                <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($e['id_user'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="id_livre" value="<?php echo htmlspecialchars($e['id_livre'], ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit">Retourner</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
