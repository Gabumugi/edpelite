<?php
// db_test.php - A simple, isolated script to verify your database connection.

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Database Connection Test</h1>";
echo "<p>This script will attempt to connect to the database using the credentials in <strong>/include/db_connect.php</strong>.</p>";
echo "<hr>";

try {
    // Attempt to include your connection file.
    // Make sure this path is correct.
    require 'include/db_connect.php'; 

    if (isset($pdo) && $pdo instanceof PDO) {
        echo "<h2 style='color: green;'>✅ SUCCESS!</h2>";
        echo "<p>The file was included and the <strong>\$pdo</strong> connection object was created successfully.</p>";
        echo "<p>Your database credentials appear to be correct. If you are still seeing 'Error loading items', the issue might be a typo in a table or column name inside your `fetch_*.php` scripts.</p>";
    } else {
        echo "<h2 style='color: red;'>❌ FAILURE!</h2>";
        echo "<p>The file `include/db_connect.php` was loaded, but it did not create a valid \$pdo connection object. This almost always means there is a problem inside that file.</p>";
    }

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ CRITICAL FAILURE!</h2>";
    echo "<p>The connection attempt failed and threw a PDOException. This confirms the credentials in <strong>`include/db_connect.php`</strong> are incorrect.</p>";
    echo "<h3>Error Details:</h3>";
    echo "<pre style='background:#f9f9f9; border:1px solid #ccc; padding:10px; border-radius:4px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<p><strong>ACTION:</strong> You must correct the database host, name, username, or password in your `include/db_connect.php` file.</p>";

} catch (Error $e) {
    echo "<h2 style='color: red;'>❌ CRITICAL FAILURE!</h2>";
    echo "<p>A fatal PHP error occurred when trying to load `include/db_connect.php`. This could be a syntax error in the file.</p>";
    echo "<h3>Error Details:</h3>";
    echo "<pre style='background:#f9f9f9; border:1px solid #ccc; padding:10px; border-radius:4px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<p><strong>ACTION:</strong> Check the `include/db_connect.php` file for any typos or syntax errors.</p>";
}
?>