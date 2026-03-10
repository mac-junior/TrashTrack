<?php

// Include database connection
require_once "../config/database.php";

// Check admin authentication
require_once "../auth/session_check.php";

try {

    // Total reports
    $totalReportsQuery = $pdo->query("
        SELECT COUNT(*) AS total_reports
        FROM reports
    ");
    $total_reports = $totalReportsQuery->fetch(PDO::FETCH_ASSOC)['total_reports'];


    // Pending reports
    $pendingReportsQuery = $pdo->query("
        SELECT COUNT(*) AS pending_reports
        FROM reports
        WHERE status = 'pending'
    ");
    $pending_reports = $pendingReportsQuery->fetch(PDO::FETCH_ASSOC)['pending_reports'];


    // Resolved reports
    $resolvedReportsQuery = $pdo->query("
        SELECT COUNT(*) AS resolved_reports
        FROM reports
        WHERE status = 'resolved'
    ");
    $resolved_reports = $resolvedReportsQuery->fetch(PDO::FETCH_ASSOC)['resolved_reports'];


    // Total routes
    $routesQuery = $pdo->query("
        SELECT COUNT(*) AS total_routes
        FROM routes
    ");
    $total_routes = $routesQuery->fetch(PDO::FETCH_ASSOC)['total_routes'];


    // Return all metrics
    echo json_encode([
        "total_reports" => $total_reports,
        "pending_reports" => $pending_reports,
        "resolved_reports" => $resolved_reports,
        "total_routes" => $total_routes
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
?>