<?php
// ========================================================================
//  MODERN, PROFESSIONAL & OPTIMIZED PDF CATALOG GENERATOR (Final Corrected Version)
// ========================================================================

declare(strict_types=1);

// --- 1. High-Performance Configuration ---
set_time_limit(600);
ini_set('memory_limit', '512M');

// --- CRITICAL FIX 1: Verify Composer Autoloader exists ---
$autoloader = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloader)) {
    http_response_code(500);
    exit("Server Configuration Error: The required PDF library is not installed. Please run 'composer install' on the server.");
}
require_once $autoloader;
require 'include/db_connect.php';

// --- CRITICAL FIX 2: Define the BASE_PATH constant ---
// This defines the root directory of your website on the server.
define('BASE_PATH', __DIR__);

use Dompdf\Dompdf;
use Dompdf\Options;

// --- 2. Professional Error Handling ---
function handle_error(string $message, ?\Throwable $exception = null): void {
    if ($exception) {
        error_log("PDF Generation Error: " . $exception->getMessage());
    }
    http_response_code(500);
    exit("Error: Could not generate the catalog. " . htmlspecialchars($message));
}

// --- 3. Get and Validate Category ID ---
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($category_id <= 0) {
    handle_error("A valid category ID was not provided.");
}

// --- 4. HIGH-PERFORMANCE DATA FETCHING ---
try {
    $cat_stmt = $pdo->prepare("SELECT category_name, category_description FROM categories WHERE category_id = ?");
    $cat_stmt->execute([$category_id]);
    $category = $cat_stmt->fetch(PDO::FETCH_ASSOC);
    if (!$category) {
        handle_error("The requested category was not found.");
    }

    $course_sql = "
        SELECT 
            c.course_id, c.course_name, c.course_description, d.duration_days,
            s.start_date, s.location_city, s.training_mode
        FROM course c
        LEFT JOIN duration d ON c.duration_id = d.duration_id
        LEFT JOIN course_schedules s ON c.course_id = s.course_id AND s.start_date >= CURDATE() AND s.status = 'Open'
        WHERE c.category_id = ?
        ORDER BY c.course_name ASC, s.start_date ASC
    ";
    $course_stmt = $pdo->prepare($course_sql);
    $course_stmt->execute([$category_id]);
    $results = $course_stmt->fetchAll(PDO::FETCH_ASSOC);

    $courses = [];
    foreach ($results as $row) {
        $courseId = $row['course_id'];
        if (!isset($courses[$courseId])) {
            $courses[$courseId] = [
                'course_name' => $row['course_name'],
                'course_description' => $row['course_description'],
                'duration_days' => $row['duration_days'],
                'schedules' => []
            ];
        }
        if ($row['start_date'] && count($courses[$courseId]['schedules']) < 4) {
            $courses[$courseId]['schedules'][] = ['start_date' => $row['start_date'], 'location_city' => $row['location_city'], 'training_mode' => $row['training_mode']];
        }
    }
} catch (PDOException $e) {
    handle_error("A database error occurred.", $e);
}

// --- 5. Prepare Content & Assets ---
$category_name = htmlspecialchars($category['category_name']);
$category_description = htmlspecialchars($category['category_description']);
$current_year = date('Y');

function get_image_base64(string $path): string {
    $full_path = BASE_PATH . $path;
    if (file_exists($full_path)) {
        $type = pathinfo($full_path, PATHINFO_EXTENSION);
        return 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($full_path));
    }
    return '';
}
$logo_base64 = get_image_base64('/Infodata/Adept_Elite_Logode.png');


// --- 6. Build Dynamic HTML Content ---
$toc_html = "";
foreach ($courses as $course) {
    $toc_html .= "<li><a href='#course-" . crc32($course['course_name']) . "'>" . htmlspecialchars($course['course_name']) . "</a></li>";
}
$course_pages_html = "";
foreach ($courses as $course) {
    $schedule_html = "<ul>";
    if (!empty($course['schedules'])) {
        foreach ($course['schedules'] as $schedule) {
            $date = new DateTime($schedule['start_date']);
            $location_icon = $schedule['training_mode'] === 'Online' ? '🌐' : '📍';
            $schedule_html .= "<li><strong>" . $date->format('M j, Y') . "</strong> &mdash; {$location_icon} " . htmlspecialchars($schedule['location_city']) . "</li>";
        }
    } else {
        $schedule_html .= "<li>Contact us for upcoming dates.</li>";
    }
    $schedule_html .= "</ul>";
    $course_pages_html .= "<div class='course-page' id='course-" . crc32($course['course_name']) . "'><h1 class='course-title'>" . htmlspecialchars($course['course_name']) . "</h1><p class='course-meta'>Duration: " . htmlspecialchars($course['duration_days'] ?? '5') . " Days</p><h2 class='section-title'>Course Overview</h2><p>" . nl2br(htmlspecialchars($course['course_description'] ?? 'Details to be updated.')) . "</p><h2 class='section-title'>Upcoming Schedules</h2>{$schedule_html}</div>";
}

// --- 7. Assemble Final HTML Document using Heredoc ---
$html_content = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    
    <!-- 3. FAVICONS & ICONS -->
    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
    <link rel="manifest" href="/images/favicons/site.webmanifest">
    <link rel="icon" href="/images/favicons/favicon.svg" type="image/svg+xml">
    <link rel="shortcut icon" href="/favicon.ico">
    <!-- 4. STYLESHEETS & SCRIPTS -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://ajax.googleapis.com" crossorigin>
    
    <link rel="stylesheet" href="/css/blog.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <div id="footer">
        <span class="footer-text"><img src="{$logo_base64}" class="logo"> Adept Training Center</span>
        <span class="page-number">Page </span>
    </div>
    <div class="cover-page">
        <div class="cover-content">
            <h1 class="cover-title">{$category_name}</h1>
            <p class="cover-subtitle">{$category_description}</p>
        </div>
        <div class="cover-footer"><p>Adept Training Center | Course Catalog {$current_year}</p></div>
    </div>
    <div class="toc-page">
        <h1 class="toc-title">Table of Contents</h1>
        <ul class="toc-list">{$toc_html}</ul>
    </div>
    {$course_pages_html}
</body>
</html>
HTML;


// --- 8. Generate & Stream the PDF ---
try {
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html_content);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $safe_filename = "Adept_Catalog_" . preg_replace('/[^A-Za-z0-9_\-]/', '_', $category_name) . ".pdf";
    
    $dompdf->stream($safe_filename, ["Attachment" => 0]);

} catch (Exception $e) {
    handle_error("The PDF could not be generated.", $e);
}