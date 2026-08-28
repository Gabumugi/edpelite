<?php
// ========================================================================
//  MODERN & PROFESSIONAL API ENDPOINT: fetch_centers.php
// ========================================================================

declare(strict_types=1);

// Set professional headers for a JSON API
header('Content-Type: application/json');
header('Cache-Control: max-age=300, public'); // Cache results for 5 mins for speed

require 'db_connect.php'; // Your existing database connection

try {
    // Fetch all necessary data, including the new image_url
    $stmt = $pdo->query("
        SELECT 
            id, 
            name, 
            lat, 
            lng, 
            image_url 
        FROM 
            centers 
        ORDER BY 
            name ASC
    ");
    
    $centers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Send the data as a clean JSON response
    echo json_encode($centers);

} catch (PDOException $e) {
    // Handle errors professionally
    http_response_code(500);
    error_log("API Error in fetch_centers.php: " . $e->getMessage());
    // Return an empty array on error so the frontend doesn't break
    echo json_encode([]);
}