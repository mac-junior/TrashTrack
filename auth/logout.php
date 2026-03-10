<?php
// Start session
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Return success response
echo json_decode([
        "success" => "Logged out successfully"
]);
?>