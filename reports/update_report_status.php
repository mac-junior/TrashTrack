<?php
// Include Database connection
require_once "../config/database.php";

// Include session/token for admins
require_once "../auth/session_check.php";

// Get data sent from frontend
$report_id = $_POST['report_id'] ?? null;
$status = $_POST['status'] ?? null;

// Validate required fields
if (!$report_id || !$status) {
    echo json_encode(["error" => "Report ID and status are required"]);
    exit;
}

try {
    // Prepare update query
    $stmt=$pdo->prepare("UPDATE reports SET status = :status WHERE id = :report_id"); 

    // Execute query with parameters
    $stmt->execute([
        ':status' => $status,
        ':report_id'=> $report_id
    ]);

    // Send success response
    echo json_encode([
        "success" => "Report status updated successfully"
    ]);

} catch (PDOException $e) {
    // Send error response
    echo json_encode([
        "error" => $e.getMessage()
    ]);
}









?>