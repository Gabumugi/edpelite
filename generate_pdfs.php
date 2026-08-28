<?php
// ======================================================== //
//      AUTOMATED PDF CURRICULUM GENERATOR SCRIPT (FINAL)
// ======================================================== //

ini_set('display_errors', 1);
error_reporting(E_ALL);
set_time_limit(600); 

require __DIR__ . '/vendor/autoload.php';
require 'include/db_connect.php'; 

use Dompdf\Dompdf;
use Dompdf\Options;

// --- CONFIGURATION ---
$unmatched_file = 'unmatched_courses.json';
$output_directory = 'curriculums/';
$template_file = 'curriculum_template.php';
// --- END CONFIGURATION ---

// --- HTML Helper for Browser Output ---
function page_header() {
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>PDF Generation</title><style>body {font-family: sans-serif; padding: 20px;} h1 {color: #0d3b4e;} .log {border: 1px solid #ccc; padding: 10px; background: #f8f9fa; max-height: 500px; overflow-y: auto;} .success {color: green;} .error {color: red;}</style></head><body><h1>Automated PDF Generator</h1><div class='log'>";
}
function page_footer() {
    echo "</div></body></html>";
}

page_header();

// --- 1. Read the list of unmatched courses ---
if (!file_exists($unmatched_file)) { die("<p class='error'>Error: '{$unmatched_file}' not found. Run match_pdfs.php first.</p>"); }
$unmatched_courses = json_decode(file_get_contents($unmatched_file), true);

if (empty($unmatched_courses)) { die("<p class='success'>No unmatched courses found. All PDFs are up to date!</p>"); }
echo "<p>Found " . count($unmatched_courses) . " courses to process...</p><hr>";

// --- 2. Prepare template and logo ---
if (!file_exists($template_file)) { die("<p class='error'>Error: Template '{$template_file}' not found.</p>"); }
$template_html = file_get_contents($template_file);
$logo_base64 = '';
if (file_exists('images/Adept_Training_Center_Logo.png')) {
    $logo_data = file_get_contents('images/Adept_Training_Center_Logo.png');
    $logo_base64 = 'data:image/png;base64,' . base64_encode($logo_data);
}

// --- 3. Loop, fetch data, and generate PDFs ---
foreach ($unmatched_courses as $course_info) {
    $course_id = $course_info['course_id'];
    echo "<p>Processing Course ID: {$course_id} - " . htmlspecialchars($course_info['course_name']) . "... ";

    try {
        // Fetch ALL curriculum columns for this course
        $sql = "SELECT c.*, d.duration_days 
                FROM course AS c 
                LEFT JOIN duration AS d ON d.duration_id = c.duration_id
                WHERE c.course_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $course_id]);
        $course_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$course_data) {
            echo "<span class='error'>Failed. Could not find in database.</span></p>";
            continue; 
        }

        // Fill the template
        $pdf_html = str_replace('{{ADEPT_LOGO_BASE64}}', $logo_base64, $template_html);
        
        // Loop through all course data and replace placeholders
        foreach($course_data as $key => $value) {
            $placeholder = '{{' . strtoupper($key) . '}}';
            // Allow HTML for curriculum fields, otherwise escape for safety
            $is_html_safe = in_array($key, ['learning_objectives', 'target_audience', 'prerequisites', 'teaching_methodology', 'materials_provided', 'day_by_day_curriculum']);
            $replacement = $is_html_safe ? ($value ?? '') : htmlspecialchars($value ?? '');
            $pdf_html = str_replace($placeholder, $replacement, $pdf_html);
        }

        // Generate the PDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($pdf_html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf_output = $dompdf->output();

        // Save the PDF
        $clean_name = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $course_data['course_name']));
        $pdf_filename = "course-" . $course_id . "-" . $clean_name . ".pdf";
        file_put_contents($output_directory . $pdf_filename, $pdf_output);
        
        echo "<span class='success'>Generated successfully.</span></p>";

    } catch (Exception $e) {
        echo "<span class='error'>An error occurred: " . $e->getMessage() . "</span></p>";
    }
}

echo "<hr><p><strong>Process complete.</strong> You can now re-run <strong>match_pdfs.php</strong>.</p>";
page_footer();
?>