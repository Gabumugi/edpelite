<?php
// ========================================================================
//  MODERN, PROFESSIONAL & OPTIMIZED API ENDPOINT: fetch_categories.php
// ========================================================================

declare(strict_types=1);

header('Content-Type: application/json');
header('Cache-Control: max-age=300, public');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method. Please use GET.'
    ]);
    exit;
}

require __DIR__ . '/include/db_connect.php';

function resolveCategoryImagePath(?string $label): string
{
    $categoryDir = __DIR__ . '/assets/categories';
    $fallbacks = [
        '/assets/random-fallbacks/fallback-1.jpg',
        '/assets/random-fallbacks/fallback-2.jpg',
        '/assets/random-fallbacks/fallback-3.jpg',
        '/assets/random-fallbacks/fallback-4.jpg',
        '/assets/random-fallbacks/fallback-5.jpg',
        '/assets/random-fallbacks/fallback-6.jpg',
        '/assets/random-fallbacks/fallback-7.jpg',
        '/assets/random-fallbacks/fallback-8.jpg'
    ];

    if (empty($label)) {
        return $fallbacks[0];
    }

    $normalized = strtolower(trim($label));
    $normalized = preg_replace('/[^a-z0-9]+/', '-', $normalized);
    $normalized = trim((string) $normalized, '-');

    if (is_dir($categoryDir)) {
        $files = scandir($categoryDir);
        if (is_array($files)) {
            foreach ($files as $file) {
                if ($file === '.' || $file === '..' || is_dir($categoryDir . DIRECTORY_SEPARATOR . $file)) {
                    continue;
                }

                $candidate = strtolower(pathinfo($file, PATHINFO_FILENAME));
                if ($candidate === $normalized || str_contains($candidate, $normalized) || str_contains($normalized, $candidate)) {
                    return '/assets/categories/' . rawurlencode($file);
                }
            }
        }
    }

    return $fallbacks[0];
}

try {
    // Ensure database connection is available
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Database connection unavailable.'
        ]);
        exit;
    }
    
    $has_categories_table = false;
    if (!empty($pdo)) {
        $has_categories_table = (bool) $pdo->query(
            "SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1"
        )->fetchColumn();
    }

    if ($has_categories_table) {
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
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $sql = "
            SELECT
                c.course_id AS category_id,
                c.course_name AS category_name,
                c.course_description AS category_description,
                c.course_name AS category_image_url
            FROM course c
            ORDER BY c.course_name ASC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    foreach ($items as &$item) {
        $label = $item['category_name'] ?? $item['course_name'] ?? null;
        $imagePath = $item['category_image_url'] ?? null;

        if (empty($imagePath) || !str_contains((string) $imagePath, '/assets/')) {
            $item['category_image_url'] = resolveCategoryImagePath((string) $label);
        } elseif (str_contains((string) $imagePath, 'Adept_Elite_Logo') || str_contains((string) $imagePath, 'default-')) {
            $item['category_image_url'] = resolveCategoryImagePath((string) $label);
        }
    }
    unset($item);

    echo json_encode([
        'status' => 'success',
        'items' => $items
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    error_log('API Error in fetch_categories.php: ' . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'A server error occurred while fetching categories.'
    ]);
    exit;
}

