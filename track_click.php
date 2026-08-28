<?php
require 'include/db_connect.php';

header('Content-Type: application/json');

$course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;

if ($course_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid course ID']);
    exit;
}

$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

try {
    $stmt = $pdo->prepare("
        INSERT INTO course_clicks (course_id, clicked_at, ip_address, user_agent)
        VALUES (:course_id, NOW(), :ip_address, :user_agent)
    ");
    $stmt->execute([
        'course_id' => $course_id,
        'ip_address' => $ip_address,
        'user_agent' => $user_agent
    ]);
    
    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
