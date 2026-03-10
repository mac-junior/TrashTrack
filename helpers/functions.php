<?php

// Function to sanitize user input
function sanitize_input($data)
{
    // Remove spaces at beginning and end
    $data = trim($data);

    // Remove backslashes
    $data = stripslashes($data);

    // Convert special characters to HTML entities
    $data = htmlspecialchars($data);

    return $data;
}


// Function to generate a secure random token
function generate_token($length = 32)
{
    // Generate random bytes and convert to hex
    return bin2hex(random_bytes($length));
}


// Function to send JSON response
function send_json($data)
{
    // Set response type to JSON
    header("Content-Type: application/json");

    // Convert array to JSON
    echo json_encode($data);

    exit;
}
?>