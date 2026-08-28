<?php

declare(strict_types=1);

// --- 1. Set Professional Headers ---
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// --- 2. Enforce Correct HTTP Method ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// --- 3. Database Connection ---
require 'include/db_connect.php';

// --- 4. Get, Validate, and Sanitize Input ---
$email = trim($_POST['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address.']);
    exit;
}

// --- 5. Business Logic: Check for Duplicates & Insert ---
try {
    // Check if the email already exists
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM subscribers WHERE email = ?");
    $stmt_check->execute([$email]);
    if ($stmt_check->fetchColumn() > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Thank you! You are already subscribed.']);
        exit;
    }

    // If not a duplicate, insert the new email
    $stmt_insert = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
    
    if ($stmt_insert->execute([$email])) {
        // --- 6. Send Successful Response ---
        echo json_encode(['status' => 'success', 'message' => 'Success! You have been added to our community.']);
    } else {
        throw new Exception("The insert operation failed.");
    }

} catch (PDOException | Exception $e) {
    // --- 7. Handle Errors Professionally ---
    http_response_code(500); // Internal Server Error
    error_log("Newsletter Subscription Error: " . $e->getMessage());
    echo json_encode([
        'status'  => 'error',
        'message' => 'A server error occurred. We could not process your subscription at this time.'
    ]);
    exit;
}