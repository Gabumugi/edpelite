<?php
declare(strict_types=1);
require_once __DIR__ . '/include/db_connect.php';

function create_meta_description(string $text, int $maxLength = 155): string
{
    $cleanText = trim($text);
    if (strlen($cleanText) <= $maxLength) {
        return $cleanText;
    }
    $trimmedText = substr($cleanText, 0, $maxLength);
    $lastSpace = strrpos($trimmedText, ' ');
    if ($lastSpace !== false) {
        $trimmedText = substr($trimmedText, 0, $lastSpace);
    }
    return $trimmedText . '...';
}

function handle_error(string $message, ?Throwable $exception = null): void
{
    if ($exception && defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        error_log($message . " | Exception: " . $exception->getMessage());
        die("Error: " . $message . "<br>" . $exception->getMessage());
    } else {
        if ($exception) {
            error_log($message . " | Exception: " . $exception->getMessage());
        }
        header("HTTP/1.0 404 Not Found");
        die("Sorry, the page you are looking for could not be found.");
    }
}

// Validate article ID
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) || $_GET['id'] <= 0) {
    handle_error("Invalid or missing article ID.");
}

$article_id = (int)$_GET['id'];

try {
    // Check if categories table exists
    $has_categories = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1")->fetchColumn();
    
    if ($has_categories) {
        $sql = "
            SELECT 
                c.course_name as title, 
                c.course_description as content, 
                NULL as author,
                NULL as published_date, 
                NULL as updated_at,
                NULL as video_url, 
                NULL as references_text,
                cat.category_name, 
                cat.category_image
            FROM course c
            LEFT JOIN categories cat ON c.category_id = cat.category_id
            WHERE c.course_id = :id
        ";
    } else {
        $sql = "
            SELECT 
                c.course_name as title, 
                c.course_description as content, 
                NULL as author,
                NULL as published_date, 
                NULL as updated_at,
                NULL as video_url, 
                NULL as references_text,
                NULL as category_name, 
                NULL as category_image
            FROM course c
            WHERE c.course_id = :id
        ";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        handle_error("Article with ID {$article_id} not found in the database.");
    }
} catch (PDOException $e) {
    handle_error("A database error occurred while fetching the article.", $e);
}

$page_title = htmlspecialchars($article['title']) . " | Adept Training Center";
$page_meta_description = create_meta_description(strip_tags($article['content']));
$canonical_url = "https://www.adepteliteconsulting.com/adept_article.php?id=" . $article_id;
$main_image_url = !empty($article['category_image']) ? 'https://www.adepteliteconsulting.com' . htmlspecialchars($article['category_image']) : 'https://www.adepteliteconsulting.com/images/social/adept-course-share.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_meta_description) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_meta_description) ?>">
    <meta property="og:image" content="<?= $main_image_url ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_meta_description) ?>">
    <meta name="twitter:image" content="<?= $main_image_url ?>">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    <style>
        body { font-family: Poppins, sans-serif; line-height: 1.8; color: #333; }
        .article-container { max-width: 900px; margin: 0 auto; padding: 40px 20px; }
        .article-header { margin-bottom: 40px; }
        .article-header h1 { font-size: 2.5rem; margin-bottom: 20px; }
        .article-meta { display: flex; gap: 20px; color: #666; font-size: 0.95rem; margin-bottom: 30px; }
        .article-content { font-size: 1.1rem; line-height: 1.8; }
        .article-content h2 { font-size: 1.8rem; margin-top: 40px; margin-bottom: 20px; }
        .article-content h3 { font-size: 1.4rem; margin-top: 30px; margin-bottom: 15px; }
        .article-content p { margin-bottom: 20px; }
        .article-content ul, .article-content ol { margin-left: 30px; margin-bottom: 20px; }
        .article-content li { margin-bottom: 10px; }
        .back-link { display: inline-block; margin-bottom: 30px; color: #0056b3; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <?php require "include/header1.php"; ?>
    <main>
        <div class="article-container">
            <a href="/adept_blog.php" class="back-link">← Back to Blog</a>
            
            <article class="article-header">
                <h1><?= htmlspecialchars($article['title']) ?></h1>
                <div class="article-meta">
                    <?php if (!empty($article['author'])): ?>
                    <span>By <?= htmlspecialchars($article['author']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($article['published_date'])): ?>
                    <span><?= date('F j, Y', strtotime($article['published_date'])) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($article['category_name'])): ?>
                    <span>Category: <?= htmlspecialchars($article['category_name']) ?></span>
                    <?php endif; ?>
                </div>
            </article>

            <div class="article-content">
                <?= nl2br(htmlspecialchars($article['content'])) ?>
            </div>
        </div>
    </main>
    <?php require "include/footer.php"; ?>
</body>
</html>
