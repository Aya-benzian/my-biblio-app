<?php

if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Please fill all the fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            $error = "User with this email already exists.";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $verification_code = bin2hex(random_bytes(16));


            $prenom = $username;
            $nom = '';

            $stmt = $pdo->prepare(
                "INSERT INTO utilisateurs (username, prenom, nom, email, password, verification_code, role) 
                 VALUES (:username, :prenom, :nom, :email, :password, :verification_code, :role)"
            );
            $stmt->execute([
                'username' => $username,
                'prenom' => $prenom,
                'nom' => $nom,
                'email' => $email,
                'password' => $password_hash,
                'verification_code' => $verification_code,
                'role' => 'user'
            ]);

            if (sendVerificationEmail($email, $username, $verification_code)) {
                header("Location: index.php?page=signin&message=Verification email sent. Please check your inbox.");
                exit();
            } else {
                $error = "Could not send verification email. Please contact support.";
                // Optionally, we can delete the user record here if the email fails
                $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE email = :email");
                $stmt->execute(['email' => $email]);
            }
        }
    }
}

// Load the view
require __DIR__ . '/../views/signup.php';
