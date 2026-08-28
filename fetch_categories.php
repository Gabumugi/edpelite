<?php
// ========================================================================
//  MODERN, PROFESSIONAL & OPTIMIZED API ENDPOINT: fetch_categories.php
// ========================================================================

declare(strict_types=1);

// --- 1. Set Professional Headers ---
// The content type is JSON.
header('Content-Type: application/json');
// Instruct browsers to cache the result for 5 minutes for faster subsequent page loads.
header('Cache-Control: max-age=300, public');
// Basic security headers.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// --- 2. Enforce Correct HTTP Method ---
// This endpoint should only respond to GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method. Please use GET.'
    ]);
    exit;
}

// --- 3. Database Interaction ---
require 'include/db_connect.php';

try {
    // HIGHLY OPTIMIZED QUERY:
    // - Selects specific columns (avoids `*`).
    // - Uses a direct JOIN with GROUP BY and HAVING, which is typically more performant
    //   than a subquery for filtering categories with no courses.
    $sql = "SELECT 
                c.category_id, 
                c.category_name, 
                c.category_description, 
                c.category_image_url
            FROM 
                categories c
            LEFT JOIN 
                course co ON c.category_id = co.category_id
            GROUP BY
                c.category_id, c.category_name, c.category_description, c.category_image_url
            HAVING 
                COUNT(co.course_id) > 0
            ORDER BY 
                c.category_name ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- 4. Send Successful Response ---
    // CRITICAL FIX: DO NOT use htmlspecialchars() on API data.
    // The API's job is to send RAW data. The client (JavaScript) is responsible
    // for correctly escaping it when inserting it into the HTML DOM.
    echo json_encode([
        'status' => 'success',
        // The key 'items' is used by script.js, so we keep it.
        'items' => $categories
    ]);

} catch (PDOException $e) {
    // --- 5. Handle Errors Professionally ---
    http_response_code(500); // Internal Server Error

    // Log the detailed error for debugging purposes (important).
    error_log("API Error in fetch_categories.php: " . $e->getMessage());
    
    // Send a generic, user-friendly error message to the client.
    // This prevents leaking sensitive database or server information.
    echo json_encode([
        'status' => 'error',
        'message' => 'A server error occurred while fetching categories.'
    ]);
    exit;
}




