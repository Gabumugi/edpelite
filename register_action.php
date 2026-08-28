<?php
// ======================================================== //
//      FINAL, BULLETPROOF, PRODUCTION-READY register_action.php
//      (With Output Buffering for Guaranteed Clean JSON Response)
// ======================================================== //

// --- STEP 1: START OUTPUT BUFFERING ---
// This "catches" any stray output (warnings, notices, whitespace)
// to ensure that the only thing sent to the browser is our final JSON response.
ob_start();

// --- 1. INITIAL SETUP & INCLUDES ---
require __DIR__ . '/vendor/autoload.php';
require 'include/db_connect.php'; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Converts a number to its word representation.
 */
function numberToWords($number) {
    if (!class_exists('NumberFormatter')) {
        return '(Number to words conversion unavailable - intl extension missing)';
    }
    $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
    return ucwords($formatter->format($number));
}

/**
 * The final, bulletproof response function.
 * It cleans any previous output, sends a clean JSON response, and stops the script.
 *
 * @param string $status  Should be 'success' or 'error'.
 * @param string $message The message to send back to the user.
 */
function send_json_response($status, $message) {
    // --- STEP 2: CLEAN THE BUFFER ---
    // Discard any warnings or notices that were "caught" by ob_start().
    ob_end_clean();

    // Set headers for a clean JSON response.
    header('Content-Type: application/json');
    http_response_code($status === 'success' ? 200 : 400);
    
    // Encode the response and send it.
    echo json_encode(['status' => $status, 'message' => $message]);
    
    // Stop the script immediately.
    exit;
}

