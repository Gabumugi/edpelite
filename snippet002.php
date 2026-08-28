<?php
// (Your secure database connection code here...)
try {
    $connect = new PDO("mysql:host=localhost;dbname=db_lab4;charset=utf8", "root", "");
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { die("Database Error."); }

// (Your existing pagination, search, and count logic here...)

// --- IMPORTANT CHANGE: Modify the Data Query ---
$data_query = "SELECT course.course_id, course.course_name, course.course_description, 
                      course.course_fee, course.start_date, course.end_date,  -- Added fields
                      department.department_name, professor.Professor_name 
               " . $base_query . $where_clause . " ORDER BY course.course_id ASC LIMIT :start, :limit";

$statement = $connect->prepare($data_query);
// (Your parameter binding logic here...)
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);


// --- HTML Output Generation ---
$output = '
<table class="table table-striped table-bordered table-info">
    <thead class="thead-dark">
        <!-- ... headers ... -->
    </thead>
    <tbody>';

if ($total_data > 0) {
    foreach ($result as $row) {
        // [SECURITY] Use htmlspecialchars to prevent XSS on all output
        $course_id = htmlspecialchars($row["course_id"]);
        $course_name = htmlspecialchars($row["course_name"]);
        // --- NEW DATA FOR BUTTONS ---
        $course_fee = htmlspecialchars($row["course_fee"]);
        $start_date = htmlspecialchars($row["start_date"]);
        $end_date = htmlspecialchars($row["end_date"]);

        $output .= '
        <tr>
            <td>' . htmlspecialchars($row["course_name"]) . '</td>
            <!-- ... other tds ... -->
            <td>' . htmlspecialchars($row["Professor_name"]) . '</td>
            <td>
                <button class="btn btn-sm btn-primary register-btn" 
                        data-course-id="' . $course_id . '" 
                        data-course-name="' . $course_name . '"
                        data-course-fee="' . $course_fee . '"
                        data-start-date="' . $start_date . '"
                        data-end-date="' . $end_date . '"
                        data-registration-type="Onsite">
                    Register
                </button>
            </td>
        </tr>
        ';
    }
}
// (The rest of your output and pagination logic remains the same)
echo $output;
?>