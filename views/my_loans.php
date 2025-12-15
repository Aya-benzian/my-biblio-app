<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Emprunts</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="container">
    <h1>Mes Emprunts</h1>

    <?php if ($message != '') {
        echo '<p><strong>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</strong></p>';
    } ?>

    <?php if (empty($myEmprunts)): ?>
        <p>Vous n'avez actuellement aucun livre emprunté.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date d'emprunt</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myEmprunts as $emprunt) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($emprunt['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <form method="POST" action="index.php?page=my_loans" style="display:inline;">
                                <input type="hidden" name="action" value="retourner">
                                <input type="hidden" name="id_livre" value="<?php echo htmlspecialchars($emprunt['id_livre'], ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($emprunt['id_user'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" disabled title="Veuillez retourner le livre physiquement à la bibliothèque">Retourner</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
