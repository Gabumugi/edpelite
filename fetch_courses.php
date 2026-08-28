<?php
// ========================================================================
//      FINAL PRODUCTION API: fetch_courses.php
// ========================================================================
declare(strict_types=1);
header('Content-Type: application/json');
require 'include/db_connect.php';

try {
    $category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $search_term = trim($_GET['search'] ?? '');
    $page = (int)($_GET['page'] ?? 1);
    $per_page = 24;
    $offset = ($page - 1) * $per_page;

    $sql_base = "FROM course c";
    $where_clause = " WHERE 1=1";
    $params = [];

    if ($category_id > 0) {
        $where_clause .= " AND c.category_id = :category_id";
        $params[':category_id'] = $category_id;
    }
    if (!empty($search_term)) {
        $where_clause .= " AND c.course_name LIKE :search_term";
        $params[':search_term'] = '%' . $search_term . '%';
    }

    $count_sql = "SELECT COUNT(c.course_id) " . $sql_base . $where_clause;
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute($params);
    $total_items = (int)$total_stmt->fetchColumn();

    $main_sql = "SELECT c.course_id, c.course_name, c.thumbnail_url " .
                $sql_base . $where_clause .
                " ORDER BY c.course_name ASC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($main_sql);
    foreach ($params as $key => &$val) { $stmt->bindParam($key, $val); }
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['total' => $total_items, 'courses' => $courses]);
} catch (PDOException $e) {
    http_response_code(500);
    error_log("API Error: " . $e->getMessage());
    echo json_encode(['error' => 'Database error']);
}