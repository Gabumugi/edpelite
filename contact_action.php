<?php
header('Content-Type: application/json');

// Basic security checks
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Your email address where messages will be sent
$recipient_email = "info@adepteliteconsulting.com"; 

// Sanitize and validate input
$name = filter_var(trim($_POST['name'] ?? ''), FILTER_SANITIZE_STRING);
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$subject = filter_var(trim($_POST['subject'] ?? ''), FILTER_SANITIZE_STRING);
$message = filter_var(trim($_POST['message'] ?? ''), FILTER_SANITIZE_STRING);

if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($subject) || empty($message)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill out all fields correctly.']);
    exit;
}

// Prepare email content
$email_subject = "New Contact Form Message: " . $subject;
$email_body = "You have received a new message from your website contact form.\n\n";
$email_body .= "Name: $name\n";
$email_body .= "Email: $email\n\n";
$email_body .= "Message:\n$message\n";

// Prepare email headers
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Send the email
if (mail($recipient_email, $email_subject, $email_body, $headers)) {
    echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent successfully.']);
} else {
    // This part is crucial for debugging on the server if emails don't send
    error_log("Mail function failed for contact form submission.");
    echo json_encode(['status' => 'error', 'message' => 'Sorry, we could not send your message at this time. Please try again later.']);
}
?>