<?php
// ========================================================================
//  MODERN, PROFESSIONAL & OPTIMIZED API ENDPOINT: fetch_data.php
// ========================================================================

declare(strict_types=1);

// --- 1. Set Professional Headers ---
header('Content-Type: application/json');
header('Cache-Control: max-age=60, public'); // Cache search results for 1 minute
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// --- 2. Enforce Correct HTTP Method ---
// Data retrieval should always use GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// --- 3. Database Connection ---
// This assumes you have a professional db_connect.php that uses your config
require 'include/db_connect.php'; 

try {
    // --- 4. Get and Validate Parameters ---
    $limit = 10;
    $page = (int)($_GET['page'] ?? 1);
    $search_query = trim($_GET['query'] ?? '');

    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    // --- 5. Build Dynamic SQL Query ---
    $sql_base = "FROM course c
                 INNER JOIN duration d ON c.duration_id = d.duration_id
                 INNER JOIN fees f ON c.fee_id = f.fee_id";
    
    $where_clause = "";
    $params = [];

    // Only add WHERE clause if a search query is present
    if (!empty($search_query)) {
        $where_clause = 'WHERE c.course_name LIKE :search_query';
        $params[':search_query'] = '%' . $search_query . '%';
    }

    // --- 6. Get Total Count for Pagination (More portable than FOUND_ROWS) ---
    $count_sql = "SELECT COUNT(c.course_id) " . $sql_base . $where_clause;
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute($params);
    $total_items = (int)$total_stmt->fetchColumn();
    $total_pages = (int)ceil($total_items / $limit);

    // --- 7. Fetch Paginated Courses ---
    $main_sql = "SELECT c.course_id, c.course_name, c.pdf_filename,
                        d.duration_days, f.fee_amount_usd " . 
                $sql_base . $where_clause . 
                " ORDER BY c.course_name ASC LIMIT :limit OFFSET :offset";
    
    $stmt = $pdo->prepare($main_sql);
    
    // Bind WHERE parameters if they exist
    if (!empty($search_query)) {
        $stmt->bindParam(':search_query', $params[':search_query'], PDO::PARAM_STR);
    }
    
    // Bind LIMIT and OFFSET parameters
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute(); 
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- 8. Send Final JSON Response ---
    echo json_encode([
        'status' => 'success',
        'data' => $courses,
        'pagination' => [
            'totalItems' => $total_items,
            'totalPages' => $total_pages,
            'currentPage' => $page,
            'limit' => $limit
        ]
    ]);

} catch (PDOException $e) {
    // --- 9. Handle Errors Professionally ---
    http_response_code(500);
    error_log("API Error in fetch_data.php: " . $e->getMessage());
    echo json_encode([
        'status'  => 'error',
        'message' => 'A database error occurred while fetching data.'
    ]);
    exit;
}