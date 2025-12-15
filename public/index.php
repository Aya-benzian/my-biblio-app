<?php
// Disable displaying errors to the screen for production
ini_set('display_errors', 'Off');
// Enable logging errors to a file (check your server's error logs)
ini_set('log_errors', 'On');

session_start();

require_once 'connection.php';
require_once 'models/fonctions.php';

$page = $_GET['page'] ?? 'home';

$allowed_pages = ['admin', 'home', 'livres', 'my_loans', 'my_reservations', 'prets', 'reservations', 'signin', 'signout', 'signup', 'utilisateurs', 'verify'];

if (in_array($page, $allowed_pages)) {
    $controller_path = "controllers/{$page}_controller.php";
    if (file_exists($controller_path)) {
        require $controller_path;
    } else {
        // For simple views that don't need a controller yet
        require "views/{$page}.php";
    }
} else {
    // Page not found
    http_response_code(404);
    require 'views/404.php'; // We'll need to create this view
}
