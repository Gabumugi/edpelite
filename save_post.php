<?php
// Include the database connection
require 'include/db_connect.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. Handle File Upload (Image) ---
    $featured_image_path = null;
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
        $upload_dir = 'images/blog/'; // Make sure this folder exists and is writable!
        // Create a unique filename to prevent overwriting files
        $file_extension = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        $unique_filename = uniqid('post_', true) . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;

        // Move the uploaded file to your target directory
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_file)) {
            $featured_image_path = $target_file; // Save this path to the database
        } else {
            die("Error: Failed to upload image.");
        }
    }

    // --- 2. Prepare Data for Database Insertion ---
    $title = $_POST['post_title'];
    // Create a URL-friendly "slug" from the title
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $data = [
        'post_title' => $title,
        'post_slug' => $slug,
        'post_excerpt' => $_POST['post_excerpt'],
        'post_content' => $_POST['post_content'],
        'featured_image_url' => $featured_image_path,
        'author_id' => (int)$_POST['author_id'],
        'category_id' => (int)$_POST['category_id'],
        'status' => $_POST['status'],
        'publish_date' => date('Y-m-d H:i:s') // Set current date and time
    ];

    // --- 3. Insert Data into the Database ---
    $sql = "INSERT INTO posts (post_title, post_slug, post_excerpt, post_content, featured_image_url, author_id, category_id, status, publish_date) 
            VALUES (:post_title, :post_slug, :post_excerpt, :post_content, :featured_image_url, :author_id, :category_id, :status, :publish_date)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        // Redirect to the blog page after successful insertion
        header("Location: blog.php?status=success");
        exit();

    } catch (PDOException $e) {
        // In a real app, you would have better error handling
        die("Database error: " . $e->getMessage());
    }
} else {
    // If not a POST request, redirect back to the form
    header("Location: post_editor.php");
    exit();
}
?>