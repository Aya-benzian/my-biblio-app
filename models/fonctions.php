<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendEmail($to, $subject, $body)
{

    $smtp_host = 'smtp.gmail.com';
    $smtp_user = 'aya012255@gmail.com';
    $smtp_pass = 'ekdg gfdc hram byzf';
    $smtp_port = 587;
    $smtp_encryption = PHPMailer::ENCRYPTION_STARTTLS;

    $from_email = 'aya012255@gmail.com';
    $from_name = 'BiblioApp';

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = $smtp_host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtp_user;
        $mail->Password   = $smtp_pass;
        $mail->SMTPSecure = $smtp_encryption;
        $mail->Port       = $smtp_port;

        //Recipients
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($to);

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log the detailed error message instead of just returning false
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

function sendVerificationEmail($to, $username, $verification_code)
{
    $verification_link = "http://" . $_SERVER['HTTP_HOST'] . "/index.php?page=verify&code=" . $verification_code;
    $subject = "Email Verification for BiblioApp";
    $body = "
        <html>
            <head>
                <title>Email Verification</title>
            </head>
            <body>
                <p>Hello " . htmlspecialchars($username) . ",</p>
                <p>Thank you for registering with BiblioApp. Please click on the link below to verify your email address:</p>
                <p><a href='" . $verification_link . "'>Verify My Email</a></p>
                <p>If you did not register for this account, you can ignore this email.</p>
                <p>Best regards,</p>
                <p>The BiblioApp Team</p>
            </body>
        </html>
    ";
    return sendEmail($to, $subject, $body);
}

function sendOverdueReminderEmail($to, $username, $book_title)
{
    $subject = "Overdue Book Reminder from BiblioApp";
    $body = "
        <html>
            <head>
                <title>Overdue Book Reminder</title>
            </head>
            <body>
                <p>Hello " . htmlspecialchars($username) . ",</p>
                <p>This is a reminder that the book \"" . htmlspecialchars($book_title) . "\" you borrowed from BiblioApp is overdue.</p>
                <p>Please return it as soon as possible.</p>
                <p>Thank you,</p>
                <p>The BiblioApp Team</p>
            </body>
        </html>
    ";
    return sendEmail($to, $subject, $body);
}

function checkAuth()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?page=signin");
        exit();
    }
}

function getLivres($pdo)
{
    $stmt = $pdo->query("SELECT * FROM livres ORDER BY titre");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLivreById($pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ajouterLivre($pdo, $titre, $auteur, $genre, $desc)
{
    $stmt = $pdo->prepare("INSERT INTO livres (titre, auteur, genre, description, statut) VALUES (:titre, :auteur, :genre, :description, 'disponible')");
    $stmt->execute([
        'titre' => $titre,
        'auteur' => $auteur,
        'genre' => $genre,
        'description' => $desc
    ]);
}

function supprimerLivre($pdo, $id)
{
    $stmt_check_reservations = $pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE livre_id = :id");
    $stmt_check_reservations->execute(['id' => $id]);
    $row_reservations = $stmt_check_reservations->fetch(PDO::FETCH_ASSOC);

    if ($row_reservations['count'] == 0) {
        $stmt = $pdo->prepare("DELETE FROM livres WHERE id = :id AND statut = 'disponible'");
        $stmt->execute(['id' => $id]);
    }
}

function getUtilisateurs($pdo)
{
    $stmt = $pdo->query("SELECT u.*,
                   COUNT(e.id) as livres_empruntes,
                   COUNT(r.id) as livres_reserves
            FROM utilisateurs u
            LEFT JOIN emprunts e ON u.id = e.utilisateur_id
            LEFT JOIN reservations r ON u.id = r.utilisateur_id
            GROUP BY u.id
            ORDER BY u.nom, u.prenom");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getUserById($pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ajouterUser($pdo, $nom, $prenom, $email)
{
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email) VALUES (:nom, :prenom, :email)");
    $stmt->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email
    ]);
}

function supprimerUser($pdo, $id)
{
    $stmt_check_emprunts = $pdo->prepare("SELECT COUNT(*) as count FROM emprunts WHERE utilisateur_id = :id");
    $stmt_check_emprunts->execute(['id' => $id]);
    $row_emprunts = $stmt_check_emprunts->fetch(PDO::FETCH_ASSOC);

    $stmt_check_reservations = $pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE utilisateur_id = :id");
    $stmt_check_reservations->execute(['id' => $id]);
    $row_reservations = $stmt_check_reservations->fetch(PDO::FETCH_ASSOC);

    if ($row_emprunts['count'] == 0 && $row_reservations['count'] == 0) {
        $stmt_delete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $stmt_delete->execute(['id' => $id]);
    }
}

function emprunterLivre($pdo, $idU, $idL)
{
    $pdo->beginTransaction();
    try {
        $stmt_check = $pdo->prepare("SELECT statut FROM livres WHERE id = :id_livre");
        $stmt_check->execute(['id_livre' => $idL]);
        $livre_statut = $stmt_check->fetchColumn();

        if ($livre_statut == 'disponible' || ($livre_statut == 'reservé' && isReservedByUser($pdo, $idL, $idU))) {
            if ($livre_statut == 'reservé') {
                $stmt_delete_reservation = $pdo->prepare("DELETE FROM reservations WHERE livre_id = :id_livre AND utilisateur_id = :id_user");
                $stmt_delete_reservation->execute(['id_livre' => $idL, 'id_user' => $idU]);
            }

            $stmt_update = $pdo->prepare("UPDATE livres SET statut = 'emprunté' WHERE id = :id_livre");
            $stmt_update->execute(['id_livre' => $idL]);

            $stmt_insert = $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt) VALUES (:id_user, :id_livre, NOW())");
            $stmt_insert->execute([
                'id_user' => $idU,
                'id_livre' => $idL
            ]);

            $pdo->commit();
        } else {
            $pdo->rollBack();
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        handleError("An error occurred while borrowing the book.", "Error emprunting book: " . $e->getMessage());
    }
}

function isReservedByUser($pdo, $idL, $idU)
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE livre_id = :id_livre AND utilisateur_id = :id_user");
    $stmt->execute(['id_livre' => $idL, 'id_user' => $idU]);
    return $stmt->fetchColumn() > 0;
}

