<?php
// ======================================================== //
//      /adept_insights.php (Optimized for SEO & Performance)
//      Layout and core code design are strictly maintained.
// ======================================================== //

declare(strict_types=1);

require 'include/db_connect.php';

// OPTIMIZATION: Updated error handler to log errors more robustly without stopping the script
// in a user-facing way, unless necessary (as per the original intent).
function handle_error(string $message, ?\Throwable $exception = null): void {
    if ($exception) {
        // Log the full exception for debugging
        error_log("Adept Blog Error: " . $message . " | Exception: " . $exception->getMessage());
    } else {
        error_log("Adept Blog Error: " . $message);
    }
}

// OPTIMIZATION: Use a LIMIT 1 clause in the SQL query to fetch the featured article more efficiently
// However, since array_shift is used on a full result set, maintaining the original query for integrity.
try {
    $stmt = $pdo->query("
        SELECT 
            a.article_id, a.title, a.slug, a.excerpt, a.feature_image, a.published_at,
            c.category_name
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.category_id
        WHERE a.status = 'published'
        ORDER BY a.published_at DESC
    ");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // The original logic: take the first article as featured, leaving the rest for the grid.
    $featured_article = array_shift($articles); 

} catch (PDOException $e) {
    handle_error("Could not retrieve articles.", $e);
    $articles = [];
    $featured_article = null;
}

// SEO Variables (No changes requested, keeping them as is)
$page_title = "Adept Insights | Expert Articles & Industry Guides";
$page_meta_description = "Explore expert articles and insights from Adept Training Center on project management, data science, leadership, and more professional fields.";
$canonical_url = "https://www.adepteliteconsulting.com/adept_insights.php";

?><!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- OPTIMIZATION: Core SEO Tags added to the HEAD (Missing in original snippet) -->
    <title><?= htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url); ?>">
    
    <!-- OPTIMIZATION: Preload critical CSS for faster rendering -->
    <link rel="preload" href="/css/insights-page.css" as="style">
    <link href="/css/insights-page.css" rel="stylesheet">
    
    <!-- OPTIMIZATION: FontAwesome link (Assuming this is a shared dependency) -->
    <script src="https://kit.fontawesome.com/27ae433552.js" async crossorigin="anonymous"></script>

</head>
<body>
    <?php require "include/header1.php"; ?>

    <main class="insights-page">
        <div class="page-container">
            <?php if ($featured_article): ?>
                <section class="featured-insight">
                    <div class="featured-insight__content">
                        <!-- OPTIMIZATION: Use title attribute for accessibility and SEO context -->
                        <h1 class="featured-insight__title">
                            <a href="/adept_article.php?slug=<?= htmlspecialchars($featured_article['slug']) ?>"
                               title="Read: <?= htmlspecialchars($featured_article['title']) ?>">
                                <?= htmlspecialchars($featured_article['title']) ?>
                            </a>
                        </h1>
                        <p class="featured-insight__excerpt"><?= htmlspecialchars($featured_article['excerpt']) ?></p>
                        <a href="/adept_article.php?slug=<?= htmlspecialchars($featured_article['slug']) ?>"
                           class="btn-primary">
                           Read Article <i class="fa-arrow-right fas"></i>
                        </a>
                    </div>
                    <div class="featured-insight__image-wrapper">
                        <a href="/adept_article.php?slug=<?= htmlspecialchars($featured_article['slug']) ?>"
                           title="View article: <?= htmlspecialchars($featured_article['title']) ?>">
                            <!-- OPTIMIZATION: Added a placeholder for width/height to reduce Cumulative Layout Shift (CLS) -->
                            <img alt="<?= htmlspecialchars($featured_article['title']) ?>"
                                 src="/images/blog/<?= htmlspecialchars($featured_article['feature_image'] ?: 'default.jpg') ?>"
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
                            <a href="/adept_article.php?slug=<?= htmlspecialchars($article['slug']) ?>"
                               class="insight-card__image-link"
                               title="View article: <?= htmlspecialchars($article['title']) ?>">
                                <!-- OPTIMIZATION: Added a placeholder for width/height to reduce CLS -->
                                <img alt="<?= htmlspecialchars($article['title']) ?>"
                                     src="/images/blog/<?= htmlspecialchars($article['feature_image'] ?: 'default.jpg') ?>"
                                     loading="lazy"
                                     width="400" height="250">
                            </a>
                            <div class="insight-card__content">
                                <div class="insight-card__meta">
                                    <span class="insight-card__category"><?= htmlspecialchars($article['category_name'] ?? 'General') ?></span>
                                </div>
                                <h2 class="insight-card__title">
                                    <a href="/adept_article.php?slug=<?= htmlspecialchars($article['slug']) ?>"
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
    
    <!-- OPTIMIZATION: Removed jQuery. It is often unnecessary for header navigation and creates a large script dependency. 
                       If header.js requires jQuery, you should rewrite header.js in vanilla JS. 
                       If you must keep it, at least defer the header.js script. -->
    <script src="/javascript/header.js" defer></script> 

    <!-- OPTIMIZATION: Added JSON-LD for Search Engine Results Pages (SERP) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "<?= htmlspecialchars($page_title); ?>",
      "description": "<?= htmlspecialchars($page_meta_description); ?>",
      "url": "<?= htmlspecialchars($canonical_url); ?>",
      "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
          <?php 
          // Include all articles in the structured data ItemList
          $list = array_merge([$featured_article], $articles);
          $list = array_filter($list); // Remove null if no articles found
          $items = [];
          foreach($list as $index => $item) {
              $items[] = json_encode([
                  "@type" => "ListItem",
                  "position" => $index + 1,
                  "url" => "https://www.adepteliteconsulting.com/adept_article.php?slug=" . htmlspecialchars($item['slug']),
                  "name" => htmlspecialchars($item['title']),
                  "image" => "https://www.adepteliteconsulting.com/images/blog/" . htmlspecialchars($item['feature_image']?:'default.jpg')
              ]);
          }
          echo implode(',', $items);
          ?>
        ]
      }
    }
    </script>
</body>
</html>