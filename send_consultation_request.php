<?php
// ======================================================== //
//      API SCRIPT TO SEND CONSULTATION REQUEST EMAIL
//      File: send_consultation_request.php
// ======================================================== //

// --- 1. SETUP & DEPENDENCIES ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// This path assumes your 'vendor' folder is in the root directory.
require __DIR__ . '/vendor/autoload.php';

header('Content-Type: application/json');

// --- 2. VALIDATE INPUT ---
$user_name = filter_input(INPUT_POST, 'user_name', FILTER_SANITIZE_STRING);
$user_email = filter_input(INPUT_POST, 'user_email', FILTER_VALIDATE_EMAIL);
$user_company = filter_input(INPUT_POST, 'user_company', FILTER_SANITIZE_STRING) ?: 'Not provided';
$user_message = filter_input(INPUT_POST, 'user_message', FILTER_SANITIZE_STRING);
$admin_email = "info@adepteliteconsulting.com"; // The destination email

if (!$user_name || !$user_email || !$user_message) {
    echo json_encode(['success' => false, 'message' => 'Please fill out all required fields.']);
    exit;
}

// --- 3. PREPARE AND SEND EMAIL ---
$mail = new PHPMailer(true);

try {
    // --- CONFIGURE YOUR SMTP SERVER SETTINGS ---
    // These should be the same settings from your register_action.php file
    $mail->isSMTP();
    $mail->Host       = 'pld112.truehost.cloud';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@adepteliteconsulting.com';
    $mail->Password   = 'mYAo]GsZVoeflc0D';       // <-- CRITICAL: REPLACE THIS
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // --- RECIPIENTS & CONTENT ---
    $mail->setFrom('no-reply@adepteliteconsulting.com', 'Adept Website Form');
    $mail->addAddress($admin_email); // Send the email to yourself
    $mail->addReplyTo($user_email, $user_name); // Set the "Reply-To" to the user's email
    
    $mail->isHTML(true);
    $mail->Subject = 'New Corporate Training Consultation Request';
    
    // Build a professional HTML email body
    $mail->Body    = "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
            <h2 style='color: #0056b3;'>New Consultation Request</h2>
            <p>You have received a new request for corporate training from the website.</p>
            <hr>
            <p><strong>Name:</strong> {$user_name}</p>
            <p><strong>Email:</strong> <a href='mailto:{$user_email}'>{$user_email}</a></p>
            <p><strong>Company:</strong> {$user_company}</p>
            <h3 style='color: #0056b3;'>Message:</h3>
            <div style='background-color: #f8f9fa; border-left: 4px solid #0056b3; padding: 15px;'>
                <p>" . nl2br($user_message) . "</p>
            </div>
        </body>
        </html>
    ";

    $mail->send();

    // --- SEND SUCCESS RESPONSE TO JAVASCRIPT ---
    echo json_encode(['success' => true, 'message' => 'Thank you! Your request has been sent. We will get back to you shortly.']);

} catch (Exception $e) {
    error_log("PHPMailer Error in consultation request: " . $mail->ErrorInfo);
    // Send a generic error to the user but log the specific one
    echo json_encode(['success' => false, 'message' => 'Sorry, the message could not be sent at this time. Please try again later.']);
}
?>