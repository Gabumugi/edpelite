<?php
declare(strict_types=1);
require_once __DIR__ . '/include/db_connect.php';

function handle_error(string $message, ?Throwable $exception = null): void
{
    if ($exception) {
        error_log("Blog Page Error: " . $exception->getMessage());
    }
    http_response_code(500);
    die("We're sorry, but there was an error loading the page. Please try again later.");
}

function getArticleImagePath(?string $category_image, int $article_id): string
{
    if (!empty($category_image) && file_exists($_SERVER['DOCUMENT_ROOT'] . $category_image)) {
        return $category_image;
    }
    $fallback_images = [
        '/images/blog/fallbacks/fallback-1.jpg',
        '/images/blog/fallbacks/fallback-2.jpg',
        '/images/blog/fallbacks/fallback-3.jpg',
        '/images/blog/fallbacks/fallback-4.jpg',
    ];
    if (empty($fallback_images)) return '/images/blog/default.jpg';
    return $fallback_images[$article_id % count($fallback_images)];
}

$featured_article = null;
$featured_article_id = 0;

try {
    $count_result = $pdo->query("SELECT COUNT(course_id) FROM course")->fetchColumn();
    
    if ($count_result > 0) {
        $random_offset = rand(0, (int)$count_result - 1);
        
        // Check if categories table exists
        $has_categories = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1")->fetchColumn();
        
        if ($has_categories) {
            $sql = "SELECT c.course_id, c.course_name as title, c.course_description as excerpt, cat.category_name, cat.category_image FROM course c LEFT JOIN categories cat ON c.category_id = cat.category_id LIMIT 1 OFFSET :offset";
        } else {
            $sql = "SELECT c.course_id, c.course_name as title, c.course_description as excerpt, NULL as category_name, NULL as category_image FROM course c LIMIT 1 OFFSET :offset";
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':offset', $random_offset, PDO::PARAM_INT);
        $stmt->execute();
        $featured_article = $stmt->fetch(PDO::FETCH_ASSOC);
        $featured_article_id = $featured_article ? (int)$featured_article['course_id'] : 0;
    }
} catch (PDOException $e) {
    handle_error("Could not retrieve the featured article.", $e);
}

$articles = [];
$total_pages = 0;
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$articles_per_page = 12;

try {
    $offset = ($current_page - 1) * $articles_per_page;
    
    $has_categories = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1")->fetchColumn();
    
    $count_stmt = $pdo->prepare("SELECT COUNT(course_id) FROM course WHERE course_id != :featured_id");
    $count_stmt->execute([':featured_id' => $featured_article_id]);
    $total_articles = (int)$count_stmt->fetchColumn();
    $total_pages = (int)ceil($total_articles / $articles_per_page);
    
    if ($has_categories) {
        $sql = "SELECT c.course_id, c.course_name as title, c.course_description as excerpt, cat.category_name, cat.category_image FROM course c LEFT JOIN categories cat ON c.category_id = cat.category_id WHERE c.course_id != :featured_id ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset";
    } else {
        $sql = "SELECT c.course_id, c.course_name as title, c.course_description as excerpt, NULL as category_name, NULL as category_image FROM course c WHERE c.course_id != :featured_id ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':featured_id', $featured_article_id, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $articles_per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    handle_error("Could not retrieve articles.", $e);
}

$page_title = "Adept Insights Blog";
$page_meta_description = "Stay informed with Adept Insights Blog. Explore expert articles and insights on professional development, training, and industry trends.";
$canonical_url = "https://www.adepteliteconsulting.com/adept_blog.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= $page_meta_description ?>">
    <link rel="canonical" href="<?= $canonical_url ?>">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    <style>
        body { font-family: Poppins, sans-serif; line-height: 1.6; }
        .blog-container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        .blog-header { text-align: center; margin-bottom: 50px; }
        .blog-header h1 { font-size: 2.5rem; margin-bottom: 15px; color: #222; }
        .blog-header p { font-size: 1.1rem; color: #666; }
        .featured-article { background: #f5f5f5; padding: 40px; border-radius: 10px; margin-bottom: 50px; }
        .featured-article h2 { font-size: 2rem; margin-bottom: 20px; }
        .article-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; margin-bottom: 40px; }
        .article-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .article-card:hover { transform: translateY(-5px); }
        .article-card-image { height: 200px; background: #ddd; }
        .article-card-content { padding: 20px; }
        .article-card-title { font-size: 1.3rem; margin-bottom: 10px; }
        .article-card-excerpt { color: #666; font-size: 0.95rem; }
        .pagination { text-align: center; margin-top: 40px; }
        .pagination a, .pagination span { margin: 0 5px; padding: 10px 15px; background: #f0f0f0; border-radius: 5px; text-decoration: none; }
        .pagination a:hover { background: #0056b3; color: white; }
        .pagination .active { background: #0056b3; color: white; }
    </style>
</head>
<body>
    <?php require "include/header1.php"; ?>
    <main>
        <div class="blog-container">
            <div class="blog-header">
                <h1><?= $page_title ?></h1>
                <p><?= $page_meta_description ?></p>
            </div>

            <?php if ($featured_article): ?>
            <section class="featured-article">
                <h2><?= htmlspecialchars($featured_article['title']) ?></h2>
                <p><?= htmlspecialchars(substr(strip_tags($featured_article['excerpt']), 0, 300)) ?>...</p>
                <a href="/adept_article.php?id=<?= (int)$featured_article['course_id'] ?>" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #0056b3; color: white; text-decoration: none; border-radius: 5px;">Read Full Article</a>
            </section>
            <?php endif; ?>

            <div class="article-grid">
                <?php foreach ($articles as $article): ?>
                <div class="article-card">
                    <div class="article-card-image"></div>
                    <div class="article-card-content">
                        <h3 class="article-card-title"><?= htmlspecialchars($article['title']) ?></h3>
                        <p class="article-card-excerpt"><?= htmlspecialchars(substr(strip_tags($article['excerpt']), 0, 150)) ?>...</p>
                        <a href="/adept_article.php?id=<?= (int)$article['course_id'] ?>" style="display: inline-block; margin-top: 15px; color: #0056b3; text-decoration: none; font-weight: 600;">Read More →</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $current_page): ?>
                    <span class="active"><?= $i ?></span>
                    <?php else: ?>
                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>
    <?php require "include/footer.php"; ?>
</body>
</html>
