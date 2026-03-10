<?php
// Start session
session_start();

// Include databaase connection
require_once "../config/database.php";

// Admin token
$admin_secret = "code3green";

// Get data sent from frontend
$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;
$admin_secret = $_POST['admin_secret'] ?? null;


//Validate user input
if (!$username || !$password || !$admin_secret) {
    echo json_encode([
        "error" => "Username, password and admin token are required"
    ]);

    exit;
}

try {
    // Prepare query to find admin by username
    $stmt = $pdo->prepare(
        "SELECT id, username, password FROM admins
        WHERE username = :username
        LIMIT 1"
    );

    // Execute query
    $stmt->execute([
        ':username'=> $username
    ]);

    // Fetch admin records
    $admin = $stmt-fetch(PDO::FETCH_ASSOC);

    // Check if admin exists
    if (!$admin) {
        echo json_encode([
            "error" => "Invalid credentials"
        ]);

        exit;
    }

    // Store admin session
    $_SESSION['admin_id'] = $admin['id'];

    // Return  success response
    echo json_encode([
        "success" => "Login sucessful",
        "admin_id" => $admin['id']
    ]);

} catch (PDOExeception $e) {
    // Send error response
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
?>