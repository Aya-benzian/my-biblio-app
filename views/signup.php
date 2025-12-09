<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
    <div class="auth-container">
        <div class="form-card">
            <h1>Create Account</h1>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" action="index.php?page=signup">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <button type="submit">Sign Up</button>
            </form>

            <p class="auth-link">
                Already have an account? <a href="index.php?page=signin">Sign in here</a>.
            </p>
        </div>
    </div>
</body>
</html>
