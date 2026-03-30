<?php

require __DIR__ . '/../includes/helpers.php';

// Example raw input
$rawName = '<b>Hello</b>';

// Clean the input using our helper
$cleanedName = cleanInput($rawName);

// Build the data array to return
$data = [
    'cleaned_name' => $cleanedName,
];

// Send JSON response and stop execution
jsonResponse(true, 'Helpers working', $data);

