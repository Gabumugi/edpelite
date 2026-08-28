<?php
declare(strict_types=1);
require_once __DIR__ . '/include/db_connect.php';

function handle_error(string $message, ?Throwable $exception = null): void
{
    if ($exception) {
        error_log("Adept Insights Error: " . $message . " | Exception: " . $exception->getMessage());
    } else {
        error_log("Adept Insights Error: " . $message);
    }
}

try {
    // Check if articles table exists
    $has_articles = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'articles' LIMIT 1")->fetchColumn();
    
    // Check if categories table exists
    $has_categories = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1")->fetchColumn();
    
    if ($has_articles) {
        // If articles table exists, use it
        if ($has_categories) {
            $stmt = $pdo->query("
                SELECT 
                    a.article_id as id, a.title, a.slug, a.excerpt, a.feature_image, a.published_at,
                    c.category_name
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.status = 'published'
                ORDER BY a.published_at DESC
            ");
        } else {
            $stmt = $pdo->query("
                SELECT 
                    a.article_id as id, a.title, a.slug, a.excerpt, a.feature_image, a.published_at,
                    NULL as category_name
                FROM articles a
                WHERE a.status = 'published'
                ORDER BY a.published_at DESC
            ");
        }
    } else {
        // Fallback to course table
        if ($has_categories) {
            $stmt = $pdo->query("
                SELECT 
                    c.course_id as id, c.course_name as title, 
                    CONCAT('course-', c.course_id) as slug,
                    SUBSTRING(c.course_description, 1, 200) as excerpt, 
                    NULL as feature_image, NULL as published_at,
                    cat.category_name
                FROM course c
                LEFT JOIN categories cat ON c.category_id = cat.category_id
                ORDER BY c.course_id DESC
                LIMIT 20
            ");
        } else {
            $stmt = $pdo->query("
                SELECT 
                    c.course_id as id, c.course_name as title, 
                    CONCAT('course-', c.course_id) as slug,
                    SUBSTRING(c.course_description, 1, 200) as excerpt, 
                    NULL as feature_image, NULL as published_at,
                    NULL as category_name
                FROM course c
                ORDER BY c.course_id DESC
                LIMIT 20
            ");
        }
    }
    
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // The original logic: take the first article as featured, leaving the rest for the grid.
    $featured_article = !empty($articles) ? array_shift($articles) : null;

} catch (PDOException $e) {
    handle_error("Could not retrieve articles.", $e);
    $articles = [];
    $featured_article = null;
}

// SEO Variables
$page_title = "Adept Insights | Expert Articles & Industry Guides";
$page_meta_description = "Explore expert articles and insights from Adept Training Center on project management, data science, leadership, and more professional fields.";
$canonical_url = "https://www.adepteliteconsulting.com/adept_insights.php";
?><!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?= htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url); ?>">
    
    <link rel="preload" href="/css/insights-page.css" as="style">
    <link href="/css/insights-page.css" rel="stylesheet">
    
    <script src="https://kit.fontawesome.com/27ae433552.js" async crossorigin="anonymous"></script>

</head>
<body>
    <?php require "include/header1.php"; ?>

    <main class="insights-page">
        <div class="page-container">
            <?php if ($featured_article): ?>
                <section class="featured-insight">
                    <div class="featured-insight__content">
                        <h1 class="featured-insight__title">
                            <a href="/adept_article.php?id=<?= htmlspecialchars($featured_article['id']) ?>"
                               title="Read: <?= htmlspecialchars($featured_article['title']) ?>">
                                <?= htmlspecialchars($featured_article['title']) ?>
                            </a>
                        </h1>
                        <p class="featured-insight__excerpt"><?= htmlspecialchars($featured_article['excerpt']) ?></p>
                        <a href="/adept_article.php?id=<?= htmlspecialchars($featured_article['id']) ?>"
                           class="btn-primary">
                           Read Article <i class="fa-arrow-right fas"></i>
                        </a>
                    </div>
                    <div class="featured-insight__image-wrapper">
                        <a href="/adept_article.php?id=<?= htmlspecialchars($featured_article['id']) ?>"
                           title="View article: <?= htmlspecialchars($featured_article['title']) ?>">
                            <img alt="<?= htmlspecialchars($featured_article['title']) ?>"
                                 src="<?= htmlspecialchars($featured_article['feature_image'] ?: '/assets/img/default-course-image.jpg') ?>"
                                 loading="lazy"
                                 width="700" height="400"> 
                        </a>
                    </div>
                </section>
            <?php else: ?>
                <div class="py-5 text-center">
                    <h1>Adept Insights</h1>
                    <p class="lead text-muted">Our insights are coming soon. Please check back later.</p>
                </div>
            <?php endif; ?>

            <?php if (!empty($articles)): ?>
                <section class="insights-grid">
                    <?php foreach ($articles as $article): ?>
                        <div class="insight-card">
                            <a href="/adept_article.php?id=<?= htmlspecialchars($article['id']) ?>"
                               class="insight-card__image-link"
                               title="View article: <?= htmlspecialchars($article['title']) ?>">
                                <img alt="<?= htmlspecialchars($article['title']) ?>"
                                     src="<?= htmlspecialchars($article['feature_image'] ?: '/assets/img/default-course-image.jpg') ?>"
                                     loading="lazy"
                                     width="400" height="250">
                            </a>
                            <div class="insight-card__content">
                                <div class="insight-card__meta">
                                    <span class="insight-card__category"><?= htmlspecialchars($article['category_name'] ?? 'General') ?></span>
                                </div>
                                <h2 class="insight-card__title">
                                    <a href="/adept_article.php?id=<?= htmlspecialchars($article['id']) ?>"
                                       title="Read: <?= htmlspecialchars($article['title']) ?>">
                                        <?= htmlspecialchars($article['title']) ?>
                                    </a>
                                </h2>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>
    </main>

    <?php require "include/footer.php"; ?>
    
    <script src="/javascript/header.js" defer></script> 

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "<?= htmlspecialchars($page_title); ?>",
      "description": "<?= htmlspecialchars($page_meta_description); ?>",
      "url": "<?= htmlspecialchars($canonical_url); ?>"
    }
    </script>
</body>
</html>
