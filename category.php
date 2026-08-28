<?php
// ======================================================== //
//      FINAL, SEO OPTIMIZED category.php
// ======================================================== //
require 'include/db_connect.php';

// --- Get and Validate Category ID ---
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($category_id <= 0) {
    http_response_code(400);
    die("Error: Invalid category ID provided.");
}

// --- Fetch Category Details for SEO & Display ---
try {
    // Check if categories table exists
    $has_categories = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1")->fetchColumn();
    
    if ($has_categories) {
        $stmt = $pdo->prepare("SELECT category_name, category_description, category_tagline FROM categories WHERE category_id = :id");
        $stmt->execute(['id' => $category_id]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        // Fallback: treat course as a pseudo-category
        $stmt = $pdo->prepare("SELECT course_name as category_name, course_description as category_description, '' as category_tagline FROM course WHERE course_id = :id");
        $stmt->execute(['id' => $category_id]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    http_response_code(500);
    error_log("DB Error fetching category details: " . $e->getMessage());
    die("Error: Could not retrieve category information.");
}

if (!$category) {
    http_response_code(404);
    die("Error: The requested category could not be found.");
}

// --- Dynamic SEO Metadata ---
$page_title = htmlspecialchars($category['category_name']) . " Courses | Adept Training Center";
$page_meta_description = "Browse our courses in " . htmlspecialchars($category['category_name']) . ". " . htmlspecialchars($category['category_tagline'] ?? '');
$canonical_url = "https://www.adepteliteconsulting.com/category.php?id=" . $category_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-35WTVBEQG2"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-35WTVBEQG2');
    </script>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- 1. CORE SEO & BRANDING -->
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= $page_meta_description ?>" />
    <link rel="canonical" href="<?= $canonical_url ?>" />
    <meta name="theme-color" content="#0056b3">

    <!-- 2. SOCIAL MEDIA SHARING -->
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_meta_description) ?>">
    <meta property="og:image" content="https://www.adepteliteconsulting.com/images/social/adept-programs-share.jpg">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url); ?>">
    <meta name="twitter:card" content="summary_large_image">

    <!-- 3. FAVICONS & ICONS -->
    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
    <link rel="manifest" href="/images/favicons/site.webmanifest">

    <!-- 4. STYLESHEETS & SCRIPTS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/catalog-page.css">
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>
    <style>
        .professional-search-bar{position:relative;max-width:500px;margin:0 auto}.professional-search-bar .search-icon{position:absolute;top:50%;left:20px;transform:translateY(-50%);color:#adb5bd;pointer-events:none;font-size:1rem}.professional-search-bar .form-control{padding-left:50px;border-radius:50px;border:1px solid #dee2e6;box-shadow:0 4px 12px rgba(0,0,0,.06);transition:border-color .2s,box-shadow .2s;height:50px;font-size:1rem}.professional-search-bar .form-control:focus{border-color:#0056b3;box-shadow:0 0 0 4px rgba(0,86,179,.15);outline:0}.visually-hidden{position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0,0,0,0);border:0}
    </style>
</head>
<body>

    <?php require "include/header1.php"; ?>

    <main class="category-page">
        <header class="catalog-header">
            <div class="page-container catalog-header-content">
                <div class="catalog-header-text">
                    <h1 id="catalog-title"><?= htmlspecialchars($category['category_name']) ?></h1>
                    <?php if (!empty($category['category_tagline'])): ?>
                        <p class="page-hero__subtitle"><?= htmlspecialchars($category['category_tagline']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <div class="page-container" style="padding-top: 2rem; padding-bottom: 2rem;">
             <div class="filter-bar">
                <form role="search" class="professional-search-bar" onsubmit="event.preventDefault(); return false;">
                    <label for="courseFilterInput" class="visually-hidden">Search courses in <?= htmlspecialchars($category['category_name']) ?></label>
                    <i class="fas fa-search search-icon" aria-hidden="true"></i>
                    <input type="search" id="courseFilterInput" class="form-control" placeholder="Search courses in this category...">
                </form>
            </div>

            <!-- This is the container where JavaScript will inject the courses -->
            <div id="courseGrid" class="course-grid">
                <!-- A placeholder shown while the initial data is loading -->
                <div class="course-grid__loading-placeholder" style="grid-column: 1 / -1; text-align: center; padding: 4rem 1rem;">
                    <p>Loading Courses...</p>
                </div>
            </div>

            <nav class="course-pagination" aria-label="Course pages">
                <ul id="paginationControls" class="pagination justify-content-center"></ul>
            </nav>
        </div>
    </main>

    <?php require "include/footer.php"; ?>
    <?php require "include/registration_modal.php"; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="/javascript/header.js" defer></script>
    <script src="/javascript/script.js" defer></script>

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "<?= htmlspecialchars($category['category_name']) ?> Courses",
      "description": "<?= $page_meta_description ?>",
      "url": "<?= $canonical_url ?>"
    }
    </script>
</body>
</html>
