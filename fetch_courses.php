<?php
// ========================================================================
//      Dynamic course API using the imported adept_programs database
// ========================================================================
declare(strict_types=1);
header('Content-Type: application/json');
require __DIR__ . '/include/db_connect.php';

try {
    $search_term = trim((string)($_GET['search'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per_page = 24;
    $offset = ($page - 1) * $per_page;

    $where = [];
    $params = [];

    if ($search_term !== '') {
        $where[] = 'c.course_name LIKE :search_term';
        $params[':search_term'] = '%' . $search_term . '%';
    }

    $where_clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';

    $count_sql = "SELECT COUNT(c.course_id) FROM course c {$where_clause}";
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute($params);
    $total_items = (int)$total_stmt->fetchColumn();

    $main_sql = "
        SELECT
            c.course_id,
            c.course_name,
            c.course_description,
            c.pdf_filename,
            d.duration_days,
            f.fee_amount_usd
        FROM course c
        LEFT JOIN duration d ON d.duration_id = c.duration_id
        LEFT JOIN fees f ON f.fee_id = c.fee_id
        {$where_clause}
        ORDER BY c.course_name ASC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $pdo->prepare($main_sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($courses as &$course) {
        $course['thumbnail_url'] = '/assets/img/default-course-image.jpg';
        $course['duration_days'] = $course['duration_days'] ?? 'N/A';
        $course['fee_amount_usd'] = $course['fee_amount_usd'] ?? 0;
    }
    unset($course);

    echo json_encode([
        'total' => $total_items,
        'courses' => $courses,
        'page' => $page,
        'per_page' => $per_page,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    error_log('API Error: ' . $e->getMessage());
    echo json_encode(['error' => 'Database error']);
}