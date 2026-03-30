<?php
/**
 * SkillSwap - Simple PHP Backend Handler
 * 
 * This file handles form submissions for the SkillSwap application.
 * Place this file in a PHP-enabled server.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration (optional - for MySQL)
// Uncomment and configure if you want to use a database
/*
define('DB_HOST', 'localhost');
define('DB_NAME', 'skillswap');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}
*/

// JSON file storage (simple alternative to database)
define('DATA_DIR', __DIR__ . '/../data');

// Ensure data directory exists
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}

/**
 * Handle POST requests
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    switch ($action) {
        case 'login':
            handleLogin($input);
            break;
        case 'signup':
            handleSignup($input);
            break;
        case 'post-skill':
            handlePostSkill($input);
            break;
        default:
            sendResponse(['error' => 'Invalid action'], 400);
    }
}

/**
 * Handle GET requests
 */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'skills':
            getSkills();
            break;
        case 'requests':
            getTeachingRequests();
            break;
        default:
            sendResponse(['error' => 'Invalid action'], 400);
    }
}

/**
 * Handle user login
 */
function handleLogin($input) {
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    
    if (!$email || !$password) {
        sendResponse(['error' => 'Email and password are required'], 400);
    }
    
    // In a real application, you would verify against a database
    // For demo purposes, we'll just return success
    
    // Example: Check against stored users
    $usersFile = DATA_DIR . '/users.json';
    if (file_exists($usersFile)) {
        $users = json_decode(file_get_contents($usersFile), true);
        foreach ($users as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                // Start session
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                
                sendResponse([
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => [
                        'id' => $user['id'],
                        'email' => $user['email'],
                        'name' => $user['name'] ?? ''
                    ]
                ]);
            }
        }
    }
    
    // For demo, accept any login
    sendResponse([
        'success' => true,
        'message' => 'Login successful (demo mode)'
    ]);
}

/**
 * Handle user signup
 */
function handleSignup($input) {
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    
    if (!$email || !$password) {
        sendResponse(['error' => 'Email and password are required'], 400);
    }
    
    if (strlen($password) < 6) {
        sendResponse(['error' => 'Password must be at least 6 characters'], 400);
    }
    
    $usersFile = DATA_DIR . '/users.json';
    $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
    
    // Check if email already exists
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            sendResponse(['error' => 'Email already registered'], 400);
        }
    }
    
    // Create new user
    $newUser = [
        'id' => uniqid(),
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $users[] = $newUser;
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
    
    sendResponse([
        'success' => true,
        'message' => 'Account created successfully',
        'user' => [
            'id' => $newUser['id'],
            'email' => $newUser['email']
        ]
    ]);
}

/**
 * Handle posting a new skill
 */
function handlePostSkill($input) {
    $required = ['skillName', 'category', 'level', 'costPerHour'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            sendResponse(['error' => "Field '$field' is required"], 400);
        }
    }
    
    $skillsFile = DATA_DIR . '/skills.json';
    $skills = file_exists($skillsFile) ? json_decode(file_get_contents($skillsFile), true) : [];
    
    $newSkill = [
        'id' => uniqid(),
        'title' => sanitize($input['skillName']),
        'category' => sanitize($input['category']),
        'level' => sanitize($input['level']),
        'price' => (int) $input['costPerHour'],
        'timeSlots' => $input['timeSlots'] ?? [],
        'description' => sanitize($input['description'] ?? ''),
        'instructor' => 'You', // Would be the logged-in user's name
        'rating' => 0,
        'duration' => '1hr',
        'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&q=80',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $skills[] = $newSkill;
    file_put_contents($skillsFile, json_encode($skills, JSON_PRETTY_PRINT));
    
    sendResponse([
        'success' => true,
        'message' => 'Skill posted successfully',
        'skill' => $newSkill
    ]);
}

/**
 * Get all skills
 */
function getSkills() {
    $skillsFile = DATA_DIR . '/skills.json';
    $skills = file_exists($skillsFile) ? json_decode(file_get_contents($skillsFile), true) : [];
    sendResponse(['skills' => $skills]);
}

/**
 * Get teaching requests
 */
function getTeachingRequests() {
    $requestsFile = DATA_DIR . '/requests.json';
    $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
    sendResponse(['requests' => $requests]);
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

/**
 * Send JSON response
 */
function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}
?>
