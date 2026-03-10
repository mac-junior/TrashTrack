<?php

// Set response type to JSON
header("Content-Type: application/json");

// Basic API information
echo json_encode([
    "api" => "TrashTrack Backend",
    "status" => "running",
    "version" => "1.0",
    "available_routes" => [

        "AUTH" => [
            "POST /auth/login.php",
            "POST /auth/logout.php"
        ],

        "REPORTS" => [
            "POST /reports/create_report.php",
            "GET /reports/get_reports.php",
            "POST /reports/update_report_status.php"
        ],

        "ROUTES" => [
            "POST /routes/create_route.php",
            "GET /routes/get_routes.php",
            "POST /routes/assign_reports.php"
        ],

        "DASHBOARD" => [
            "GET /dashboard/metrics.php",
            "GET /dashboard/map_data.php"
        ]
    ]
]);
?>