<?php
// ========================================================================
//  MODERN, PROFESSIONAL & OPTIMIZED API ENDPOINT: fetch_schedules.php
// ========================================================================

declare(strict_types=1);

// --- 1. Set Professional Headers ---
header('Content-Type: application/json');
header('Cache-Control: max-age=300, public'); // Cache results for 5 mins for speed
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// --- 2. Enforce Correct HTTP Method ---
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// --- 3. Database Connection ---
require 'include/db_connect.php';

// --- 4. Get and Validate Parameters ---
$course_id = (int)($_GET['course_id'] ?? 0);
if ($course_id <= 0) {
    http_response_code(400); // Bad Request
    // The JavaScript doesn't use this response, but it's good practice
    echo json_encode(['status' => 'error', 'message' => 'A valid Course ID is required.']);
    exit;
}

try {
    // --- 5. Database Query ---
    $sql = "SELECT 
                schedule_id, 
                start_date, 
                end_date,
                location_city,
                training_mode
            FROM 
                course_schedules 
            WHERE 
                course_id = :course_id 
              AND 
                start_date >= CURDATE()
              AND 
                status = 'Open'
            ORDER BY 
                start_date ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['course_id' => $course_id]);
    $schedules_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- 6. Process and Format Data ---
    $schedules_formatted = [];
    foreach ($schedules_raw as $schedule) {
        try {
            $start = new DateTime($schedule['start_date']);
            $end = new DateTime($schedule['end_date']);
            // This 'display_date' key is what the JavaScript uses
            $schedule['display_date'] = $start->format('M jS, Y') . ' - ' . $end->format('M jS, Y');
            $schedules_formatted[] = $schedule;
        } catch (Exception $e) {
            error_log("Invalid date format for schedule_id: {$schedule['schedule_id']} in fetch_schedules.php");
            continue;
        }
    }

    // --- 7. Send Successful Response ---
    // The JavaScript expects a simple array of schedule objects, which this provides.
    echo json_encode($schedules_formatted);

} catch (PDOException $e) {
    // --- 8. Handle Errors Professionally ---
    http_response_code(500); // Internal Server Error
    error_log("API Error in fetch_schedules.php: " . $e->getMessage());
    // Return an empty array on error, so the frontend can display "No dates found".
    echo json_encode([]);
    exit;
}