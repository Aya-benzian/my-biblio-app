<?php

require_once __DIR__ . '/../connection.php'; // Ensure connection is available for database operations

if (isset($_GET['code'])) {
    $verification_code = $_GET['code'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE verification_code = :verification_code");
    $stmt->execute(['verification_code' => $verification_code]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET verified = 1, verification_code = NULL WHERE id = :id");
        $stmt->execute(['id' => $user['id']]);
        header("Location: index.php?page=signin&message=Email verified successfully. You can now sign in.");
    } else {
        header("Location: index.php?page=signup&error=Invalid verification code.");
    }
} else {
    header("Location: index.php?page=signup&error=Invalid verification link.");
}
exit(); // Ensure script terminates after redirect
