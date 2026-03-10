<?php
//Database connection
require_once "../config/database.php";


// Get POST data from frontend
$location = $_POST['location'] ?? null;
$description = $_POST['description'] ?? null;
$photo = $_FILES['photo']['name'] ?? null;

// Validate required fields
if (!$location || $description) {
    echo json_encode(['error' => 'Location and description are required']);
    exit;
}

try {
    // Handle phot upload of exists
    if ($photo) {
        $target_dir = "../uploads";
        $target_file = $target_dir.basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $target_file);
    }

    // Prepare  INSERT query
    $stmt->execute([
        ':location' => $location,
        ':description' => $description,
        ':photo' => $photo,
        ':status' => 'pending' // default status
    ]);

    echo json_encode(['success' => 'Report submitted successfully']);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>