<?php
// Include database connection
require_once "../config/database.php";

// Include admin session
require_once "../auth/session_check.php";

// Get route data from frontend 
$scheduled_date = $_POST['schedule_date'] ?? null;
$status = $_POST["status"] ?? "scheduled";

// Validate required field
if (!$scheduled_date) {
    echo json_encode([
        "error" => "Scheduled date is required"
    ]);
    exit;
}

try {
    // Get admin ID from session
    $admin_id =$_SESSION['admin_id'];

    // Prepare the INSERT Query
    
    $sql = "INSERT INTO routes (admin_id, scheduled_date, status) VALUES (:admin_id, :scheduled_date, :status)";
    
    $stmt = $pdo->prepare($sql);
    
    // Execute with named placeholders
    $stmt->execute([
        ':admin_id' => $admin_id,
        ':scheduled_date' => $scheduled_date,
        ':status' => $status
    ]);

    // Return success response
    echo json_encode([
        "success" => "Routes created successfully."
    ]);

} catch (PDOException $e) {
    echo json_encode(["Error: " . $e->getMessage()
    ]);
}
?>