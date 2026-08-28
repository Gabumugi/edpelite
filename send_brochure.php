<?php
require_once 'include/db_connect.php';

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // <-- This is now valid because Composer installed PHPMailer

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['course_id'])) {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $course_id = (int)$_POST['course_id'];

    if (!$email) {
        die('Invalid email address.');
    }

    // Fetch course
    $stmt = $pdo->prepare("SELECT course_name, pdf_filename FROM course WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();

    if (!$course || empty($course['pdf_filename'])) {
        die('Brochure not available.');
    }

    $file_path = __DIR__ . '/curriculums/' . $course['pdf_filename'];
    if (!file_exists($file_path)) {
        die('Brochure file missing.');
    }

    // Email using PHPMailer (Gmail SMTP as example)
    $mail = new PHPMailer(true);
    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';            // Use your SMTP provider
        $mail->SMTPAuth = true;
        $mail->Username = 'yourgmail@gmail.com';   // <-- Your Gmail
        $mail->Password = 'your-app-password';     // <-- App password (not your Gmail login)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('yourgmail@gmail.com', 'Adept Training Center');
        $mail->addAddress($email);
        $mail->Subject = 'Your Requested Brochure: ' . $course['course_name'];
        $mail->Body = "Thank you for your interest in the course: " . $course['course_name'] . "\n\nThe brochure is attached.";

        $mail->addAttachment($file_path);
        $mail->send();

        // Log download
        $log = $pdo->prepare("INSERT INTO brochure_downloads (course_id, user_email) VALUES (?, ?)");
        $log->execute([$course_id, $email]);

        // Respond via JavaScript
        echo "<script>
            alert('Brochure sent to your email!');
            window.history.back();
        </script>";
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    echo "Invalid request.";
}
