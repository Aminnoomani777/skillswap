<?php

require_once __DIR__ . '/../includes/helpers.php';

session_start();

if (empty($_SESSION['user_id'])) {
    jsonResponse(false, 'Not authenticated');
}

jsonResponse(true, 'Authenticated', [
    'user' => [
        'id'       => (int) $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'email'    => $_SESSION['email'],
        'credits'  => isset($_SESSION['credits']) ? (int) $_SESSION['credits'] : 0,
    ],
]);
