<?php
// ======================================================== //
//      DYNAMIC & PROFESSIONAL resources.php (Final Optimized Version)
// ======================================================== //

declare(strict_types=1);
require 'include/db_connect.php';

// --- SEO Metadata ---
$page_title = "Free Professional Resources & Tools | Adept Training Center";
$page_meta_description = "Download free templates, checklists, and tools from Adept Training Center. Enhance your skills with our resources for project management, data analysis, and more.";
$canonical_url = "https://www.adepteliteconsulting.com/resources.php";

try {
    $stmt = $pdo->query("SELECT resource_id, title, description, category, file_path, icon_class, preview_image_url FROM resources ORDER BY title ASC");
    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $resources = []; 
    error_log("Resource page error: " . $e->getMessage());
}

function getDownloadPath(string $file_path): string {
    $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    if ($extension === 'html') {
        return substr($file_path, 0, -4) . 'pdf';
    }
    return $file_path;
}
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- 1. CORE SEO & BRANDING -->
    <!-- SEO FIX: Corrected variable names and canonical URL -->
    <title><?= htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url); ?>">
    <meta name="theme-color" content="#0056b3">

    <!-- 2. SOCIAL MEDIA SHARING (Open Graph & Twitter) -->
    <meta property="og:title" content="<?= htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <meta property="og:image" content="https://www.adepteliteconsulting.com/images/social/adept-social-share.jpg">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Adept Training Center">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <meta name="twitter:image" content="https://www.adepteliteconsulting.com/images/social/adept-social-share.jpg">
    
     <!-- 3. FAVICONS & ICONS -->
    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
    <link rel="manifest" href="/images/favicons/site.webmanifest">
    <link rel="icon" href="/images/favicons/favicon.svg" type="image/svg+xml">
    <link rel="shortcut icon" href="/favicon.ico">

    <!-- 4. STYLESHEETS & SCRIPTS -->
    <link rel="preconnect" href="https://stackpath.bootstrapcdn.com" crossorigin>
    <link rel="preconnect" href="https://ajax.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://kit.fontawesome.com" crossorigin>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/resource-page.css"> 
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>
</head>
<body>
    <?php require "include/header1.php"; ?>
    
    <main class="resources-page">
        <section class="page-hero">
            <div class="page-container">
                <br><br>
                <h1 class="page-hero__title">Free Tools & Resources</h1>
                <p class="page-hero__subtitle">Empower your work with our collection of professionally designed templates, checklists, and guides—free to download.</p>
            </div>
        </section>

        <section class="page-content-area">
            <div class="page-container">
                <div class="resource-filters" role="toolbar" aria-label="Filter resources by category">
                    <button class="filter-btn active" data-filter="all" aria-pressed="true">All Tools</button>
                    <button class="filter-btn" data-filter="online" aria-pressed="false">Online Tools</button>
                    <button class="filter-btn" data-filter="optimization" aria-pressed="false">Optimization</button>
                    <button class="filter-btn" data-filter="tracking" aria-pressed="false">Tracking</button>
                    <button class="filter-btn" data-filter="document" aria-pressed="false">Documents</button>
                </div>

                <div class="resources-grid">
                    <?php if (empty($resources)): ?>
                        <p class="no-results" style="grid-column: 1 / -1; text-align: center;">No resources are available at this time. Please check back soon.</p>
                    <?php else: ?>
                        <?php foreach ($resources as $resource): ?>
                            <?php
                                $file_ext = strtolower(pathinfo($resource['file_path'], PATHINFO_EXTENSION));
                                $is_html_template = ($file_ext === 'html');
                            ?>
                            <div class="resource-card" data-category="<?= htmlspecialchars($resource['category']); ?>">
                                <div class="resource-card__preview-wrapper">
                                    <div class="template-preview">
                                        <?php if ($is_html_template): ?>
                                            <iframe src="<?= htmlspecialchars($resource['file_path']); ?>" scrolling="no" tabindex="-1" title="Resource Preview: <?= htmlspecialchars($resource['title']); ?>"></iframe>
                                        <?php elseif (!empty($resource['preview_image_url'])): ?>
                                            <img src="<?= htmlspecialchars($resource['preview_image_url']); ?>" alt="Preview image for <?= htmlspecialchars($resource['title']); ?>" class="template-preview-image" loading="lazy">
                                        <?php else: ?>
                                            <div class="template-preview-placeholder">
                                                <i class="<?= htmlspecialchars($resource['icon_class']); ?>" aria-hidden="true"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                        
                                <div class="resource-card__content-wrapper">
                                    <div class="resource-card__icon-wrapper">
                                        <i class="<?= htmlspecialchars($resource['icon_class']); ?>" aria-hidden="true"></i>
                                    </div>
                                    <div class="resource-card__content">
                                        <h2 class="resource-card__title"><?= htmlspecialchars($resource['title']); ?></h2>
                                        <p class="resource-card__description"><?= htmlspecialchars($resource['description']); ?></p>
                                    </div>
                                    <div class="resource-card__footer">
                                        <a href="<?= htmlspecialchars($resource['file_path']); ?>" class="resource-card__cta preview" target="_blank" rel="noopener noreferrer">
                                            Preview <i class="fas fa-eye" aria-hidden="true"></i>
                                        </a>
                                        <a href="<?= htmlspecialchars(getDownloadPath($resource['file_path'])); ?>" class="resource-card__cta download" download>
                                            Download <i class="fas fa-download" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <section class="cta-section" style="--bg-image: url('/images/about/cta-background.jpg');">
             <div class="cta-container">
                <h2>Ready to Advance Your Career?</h2>
                <p>Our expert-led courses give you the competitive edge. Find the right program to achieve your professional goals today.</p>
                <a href="/adept_programs.php" class="cta-button">
                    Explore All Programs <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>

    <?php require "include/footer.php"; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5/1/jquery.min.js"></script>
    <!-- PERFORMANCE FIX: Use 'defer' to prevent render-blocking -->
    <script src="/javascript/header.js" defer></script>
    <script src="/javascript/resources-page.js" defer></script>

    <!-- SEO FIX: UPGRADED JSON-LD TO INCLUDE ITEMLIST & BREADCRUMBS -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "Free Professional Resources & Tools",
      "description": "<?= htmlspecialchars($page_meta_description); ?>",
      "url": "<?= htmlspecialchars($canonical_url); ?>",
      "publisher": {
        "@type": "Organization",
        "name": "Adept Training Center"
      },
      "mainEntity": {
        "@type": "ItemList",
        "name": "Free Resources",
        "itemListElement": [
          <?php foreach ($resources as $index => $resource): ?>
          {
            "@type": "ListItem",
            "position": <?= $index + 1; ?>,
            "item": {
              "@type": "DigitalDocument",
              "name": "<?= htmlspecialchars($resource['title']); ?>",
              "description": "<?= htmlspecialchars($resource['description']); ?>",
              "url": "https://www.adepteliteconsulting.com<?= htmlspecialchars(getDownloadPath($resource['file_path'])); ?>"
            }
          }<?= ($index < count($resources) - 1) ? ',' : '' ?>
          <?php endforeach; ?>
        ]
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://www.adepteliteconsulting.com/index.php"
      },{
        "@type": "ListItem",
        "position": 2,
        "name": "Free Resources"
      }]
    }
    </script>
</body>
</html>