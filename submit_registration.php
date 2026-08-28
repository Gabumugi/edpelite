<?php
// Set the header to indicate that the response will be in JSON format.
// This is crucial for the jQuery AJAX 'success' function to parse it correctly.
header('Content-Type: application/json');

// --- Database Configuration ---
$db_host = "localhost";
$db_name = "akivjigq_adept";
$db_user = "root";
$db_pass = "";

try {
    $connect = new PDO("mysql:host=localhost;dbname=db_lab4;charset=utf8", "root", "");
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit();
}

// Basic validation to check for empty required fields
$required_fields = ['course_id', 'num_participants', 'full_name', 'mobile_number', 'email', 'gender', 'academic_level', 'country', 'organization_name', 'organization_phone', 'organization_email'];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill out all required fields marked with (*).']);
        exit();
    }
}

// Sanitize all inputs
$course_id = intval($_POST['course_id']);
$num_participants = intval($_POST['num_participants']);
$full_name = htmlspecialchars(strip_tags($_POST['full_name']));
$mobile_number = htmlspecialchars(strip_tags($_POST['mobile_number']));
$whatsapp_number = htmlspecialchars(strip_tags($_POST['whatsapp_number']));
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$gender = htmlspecialchars(strip_tags($_POST['gender']));
$academic_level = htmlspecialchars(strip_tags($_POST['academic_level']));
$country = htmlspecialchars(strip_tags($_POST['country']));
// For checkboxes, check if they exist. Use 1 for true, 0 for false.
$needs_accommodation = isset($_POST['needs_accommodation']) ? 1 : 0;
$needs_airport_pickup = isset($_POST['needs_airport_pickup']) ? 1 : 0;
$organization_name = htmlspecialchars(strip_tags($_POST['organization_name']));
$organization_phone = htmlspecialchars(strip_tags($_POST['organization_phone']));
$organization_email = filter_var($_POST['organization_email'], FILTER_SANITIZE_EMAIL);

// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !filter_var($organization_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Please provide valid email addresses.']);
    exit();
}

// Insert into the new `registrations` table
try {
    $query = "INSERT INTO registrations (course_id, registration_type, num_participants, full_name, mobile_number, whatsapp_number, email, gender, academic_level, country, needs_accommodation, needs_airport_pickup, organization_name, organization_phone, organization_email) 
              VALUES (:course_id, :reg_type, :num_participants, :full_name, :mobile, :whatsapp, :email, :gender, :academic, :country, :accom, :pickup, :org_name, :org_phone, :org_email)";

    $statement = $connect->prepare($query);

    $statement->execute([
        ':course_id' => $course_id,
        ':reg_type' => 'Onsite', // Hardcoded as per form design
        ':num_participants' => $num_participants,
        ':full_name' => $full_name,
        ':mobile' => $mobile_number,
        ':whatsapp' => $whatsapp_number,
        ':email' => $email,
        ':gender' => $gender,
        ':academic' => $academic_level,
        ':country' => $country,
        ':accom' => $needs_accommodation,
        ':pickup' => $needs_airport_pickup,
        ':org_name' => $organization_name,
        ':org_phone' => $organization_phone,
        ':org_email' => $organization_email
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Registration submitted successfully! An invoice will be sent to your email.']);

} catch (PDOException $e) {
    // In production, log $e->getMessage() instead of showing it
    echo json_encode(['status' => 'error', 'message' => 'A server error occurred. Please try again.']);
}

?>