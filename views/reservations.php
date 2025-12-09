<!DOCTYPE html>
<html>

<head>
    <title>Gestion des réservations</title>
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
                            <td><?php echo htmlspecialchars($reservation['titre']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['date_reservation']); ?></td>
                            <td>
                                <form action="index.php?page=reservations" method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="annuler">
                                    <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($reservation['id_user']); ?>">
                                    <input type="hidden" name="id_livre" value="<?php echo htmlspecialchars($reservation['id_livre']); ?>">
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
                            <option value="<?php echo htmlspecialchars($livre['id']); ?>">
                                <?php echo htmlspecialchars($livre['titre']); ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                <select name="id_user" required>
                    <option value="">Sélectionnez un utilisateur</option>
                    <?php foreach ($utilisateurs as $utilisateur) : ?>
                        <option value="<?php echo htmlspecialchars($utilisateur['id']); ?>">
                            <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?>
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
