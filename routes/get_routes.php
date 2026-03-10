<?php
// Include database connection
require_once "../config/database.php";

// Check admin authentification
require_once "../auth/session_check.php";

try {
    // Prepare query to fetch all routes
    $stmt = $pdo->prepare("
    SELECT id, admin_id, scheduled_date, status, create_at FROM routes ORDER BY scheduled_date DESC");

    // Execute all routes
    $stmt->execute();

    // Fetch all routes
    $routes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return routes as JSON
    echo json_encode($routes);

} catch (PDOException $e) {
    // Return error response
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}