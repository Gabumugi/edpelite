<?php

// --- CONFIGURATION ---
$pdf_directory = 'curriculums/';
// --- END CONFIGURATION ---

// --- Simple HTML Styling for the Report ---
echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>PDF File Count</title>";
echo "<style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; padding: 20px; color: #333; }
        h1, h2 { color: #0d3b4e; }
        .container { max-width: 800px; margin: 0 auto; background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6; }
        ul { list-style-type: none; padding-left: 0; }
        li { background: #fff; padding: 8px 12px; border-radius: 4px; margin-bottom: 5px; border: 1px solid #e9ecef; }
        .error { color: red; font-weight: bold; }
      </style>";
echo "</head><body><div class='container'>";

echo "<h1>PDF File Report</h1>";

// Check if the directory exists
if (!is_dir($pdf_directory)) {
    echo "<h2 class='error'>Error: The specified directory '{$pdf_directory}' was not found.</h2></div></body></html>";
    exit;
}

// Use glob() to find all files ending with .pdf, .PDF, etc. (case-insensitive)
$pdf_files = glob($pdf_directory . "*.{pdf,PDF}", GLOB_BRACE);

if ($pdf_files === false) {
    // glob() can return false on error
    echo "<h2 class='error'>Error reading the directory.</h2></div></body></html>";
    exit;
}

// Count the number of files found
$file_count = count($pdf_files);

// Display the result
echo "<h2>Total Count: {$file_count} PDF files found in '{$pdf_directory}'.</h2>";

// If files were found, list them
if ($file_count > 0) {
    echo "<h3>File List:</h3>";
    echo "<ul>";
    foreach ($pdf_files as $file) {
        // Use basename() to show just the filename, not the full path
        echo "<li>" . htmlspecialchars(basename($file)) . "</li>";
    }
    echo "</ul>";
}

echo "</div></body></html>";

?>