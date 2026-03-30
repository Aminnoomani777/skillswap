<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonResponse(false, 'Invalid request method');
}

$userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;
if ($userId < 1) {
    jsonResponse(false, 'Invalid user');
}

$stmt = $pdo->prepare('SELECT id, username, credits, bio, avatar_url FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    jsonResponse(false, 'User not found');
}

jsonResponse(true, 'OK', [
    'user' => [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'credits' => (int) $user['credits'],
        'bio' => isset($user['bio']) ? (string) $user['bio'] : '',
        'avatar_url' => isset($user['avatar_url']) ? (string) $user['avatar_url'] : '',
    ],
]);

