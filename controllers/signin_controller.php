<?php

if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill all the fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['verified']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php?page=home");
                exit();
            } else {
                $error = "Please verify your email first.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

// Load the view
require __DIR__ . '/../views/signin.php';
