

<?php

// Include database connection
require_once "../config/database.php";

// Check admin authentication
require_once "../auth/session_check.php";

try {

    // Fetch report locations
    $stmt = $pdo->prepare("
        SELECT id, location, latitude, longitude, status
        FROM reports
        ORDER BY created_at DESC
    ");

    // Execute query
    $stmt->execute();

    // Fetch results
    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return map data
    echo json_encode($reports);

} catch (PDOException $e) {

    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
?>