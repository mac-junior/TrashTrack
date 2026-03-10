<?php
//Include Database connection
require_once "../config/database.php";

//Include session/token for admins
require_once "../auth/session_check.php"; //ensure only admins get access

try {
    // Prepare query to fetch all reports
    $stmt = $pdo->prepare("SELECT id, location, description, photo, status, created_at FROM reports ORDER BY created_at DESC");

    // Execute query
    $stmt->execute();

    // Fetch results as associative array
    $reports = $stmt->fetchAll(PDO:FETCH_ASSOC);

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($reports);
} catch (PDOException $e) {
    // Return error in JSON
    echo json_encode(['error' => $e->getMessage()]);
}
?>