<?php

/**
 * Clean a string input by trimming whitespace and escaping HTML.
 *
 * @param string $value
 * @return string
 */
function cleanInput($value)
{
    // Make sure we are working with a string
    $value = (string) $value;

    // Remove whitespace from the beginning and end
    $value = trim($value);

    // Escape HTML characters (including quotes) using UTF-8
    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

    return $value;
}

/**
 * Send a JSON response and stop script execution.
 *
 * @param bool   $success
 * @param string $message
 * @param array  $data
 * @return void
 */
function jsonResponse($success, $message, $data = [])
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    header('Content-Type: application/json; charset=utf-8');

    $response = [
        'success' => (bool) $success,
        'message' => (string) $message,
        'data'    => $data,
    ];

    $flags = JSON_UNESCAPED_UNICODE;
    if (defined('JSON_INVALID_UTF8_SUBSTITUTE')) {
        $flags |= JSON_INVALID_UTF8_SUBSTITUTE;
    }

    $json = json_encode($response, $flags);
    if ($json === false) {
        $json = json_encode([
            'success' => false,
            'message' => 'Server encoding error',
            'data'    => [],
        ]);
    }

    echo $json;

    // Stop the script after sending the response
    exit;
}

/**
 * End request with JSON error if no user session (call after session_start()).
 */
function require_login_json(string $message = 'You must be logged in.'): void
{
    if (empty($_SESSION['user_id'])) {
        jsonResponse(false, $message);
    }
}

