<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des réservations</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="container">
    <main>
        <section>
            <h1>Réservations</h1>
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Utilisateur</th>
                        <th>Date de réservation</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reservation['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($reservation['date_reservation'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <form action="index.php?page=reservations" method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="annuler">
                                    <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($reservation['id_user'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="id_livre" value="<?php echo htmlspecialchars($reservation['id_livre'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit">Annuler la réservation</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section>
            <h2>Nouvelle réservation</h2>
            <form action="index.php?page=reservations" method="post">
                <input type="hidden" name="action" value="reserver">
                <select name="id_livre" required>
                    <option value="">Sélectionnez un livre</option>
                    <?php foreach ($livres as $livre) : ?>
                        <?php if ($livre['statut'] == 'disponible') : ?>
                            <option value="<?php echo htmlspecialchars($livre['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                <select name="id_user" required>
                    <option value="">Sélectionnez un utilisateur</option>
                    <?php foreach ($utilisateurs as $utilisateur) : ?>
                        <option value="<?php echo htmlspecialchars($utilisateur['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Réserver</button>
            </form>
        </section>
    </main>
</div>
</body>

</html>
