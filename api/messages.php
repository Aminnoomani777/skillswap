<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET' && $method !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

require_login_json('You must be logged in.');
$meId = (int) ($_SESSION['user_id'] ?? 0);
if ($meId < 1) {
    jsonResponse(false, 'Invalid session');
}

try {
    if ($method === 'GET') {
        $teacherId = isset($_GET['teacher_id']) ? (int) $_GET['teacher_id'] : 0;

        if ($teacherId < 1) {
            $sql = '
                SELECT
                    c.id AS conversation_id,
                    CASE WHEN c.user_a_id = ? THEN c.user_b_id ELSE c.user_a_id END AS other_id,
                    u.username AS other_username,
                    (SELECT MAX(m2.created_at) FROM messages m2 WHERE m2.conversation_id = c.id) AS last_at
                FROM conversations c
                JOIN users u
                  ON u.id = (CASE WHEN c.user_a_id = ? THEN c.user_b_id ELSE c.user_a_id END)
                WHERE c.user_a_id = ? OR c.user_b_id = ?
                ORDER BY last_at DESC, c.created_at DESC
            ';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$meId, $meId, $meId, $meId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $conversations = [];
            foreach ($rows as $row) {
                $conversations[] = [
                    'conversation_id' => (int) $row['conversation_id'],
                    'other_id' => (int) $row['other_id'],
                    'other_username' => (string) $row['other_username'],
                    'last_at' => $row['last_at'],
                ];
            }

            jsonResponse(true, 'OK', [
                'me' => [
                    'id' => $meId,
                    'username' => $_SESSION['username'] ?? '',
                ],
                'conversations' => $conversations,
            ]);
        }

        if ($teacherId === $meId) {
            jsonResponse(false, 'You cannot message yourself');
        }

        $otherStmt = $pdo->prepare('SELECT id, username FROM users WHERE id = ? LIMIT 1');
        $otherStmt->execute([$teacherId]);
        $otherUser = $otherStmt->fetch(PDO::FETCH_ASSOC);
        if (!$otherUser) {
            jsonResponse(false, 'User not found');
        }

        $a = min($meId, $teacherId);
        $b = max($meId, $teacherId);

        $stmt = $pdo->prepare('
            INSERT INTO conversations (user_a_id, user_b_id)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE id = id
        ');
        $stmt->execute([$a, $b]);

        $convStmt = $pdo->prepare('SELECT id FROM conversations WHERE user_a_id = ? AND user_b_id = ? LIMIT 1');
        $convStmt->execute([$a, $b]);
        $convRow = $convStmt->fetch(PDO::FETCH_ASSOC);
        if (!$convRow) {
            jsonResponse(false, 'Conversation not found');
        }
        $conversationId = (int) $convRow['id'];

        $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 100;
        if ($limit < 1) {
            $limit = 100;
        }
        if ($limit > 200) {
            $limit = 200;
        }

        $msgSql = '
            SELECT id, sender_id, body, created_at
            FROM messages
            WHERE conversation_id = ?
            ORDER BY created_at ASC
            LIMIT ' . $limit;

        $msgStmt = $pdo->prepare($msgSql);
        $msgStmt->execute([$conversationId]);
        $rows = $msgStmt->fetchAll(PDO::FETCH_ASSOC);

        $messages = [];
        foreach ($rows as $row) {
            $messages[] = [
                'id' => (int) $row['id'],
                'sender_id' => (int) $row['sender_id'],
                'body' => (string) $row['body'],
                'created_at' => $row['created_at'],
            ];
        }

        jsonResponse(true, 'OK', [
            'conversation_id' => $conversationId,
            'me' => [
                'id' => $meId,
                'username' => $_SESSION['username'] ?? '',
            ],
            'other' => [
                'id' => (int) $otherUser['id'],
                'username' => (string) $otherUser['username'],
            ],
            'messages' => $messages,
        ]);
    }

    $teacherId = isset($_POST['teacher_id']) ? (int) $_POST['teacher_id'] : 0;
    if ($teacherId < 1) {
        jsonResponse(false, 'Invalid teacher/user');
    }
    if ($teacherId === $meId) {
        jsonResponse(false, 'You cannot message yourself');
    }

    $otherStmt = $pdo->prepare('SELECT id, username FROM users WHERE id = ? LIMIT 1');
    $otherStmt->execute([$teacherId]);
    $otherUser = $otherStmt->fetch(PDO::FETCH_ASSOC);
    if (!$otherUser) {
        jsonResponse(false, 'User not found');
    }

    $body = isset($_POST['body']) ? trim((string) $_POST['body']) : '';
    if ($body === '') {
        jsonResponse(false, 'Message cannot be empty');
    }
    if (mb_strlen($body) > 2000) {
        jsonResponse(false, 'Message is too long');
    }

    $a = min($meId, $teacherId);
    $b = max($meId, $teacherId);

    $stmt = $pdo->prepare('
        INSERT INTO conversations (user_a_id, user_b_id)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE id = id
    ');
    $stmt->execute([$a, $b]);

    $convStmt = $pdo->prepare('SELECT id FROM conversations WHERE user_a_id = ? AND user_b_id = ? LIMIT 1');
    $convStmt->execute([$a, $b]);
    $convRow = $convStmt->fetch(PDO::FETCH_ASSOC);
    if (!$convRow) {
        jsonResponse(false, 'Conversation not found');
    }
    $conversationId = (int) $convRow['id'];

    $insert = $pdo->prepare('INSERT INTO messages (conversation_id, sender_id, body) VALUES (?, ?, ?)');
    $insert->execute([$conversationId, $meId, $body]);

    $messageId = (int) $pdo->lastInsertId();
    jsonResponse(true, 'OK', [
        'message_id' => $messageId,
        'conversation_id' => $conversationId,
    ]);
} catch (PDOException $e) {
    error_log('SkillSwap messages: ' . $e->getMessage());
    jsonResponse(false, 'Server database error. Make sure messaging tables exist.');
}

