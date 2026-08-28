<?php
// ===================================================================
//      SECURE & SEO-OPTIMIZED PDF LINK AUDIT SCRIPT
// ===================================================================

declare(strict_types=1);
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- 1. CRITICAL: APPLY ADMIN SECURITY ---
// This script now requires the admin to be logged in.
require_once 'include/admin_config.php'; 
session_start();

if (!isset($_SESSION['is_admin_logged_in'])) {
    // If not logged in, show a simple access denied message.
    // The main admin page should be used for login.
    http_response_code(403); // Forbidden
    die("<!DOCTYPE html><html><head><title>Access Denied</title></head><body><h1>Access Denied</h1><p>You must be logged in as an administrator to access this tool. Please <a href='admin_courses.php'>login here</a>.</p></body></html>");
}

// --- 2. Database Connection ---
require 'include/db_connect.php';

// --- CONFIGURATION ---
$pdf_directory = '/curriculums/'; // The web-accessible path to your PDF folder

// --- HTML Styling ---
echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>";
// --- SEO FIX 1: Prevent search engine indexing ---
echo "<meta name='robots' content='noindex, nofollow'>";
// --- SEO FIX 2: More descriptive title for browser tabs ---
echo "<title>PDF Link Audit Report | Adept Admin</title>";
echo "<style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; padding: 20px; color: #333; background-color: #f8f9fa; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h1, h2 { color: #0d3b4e; border-bottom: 2px solid #eef2f6; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.95rem; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
        th { background-color: #f0f4f8; font-weight: 600; }
        .success { color: #155724; font-weight: bold; border: 1px solid #c3e6cb; background: #d4edda; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .error { color: #721c24; border: 1px solid #f5c6cb; background: #f8d7da; padding: 15px; border-radius: 5px; margin-top: 20px;}
        .error-filename { color: #dc3545; font-family: monospace; font-weight: bold; }
        .path-info { background-color: #e9ecef; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 0.9rem; margin-top: 1rem; }
        .report-meta { font-size: 0.9rem; color: #6c757d; text-align: right; }
      </style>";
echo "</head><body><div class='container'>";

// --- REPORT HEADER ---
echo "<h1>PDF Curriculum Link Audit</h1>";
// --- REPORTING FIX: Add a timestamp ---
echo "<p class='report-meta'>Report generated on: " . date('Y-m-d H:i:s T') . "</p>";


// --- 3. Fetch all courses that have a PDF filename assigned ---
try {
    $stmt = $pdo->query("SELECT course_id, course_name, pdf_filename FROM course WHERE pdf_filename IS NOT NULL AND pdf_filename != '' ORDER BY course_id ASC");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<h2 class='error'>Database Error: Could not fetch courses. " . htmlspecialchars($e->getMessage()) . "</h2></div></body></html>");
}

// --- REPORTING FIX: Add the full server path for debugging clarity ---
$full_server_path_base = $_SERVER['DOCUMENT_ROOT'] . $pdf_directory;
echo "<p>Checking <strong>" . count($courses) . "</strong> courses that have a PDF filename linked in the database.</p>";
echo "<p class='path-info'>Looking for files inside server directory: <strong>" . htmlspecialchars($full_server_path_base) . "</strong></p>";


// --- 4. Loop through each course and check if the file exists ---
$broken_links = [];
foreach ($courses as $course) {
    $pdf_filename = $course['pdf_filename'];
    $full_server_path_to_file = $full_server_path_base . $pdf_filename;

    if (!file_exists($full_server_path_to_file)) {
        $broken_links[] = $course;
    }
}

// --- 5. Generate the final report ---
echo "<hr style='margin: 2rem 0;'>";
if (empty($broken_links)) {
    echo "<h2 class='success'>✅ Success! All " . count($courses) . " linked PDF files were found on the server. There are no broken links.</h2>";
} else {
    echo "<h2 class='error'>Audit Failed: Found " . count($broken_links) . " Broken PDF Links</h2>";
    echo "<p>The following courses have a filename in the database, but the corresponding file could not be found. This will cause 404 Not Found errors for users.</p>";
    
    echo "<table>";
    echo "<thead><tr><th>Course ID</th><th>Course Name</th><th>Missing Filename (from DB)</th></tr></thead>";
    echo "<tbody>";
    foreach ($broken_links as $broken_link) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars((string)$broken_link['course_id']) . "</td>";
        echo "<td>" . htmlspecialchars($broken_link['course_name']) . "</td>";
        echo "<td class='error-filename'>" . htmlspecialchars($broken_link['pdf_filename']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";

    echo "<h2 style='margin-top: 2rem;'>How to Fix</h2>";
    echo "<p>To fix these issues, you must ensure that each filename listed above exists inside the server directory. You can either:</p>";
    echo "<ul><li>Upload the missing PDF file with the exact name shown.</li><li>Go to the <a href='admin_courses.php'>Course Admin</a> page to correct the filename in the database for that course.</li></ul>";
}

echo "</div></body></html>";
?>