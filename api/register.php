<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

// Read and sanitize input
$username = isset($_POST['username']) ? cleanInput($_POST['username']) : '';
$email    = isset($_POST['email']) ? cleanInput($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Basic validation
if (empty($username) || empty($email) || empty($password)) {
    jsonResponse(false, 'All fields are required');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Invalid email address');
}

if (strlen($username) < 3) {
    jsonResponse(false, 'Username must be at least 3 characters long');
}

if (strlen($password) < 6) {
    jsonResponse(false, 'Password must be at least 6 characters long');
}

try {
    // Check if username or email already exists
    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
    $checkStmt->execute([$email, $username]);

    if ($checkStmt->fetch()) {
        jsonResponse(false, 'Email or username already exists');
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $insertStmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
    $insertStmt->execute([$username, $email, $hashedPassword]);

    $userId = (int) $pdo->lastInsertId();
    session_regenerate_id(true);

    $sel = $pdo->prepare('SELECT id, username, email, credits FROM users WHERE id = ? LIMIT 1');
    $sel->execute([$userId]);
    $row = $sel->fetch();

    if ($row) {
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email']    = $row['email'];
        $_SESSION['credits']  = $row['credits'];
    }

    jsonResponse(true, 'Account created successfully');
} catch (PDOException $e) {
    // You might want to log the error instead of exposing details
    jsonResponse(false, 'An error occurred while creating the account');
}

