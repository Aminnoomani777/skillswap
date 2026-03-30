<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$email    = isset($_POST['email']) ? cleanInput($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$errors = [];

if ($email === '') {
    $errors['email'] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if ($password === '') {
    $errors['password'] = 'Password is required.';
}

if (!empty($errors)) {
    jsonResponse(false, 'Validation errors', ['errors' => $errors]);
}

try {
    $stmt = $pdo->prepare(
        'SELECT id, username, email, password, credits FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        jsonResponse(false, 'Invalid email or password');
    }

    if (!password_verify($password, $user['password'])) {
        jsonResponse(false, 'Invalid email or password');
    }

    session_regenerate_id(true);

    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'];
    $_SESSION['credits']  = $user['credits'];

    jsonResponse(true, 'Login successful');
} catch (PDOException $e) {
    jsonResponse(false, 'An unexpected error occurred. Please try again later.');
}
