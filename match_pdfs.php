<?php
// ===================================================================
//      PHP SCRIPT TO MATCH PDFS & EXPORT UNMATCHED COURSES
// ===================================================================

// --- CONFIGURATION ---
$pdf_directory = 'curriculums/'; 
$similarity_threshold = 35; 
$unmatched_export_file = 'unmatched_courses.json'; // The new file to be created

// --- END CONFIGURATION ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'include/db_connect.php';

// --- HTML Styling (No changes) ---
echo "<!DOCTYPE html>... etc ..."; // Your existing style block

echo "<h1>PDF to Course Matching & Export Tool</h1>";

// --- Step 1 & 2: Read PDFs and Fetch Courses (No changes) ---
if (!is_dir($pdf_directory)) { /* ... */ }
$pdf_files = array_diff(scandir($pdf_directory), array('..', '.'));
try {
    $stmt = $pdo->query("SELECT course_id, course_name FROM course ORDER BY course_name ASC");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { /* ... */ }
echo "<p>Found " . count($pdf_files) . " files and " . count($courses) . " courses.</p>";

// --- Step 3 & 4: Loop, Match, and Collect Unmatched ---
$update_statements = [];
$already_matched_pdfs = [];
$unmatched_courses_for_export = []; // NEW: Array for the JSON export

echo "<h2>Matching Results (Threshold: {$similarity_threshold}%):</h2><pre>";

foreach ($courses as $course) {
    $best_match_file = null;
    $best_match_score = 0;
    $course_name_clean = strtolower(preg_replace('/[\s&()-:,]+/', ' ', $course['course_name']));

    foreach ($pdf_files as $pdf_file) {
        if (in_array($pdf_file, $already_matched_pdfs) || is_dir($pdf_directory . $pdf_file)) {
            continue;
        }
        $pdf_name_clean = strtolower(str_replace('_', ' ', pathinfo($pdf_file, PATHINFO_FILENAME)));
        similar_text($course_name_clean, $pdf_name_clean, $percent);
        if ($percent > $best_match_score) {
            $best_match_score = $percent;
            $best_match_file = $pdf_file;
        }
    }

    if ($best_match_score >= $similarity_threshold) {
        // This part is the same: display the match and create the SQL
        echo "<div class='match'>...</div><br>";
        $escaped_filename = $pdo->quote($best_match_file);
        $update_statements[] = "UPDATE `course` SET `pdf_filename` = {$escaped_filename} WHERE `course_id` = {$course['course_id']};";
        $already_matched_pdfs[] = $best_match_file;
    } else {
        // This part is the same: display that no match was found
        echo "<div class='no-match'>...</div><br>";
        
        // NEW: Add the course to our export array
        $unmatched_courses_for_export[] = [
            'course_id' => $course['course_id'],
            'course_name' => $course['course_name']
        ];
    }
}

echo "</pre>";

// ===================================================================
//      *** NEW: EXPORT UNMATCHED COURSES TO A JSON FILE ***
// ===================================================================
echo "<hr><h2>Exporting Unmatched Courses</h2>";
if (!empty($unmatched_courses_for_export)) {
    // Convert the array to a nicely formatted JSON string
    $json_data = json_encode($unmatched_courses_for_export, JSON_PRETTY_PRINT);
    
    // Attempt to write the JSON data to the specified file
    if (file_put_contents($unmatched_export_file, $json_data) !== false) {
        echo "<p class='match'>Successfully exported " . count($unmatched_courses_for_export) . " unmatched courses to the file: <strong>{$unmatched_export_file}</strong></p>";
    } else {
        echo "<p class='error'>Error: Could not write to the file '{$unmatched_export_file}'. Please check file permissions.</p>";
    }
} else {
    echo "<p>No unmatched courses to export. All courses were successfully matched!</p>";
}
// ===================================================================


// --- Step 5: Output the generated SQL (No changes) ---
echo "<hr><h2>Generated SQL Statements</h2>";
if (!empty($update_statements)) {
    echo "<pre class='sql'>" . implode("\n", $update_statements) . "</pre>";
} else {
    echo "<p>No SQL statements were generated.</p>";
}


// --- Display the Unmatched Report on screen (No changes) ---
if (!empty($unmatched_courses_for_export)) {
    echo "<hr><h2>Unmatched Courses Report (On Screen)</h2>";
    echo "<table>...</table>"; // Your existing table code
}

echo "</div></body></html>";
?>