<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="container">
    <h1>Mes Réservations</h1>

    <?php if ($message != '') {
        echo '<p><strong>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</strong></p>';
    } ?>

    <?php if (empty($myReservations)): ?>
        <p>Vous n'avez actuellement aucune réservation.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date de réservation</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myReservations as $reservation) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($reservation['date_reservation'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <form action="index.php?page=my_reservations" method="post" style="display:inline;">
                                <input type="hidden" name="action" value="annuler">
                                <input type="hidden" name="id_livre" value="<?php echo htmlspecialchars($reservation['id_livre'], ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($reservation['id_user'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit">Annuler la réservation</button>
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
