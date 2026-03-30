<?php

if (function_exists('ob_get_level') && ob_get_level() === 0) {
    ob_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

$allowedCategories = [
    'Photography', 'Music', 'Wellness', 'Art', 'Cooking', 'Technology',
    'Languages', 'Crafts', 'Dance', 'Lifestyle',
];

function default_skill_image(string $category): string
{
    $map = [
        'Photography' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?w=600&q=80',
        'Music' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=600&q=80',
        'Wellness' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&q=80',
        'Art' => 'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=600&q=80',
        'Cooking' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=600&q=80',
        'Technology' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600&q=80',
        'Languages' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600&q=80',
        'Crafts' => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=600&q=80',
        'Dance' => 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=600&q=80',
        'Lifestyle' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600&q=80',
    ];

    return $map[$category] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&q=80';
}

function row_to_skill(array $row): array
{
    return [
        'id'          => (int) $row['id'],
        'title'       => $row['title'],
        'description' => $row['description'] ?? '',
        'image'       => $row['image_url'],
        'instructor'  => $row['username'],
        'teacher_id'  => isset($row['teacher_id']) ? (int) $row['teacher_id'] : null,
        'rating'      => $row['rating'] !== null ? (float) $row['rating'] : null,
        'price'       => (int) $row['price_per_hour'],
        'duration'    => $row['duration'],
        'category'    => $row['category'],
        'level'       => $row['level'],
        'created_at'  => $row['created_at'],
    ];
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 50;
    if ($limit < 1) {
        $limit = 50;
    }
    if ($limit > 100) {
        $limit = 100;
    }

    $q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
    $category = isset($_GET['category']) ? trim((string) $_GET['category']) : 'All';
    $level = isset($_GET['level']) ? trim((string) $_GET['level']) : 'All Levels';
    $teacherUserId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;

    $orderSql = 's.created_at DESC';

    $where = ['1=1'];
    $params = [];

    if ($q !== '') {
        $where[] = '(s.title LIKE ? OR s.description LIKE ? OR u.username LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($category !== '' && $category !== 'All') {
        $where[] = 's.category = ?';
        $params[] = $category;
    }

    if ($level !== '' && $level !== 'All Levels') {
        $where[] = 's.level = ?';
        $params[] = $level;
    }

    if ($teacherUserId > 0) {
        $where[] = 's.user_id = ?';
        $params[] = $teacherUserId;
    }

    $sql = 'SELECT s.id, s.user_id AS teacher_id, s.title, s.description, s.image_url, s.duration, s.price_per_hour, s.category, s.level, s.rating, s.created_at,
                   COALESCE(u.username, \'Unknown\') AS username
            FROM skills s
            LEFT JOIN users u ON u.id = s.user_id
            WHERE ' . implode(' AND ', $where) . '
            ORDER BY ' . $orderSql . '
            LIMIT ' . (int) $limit;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $skills = [];
        foreach ($rows as $row) {
            $skills[] = row_to_skill($row);
        }

        jsonResponse(true, 'OK', ['skills' => $skills]);
    } catch (PDOException $e) {
        error_log('SkillSwap skills GET: ' . $e->getMessage());
        jsonResponse(false, 'Could not load skills. Confirm the skills table exists (import database/migration_add_skills.sql).');
    }
}

if ($method === 'POST') {
    require_login_json('You must be logged in to post a skill.');

    $userId = (int) $_SESSION['user_id'];
    try {
        $userCheck = $pdo->prepare('SELECT id FROM users WHERE id = ? LIMIT 1');
        $userCheck->execute([$userId]);
        if (!$userCheck->fetch()) {
            jsonResponse(false, 'Your account was not found. Please sign out and sign in again.');
        }
    } catch (PDOException $e) {
        error_log('SkillSwap skills user check: ' . $e->getMessage());
        jsonResponse(false, 'Database error. Check that the database exists and tables are created.');
    }

    $title = isset($_POST['title']) ? trim((string) $_POST['title']) : '';
    $category = isset($_POST['category']) ? trim((string) $_POST['category']) : '';
    $level = isset($_POST['level']) ? trim((string) $_POST['level']) : '';
    $description = isset($_POST['description']) ? trim((string) $_POST['description']) : '';
    $priceRaw = isset($_POST['price']) ? $_POST['price'] : '';
    $timeSlotsRaw = isset($_POST['time_slots']) ? $_POST['time_slots'] : '[]';

    $titleLen = function_exists('mb_strlen') ? mb_strlen($title) : strlen($title);
    if ($title === '' || $titleLen > 255) {
        jsonResponse(false, 'Please enter a valid skill title.');
    }

    if (!in_array($category, $allowedCategories, true)) {
        jsonResponse(false, 'Invalid category.');
    }

    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
    if (!in_array($level, $allowedLevels, true)) {
        jsonResponse(false, 'Invalid experience level.');
    }

    $price = filter_var($priceRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999999]]);
    if ($price === false) {
        jsonResponse(false, 'Please enter a valid cost per hour.');
    }

    $slots = json_decode((string) $timeSlotsRaw, true);
    if (!is_array($slots)) {
        $slots = [];
    }
    $slots = array_values(array_filter(array_map('strval', $slots)));

    $imageUrl = default_skill_image($category);
    $duration = '1hr';

    $timeSlotsJson = json_encode($slots);

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO skills (user_id, title, category, level, price_per_hour, description, time_slots, image_url, duration)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $title,
            $category,
            $level,
            $price,
            $description !== '' ? $description : null,
            $timeSlotsJson,
            $imageUrl,
            $duration,
        ]);

        $id = (int) $pdo->lastInsertId();
        $sel = $pdo->prepare(
            'SELECT s.id, s.user_id AS teacher_id, s.title, s.description, s.image_url, s.duration, s.price_per_hour, s.category, s.level, s.rating, s.created_at,
                    u.username
             FROM skills s
             INNER JOIN users u ON u.id = s.user_id
             WHERE s.id = ? LIMIT 1'
        );
        $sel->execute([$id]);
        $row = $sel->fetch();

        if (!$row) {
            jsonResponse(true, 'Skill posted successfully.', ['skill' => null]);
        }

        jsonResponse(true, 'Skill posted successfully.', ['skill' => row_to_skill($row)]);
    } catch (PDOException $e) {
        error_log('SkillSwap skills POST: ' . $e->getMessage());
        $msg = $e->getMessage();
        $hint = '';

        if (stripos($msg, "doesn't exist") !== false || stripos($msg, 'Unknown table') !== false) {
            $hint = ' Create the skills table: open phpMyAdmin, select database skillswap, and run the SQL file database/migration_add_skills.sql.';
        } elseif (stripos($msg, '1452') !== false || stripos($msg, 'foreign key constraint') !== false) {
            $hint = ' Sign out, sign in again, then retry.';
        } elseif (stripos($msg, 'Unknown column') !== false) {
            $hint = ' Re-import database/schema.sql or run database/migration_add_skills.sql so the skills table matches the app.';
        }

        jsonResponse(false, 'Could not save your skill.' . $hint);
    }
}

jsonResponse(false, 'Invalid request method');