function reserverLivre($pdo, $idU, $idL)
{
    $pdo->beginTransaction();
    try {
        $stmt_update = $pdo->prepare("UPDATE livres SET statut = 'reservé' WHERE id = :id_livre AND statut = 'disponible'");
        $stmt_update->execute(['id_livre' => $idL]);

        if ($stmt_update->rowCount() > 0) {
            $stmt_insert = $pdo->prepare("INSERT INTO reservations (utilisateur_id, livre_id, date_reservation) VALUES (:id_user, :id_livre, NOW())");
            $stmt_insert->execute([
                'id_user' => $idU,
                'id_livre' => $idL
            ]);
            $pdo->commit();
        } else {
            $pdo->rollBack();
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        handleError("An error occurred while reserving the book.", "Error reserving book: " . $e->getMessage());
    }
}

function annulerReservation($pdo, $idU, $idL)
{
    $pdo->beginTransaction();
    try {
        $stmt_update = $pdo->prepare("UPDATE livres SET statut = 'disponible' WHERE id = :id_livre AND statut = 'reservé'");
        $stmt_update->execute(['id_livre' => $idL]);

        $stmt_delete = $pdo->prepare("DELETE FROM reservations WHERE livre_id = :id_livre AND utilisateur_id = :id_user");
        $stmt_delete->execute([
            'id_livre' => $idL,
            'id_user' => $idU
        ]);
        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        handleError("An error occurred while canceling the reservation.", "Error canceling reservation: " . $e->getMessage());
    }
}

function getReservationsDetails($pdo, $userId = null)
{
    $sql = "SELECT
                l.titre,
                l.id as id_livre,
                u.prenom,
                u.nom,
                u.id as id_user,
                r.date_reservation
            FROM reservations r
            JOIN livres l ON r.livre_id = l.id
            JOIN utilisateurs u ON r.utilisateur_id = u.id";
    
    $params = [];
    if ($userId !== null) {
        $sql .= " WHERE r.utilisateur_id = :user_id";
        $params['user_id'] = $userId;
    }

    $sql .= " ORDER BY u.nom, u.prenom, l.titre";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function retournerLivre($pdo, $idU, $idL)
{
    $pdo->beginTransaction();
    try {

        $stmt_update = $pdo->prepare("UPDATE livres SET statut = 'disponible' WHERE id = :id_livre");
        $stmt_update->execute(['id_livre' => $idL]);

        $stmt_delete = $pdo->prepare("DELETE FROM emprunts WHERE livre_id = :id_livre AND utilisateur_id = :id_user");
        $stmt_delete->execute([
            'id_livre' => $idL,
            'id_user' => $idU
        ]);
        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        handleError("An error occurred while returning the book.", "Error returning book: " . $e->getMessage());
    }
}

function getEmpruntsDetails($pdo, $userId = null)
{
    $sql = "SELECT
                l.titre,
                l.id as id_livre,
                u.prenom,
                u.nom,
                u.id as id_user,
                e.date_emprunt
            FROM emprunts e
            JOIN livres l ON e.livre_id = l.id
            JOIN utilisateurs u ON e.utilisateur_id = u.id";

    $params = [];
    if ($userId !== null) {
        $sql .= " WHERE e.utilisateur_id = :user_id";
        $params['user_id'] = $userId;
    }

    $sql .= " ORDER BY u.nom, u.prenom, l.titre";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function handleError($errorMessage, $logMessage = '')
{
    // Log the detailed error message for the developer
    if (!empty($logMessage)) {
        error_log($logMessage);
    } else {
        error_log($errorMessage);
    }

    // Prevent redirect loops
    if (isset($_GET['page']) && $_GET['page'] === 'home') {
        // If we are already on the home page, just die with an error
        die("A critical error occurred. Please check the logs. Error: " . htmlspecialchars($errorMessage));
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Store a user-friendly error message in the session
    $_SESSION['error_message'] = $errorMessage;

    // Redirect to the home page
    header("Location: index.php?page=home");
    exit();
}