// --- 2. PROCESS THE REQUEST ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 2a. VALIDATE & SANITIZE FORM DATA ---
    $course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    $applicant_name = filter_input(INPUT_POST, 'student_name', FILTER_SANITIZE_STRING);
    $invoicing_email = filter_input(INPUT_POST, 'invoicing_email', FILTER_VALIDATE_EMAIL);
    $num_individuals = filter_input(INPUT_POST, 'num_individuals', FILTER_VALIDATE_INT);
    $schedule_id = filter_input(INPUT_POST, 'schedule_id', FILTER_SANITIZE_STRING);
    $training_center = filter_input(INPUT_POST, 'training_center', FILTER_SANITIZE_STRING);
    
    if (!$course_id || !$applicant_name || !$invoicing_email || !$num_individuals || !$schedule_id) {
        send_json_response('error', 'Required fields are missing. Please fill out the form completely.');
    }
    
    $organisation_name = filter_input(INPUT_POST, 'organization_name', FILTER_SANITIZE_STRING) ?: 'N/A';
    $total_fees_usd = filter_input(INPUT_POST, 'total_fees_usd', FILTER_VALIDATE_FLOAT);
    
    // --- 2b. FETCH COURSE & SCHEDULE DETAILS ---
    try {
        $stmt = $pdo->prepare("SELECT course_name FROM course WHERE course_id = ?");
        $stmt->execute([$course_id]);
        $course_name = $stmt->fetchColumn();
        if (!$course_name) {
            send_json_response('error', "The selected course could not be found. Please try again.");
        }
    } catch (PDOException $e) {
        error_log("DB Error fetching course name: " . $e->getMessage());
        send_json_response('error', 'A server error occurred while verifying the course.');
    }

    $schedule_details_text = 'Custom Date Requested';
    if (is_numeric($schedule_id)) {
        try {
            $stmt = $pdo->prepare("SELECT start_date, end_date FROM course_schedules WHERE schedule_id = ?");
            $stmt->execute([$schedule_id]);
            $schedule = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($schedule) {
                $start_date = date("F j, Y", strtotime($schedule['start_date']));
                $end_date = date("F j, Y", strtotime($schedule['end_date']));
                $schedule_details_text = "From {$start_date} to {$end_date}";
            }
        } catch(PDOException $e) {
            error_log("Could not fetch schedule details: " . $e->getMessage());
        }
    }

    // --- 2c. SAVE REGISTRATION TO DATABASE ---
    try {
        $sql = "INSERT INTO registrations (course_id, schedule_id, training_center, student_name, organization_name, num_individuals, total_fees_usd, invoicing_email, registration_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $course_id, $schedule_id, $training_center, $applicant_name, 
            $organisation_name, $num_individuals, $total_fees_usd, $invoicing_email
        ]);
        $registration_id = $pdo->lastInsertId();
        
        $update_sql = "UPDATE course SET registration_count = registration_count + 1 WHERE course_id = ?";
        $update_stmt = $pdo->prepare($update_sql);
        $update_stmt->execute([$course_id]);
    } catch (PDOException $e) {
        error_log("DB Error saving registration: " . $e->getMessage());
        send_json_response('error', 'A database error occurred while saving your registration. Please try again.');
    }

    // --- 2d. GENERATE PDF INVOICE ---
    $invoice_no = "INV-" . date("Y") . "-" . str_pad($registration_id, 4, '0', STR_PAD_LEFT);
    $date_of_issue = date("F j, Y");
    $subtotal = $total_fees_usd / 1.16;
    $vat_amount = $total_fees_usd - $subtotal;
    $total_in_words = numberToWords($total_fees_usd);
    $logo_base64 = '';
    if (file_exists('images/Adept_Training_Center_Logo.png')) {
        $logo_data = file_get_contents('images/Adept_Training_Center_Logo.png');
        $logo_base64 = 'data:image/png;base64,' . base64_encode($logo_data);
    }

    $invoice_html = file_get_contents('invoice_template.php');
    $invoice_html = str_replace('{{ADEPT_LOGO_BASE64}}', $logo_base64, $invoice_html);
    $invoice_html = str_replace('{{INVOICE_NO}}', $invoice_no, $invoice_html);
    $invoice_html = str_replace('{{DATE_OF_ISSUE}}', $date_of_issue, $invoice_html);
    $invoice_html = str_replace('{{APPLICANT_NAME}}', $applicant_name, $invoice_html);
    $invoice_html = str_replace('{{ORGANISATION_NAME}}', $organisation_name, $invoice_html);
    $invoice_html = str_replace('{{INVOICING_EMAIL}}', $invoicing_email, $invoice_html);
    $invoice_html = str_replace('{{COURSE_NAME}}', $course_name, $invoice_html);
    $invoice_html = str_replace('{{TRAINING_CENTER}}', htmlspecialchars($training_center), $invoice_html);
    $invoice_html = str_replace('{{SCHEDULE_DETAILS}}', $schedule_details_text, $invoice_html);
    $invoice_html = str_replace('{{NUM_INDIVIDUALS}}', $num_individuals, $invoice_html);
    $invoice_html = str_replace('{{SUBTOTAL_FEE}}', number_format($subtotal, 2), $invoice_html);
    $invoice_html = str_replace('{{VAT_AMOUNT}}', number_format($vat_amount, 2), $invoice_html);
    $invoice_html = str_replace('{{TOTAL_FEE}}', number_format($total_fees_usd, 2), $invoice_html);
    $invoice_html = str_replace('{{TOTAL_IN_WORDS}}', $total_in_words, $invoice_html);
    
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($invoice_html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $pdf_output = $dompdf->output();
    $pdf_filename = "Invoice-{$invoice_no}.pdf";
    
    // --- 2e. SEND CONFIRMATION EMAIL WITH PDF ---
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'pld112.truehost.cloud';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@adepteliteconsulting.com';
        $mail->Password   = 'mYAo]GsZVoeflc0D';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;                           

        $mail->setFrom('info@adepteliteconsulting.com', 'Adept Training Center');
        $mail->addAddress($invoicing_email, $applicant_name);
        $mail->addBCC('info@adepteliteconsulting.com');
        $mail->addBCC('trainingcenteradept@gmail.com');
        $mail->addBCC('jamenya1988@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "Registration Confirmation & Invoice ({$invoice_no})";
        $mail->Body    = "Dear {$applicant_name},<br><br>Thank you for registering for the course: <b>{$course_name}</b>. Please find your invoice attached. If you do not see it, please check your spam folder.<br><br>Best regards,<br>The Adept Team";
        $mail->addStringAttachment($pdf_output, $pdf_filename);

        $mail->send();

        send_json_response('success', "Registration Successful! A confirmation and invoice has been sent to {$invoicing_email}.");

    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        send_json_response('error', "Your registration was saved, but the confirmation email could not be sent. Please contact our support team.");
    }

} else {
    send_json_response('error', 'Invalid request method.');
}

// --- STEP 3: FINAL CLEANUP ---
// This ensures that if the script somehow finishes without calling exit,
// the buffer is still cleaned and nothing extra is sent.
ob_end_flush();
?>