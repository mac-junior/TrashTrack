<?php
// Include database connection
require_once "../config/database.php";

// Check admin session
require_once "../auth/session_check.php";

// Get data from frontend
$route_id = $_POST['route_id'] ?? null;
$report_id = $_POST['report_id'] ?? null;

// Validate required fields
if (!$route_id || !$report_id) {
    echo json_encode([
        "error" => "Route ID and Report ID are required"
    ]);
    exit;
}

try {
    // Prepare insert query
    $stmt = $pdo->prepare("
    INSERT INTO route_reports (route_id, report_id)
    VALUES (:route_id, :report_id");

    // Execute query
    $stmt->execute([
        ':route_id' => $route_id,
        ':report_id' => $report_id
    ]);

    // Return success response
    echo json_encode([
        "success" => "Report routes assigned successfully"
    ]);

} catch (PDOException $e) {
    // Return error response
    json_encode([
        "error" => $e->getMessage()
    ]);
}
?>