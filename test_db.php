<?php
// --- CORRECTED DATABASE CONNECTION TEST SCRIPT ---

// Force PHP to display any and all errors for clear debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Database Connection Test</h1>";
echo "<p>Attempting to connect to the database...</p><hr>";

// ===================================================================
//  ACTION REQUIRED: UPDATE THESE FOUR VARIABLES
// ===================================================================
// These credentials are found in your hosting control panel (cPanel, etc.)
// in a section usually called "MySQL Databases".

$db_host = 'localhost'; // This is the correct value for most web hosts.
$db_name = 'akivjigq_adept'; // cPanel often prefixes the DB name with your username
$db_user   = 'akivjigq_adept_user';  // **UPDATE:** Your database username (it is NOT 'root').
$db_pass   = 'VmXn&wdu9UpKOts.';// **UPDATE:** The password you set for that database user.

// ===================================================================

echo "<p><strong>Using Host:</strong> " . htmlspecialchars($db_host) . "</p>";
echo "<p><strong>Using Database:</strong> " . htmlspecialchars($db_name) . "</p>";
echo "<p><strong>Using User:</strong> " . htmlspecialchars($db_user) . "</p>";

// --- ATTEMPT CONNECTION ---
try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    ];

    $pdo = new PDO($dsn, $user, $pass, $options);

    // If we get here, it worked!
    echo "<h2 style='color: green;'>SUCCESS!</h2>";
    echo "<p>The database connection was successful.</p>";
    echo "<p>Now, copy these exact credentials into your <strong>/include/db_connect.php</strong> file.</p>";

} catch (PDOException $e) {
    // If it fails, print the exact error message.
    echo "<h2 style='color: red;'>CONNECTION FAILED!</h2>";
    echo "<p>The server returned the following error:</p>";
    echo "<pre style='background-color:#ffebe_b;border:1px solid #ffb3b3;padding:15px;border-radius:5px;'>";
    echo "<strong>Error Details:</strong> " . $e->getMessage();
    echo "</pre>";
}
?>