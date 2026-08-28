<?php
// ======================================================== //
//      SIMPLE & EFFICIENT VISITOR COUNTER SCRIPT
// ======================================================== //

// This script should be included on any page you want to track.
// For example, at the top of your header.php or footer.php file.

// Make the PDO object available within this script's scope.
// This assumes your db_connect.php creates a variable named $pdo.
global $pdo; 

// --- 1. Get the visitor's IP address ---
// A reliable way to get the real IP, even behind proxies.
$visitor_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];

// --- 2. Get today's date ---
$today = date("Y-m-d");

// --- 3. Check if this IP has already visited today ---
try {
    // We use INSERT IGNORE, which is a very efficient and safe way to handle this.
    // If the IP+Date combination is a duplicate (due to our UNIQUE KEY),
    // the query will be silently ignored instead of throwing an error.
    $sql = "INSERT IGNORE INTO visitors (ip_address, visit_date) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$visitor_ip, $today]);
} catch (PDOException $e) {
    // Log the error for the admin, but don't stop the page from loading for the user.
    error_log("Visitor counter error: " . $e->getMessage());
}

// --- 4. Get the total number of unique visits ---
try {
    // This simply counts the total number of rows in the table.
    $stmt = $pdo->query("SELECT COUNT(id) FROM visitors");
    $total_visitors = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    // If there's an error, just set a default value.
    $total_visitors = 1000; // Or a starting number like 1000 if you prefer
    error_log("Visitor count fetch error: " . $e->getMessage());
}

// The $total_visitors variable is now available to be displayed.
?>