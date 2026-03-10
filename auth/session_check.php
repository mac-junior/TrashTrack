<?php
// Start PHP session
session_start();

// Check if admin session exists
if (!isset($_SESSION['admin_id'])) {
    # Return unauthorized response
    http_response_code(401);

    echo json_encode([
        "error" => "Unauthorized access"
    ]);

    // Stop script execution
    exit();
}
?>