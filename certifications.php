<?php
// ======================================================== //
//      FINAL, SEO OPTIMIZED certifications.php
// ======================================================== //
require 'include/db_connect.php'; 

// --- SEO Metadata ---
$page_title = "Our Certifications | Adept Training Center";
$page_meta_description = "Earn industry-recognized certifications from Adept Training Center. Validate your skills in Project Management, Data Science, IT, and more to advance your career.";
$canonical_url = "https://www.adepteliteconsulting.com/certifications.php";

try {
    // Optimized query to select only necessary columns.
    $stmt = $pdo->query("SELECT name, issuer, description, icon, related_category_id FROM certifications ORDER BY name ASC");
    $certifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $certifications = [];
    error_log("DB Error on certifications.php: " . $e->getMessage());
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
    <title><?= htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url); ?>">
    <meta name="theme-color" content="#0056b3">

    <!-- 2. SOCIAL MEDIA SHARING (Open Graph & Twitter) -->
    <meta property="og:title" content="Our Training Programs | Adept Training Center">
    <meta property="og:description" content="Explore our professional training categories in Project Management, Data Science, HR, Leadership, and more.">
    <meta property="og:image" content="https://www.adepteliteconsulting.com/images/social/adept-programs-share.jpg">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Adept Training Center">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Our Training Programs | Adept Training Center">
    <meta name="twitter:description" content="Explore our professional training categories in Project Management, Data Science, HR, Leadership, and more.">
    <meta name="twitter:image" content="https://www.adepteliteconsulting.com/images/social/adept-programs-share.jpg">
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
    <link rel="stylesheet" href="/css/certifications-page.css"> 
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>

    <style>
        .cert-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #e9ecef; }
        .cert-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0, 49, 82, 0.1); }
        .cert-card__icon-wrapper { background-color: #f1f3f5; border-radius: 50%; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: #0056b3; font-size: 2rem; }
        .cert-card__cta { font-weight: 600; }
        .no-results-callout { grid-column: 1 / -1; text-align: center; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 2rem; margin: 1rem; }
    </style>
</head>
<body>
    <?php require "include/header1.php"; ?>
    
    <main class="certifications-page">
        <section class="page-hero">
            <div class="page-container">
                <h1 class="page-hero__title">Validate Your Expertise</h1>
                <p class="page-hero__subtitle">Earning a certification from Adept Training Center is a testament to your skills and dedication, recognized by employers worldwide.</p>
            </div>
        </section>

        <section class="page-content-area">
            <div class="page-container">
                <div class="certifications-grid">
                    <?php if (empty($certifications)): ?>
                        <div class="no-results-callout">
                            <h3>No Certifications Found</h3>
                            <p class="text-muted">No certifications are listed at this time. Please check back soon or browse our <a href="catalog.php">full course catalog</a>.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($certifications as $cert): ?>
                            <div class="cert-card">
                                <div class="cert-card__icon-wrapper">
                                    <!-- ACCESSIBILITY: Hide decorative icon from screen readers -->
                                    <i class="<?= htmlspecialchars($cert['icon']); ?>" aria-hidden="true"></i>
                                </div>
                                <div class="cert-card__content">
                                    <h2 class="cert-card__title"><?= htmlspecialchars($cert['name']); ?></h2>
                                    <p class="cert-card__issuer">Issued by: <strong><?= htmlspecialchars($cert['issuer']); ?></strong></p>
                                    <p class="cert-card__description"><?= htmlspecialchars($cert['description']); ?></p>
                                </div>
                                <div class="cert-card__footer">
                                    <a href="category.php?id=<?= htmlspecialchars($cert['related_category_id']); ?>" class="cert-card__cta">
                                        View Required Courses <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <?php require "include/footer.php"; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <!-- PERFORMANCE: `defer` prevents script from blocking page rendering -->
    <script src="/javascript/header.js" defer></script>
    
    <!-- ENHANCED JSON-LD STRUCTURED DATA -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "Our Certifications",
      "description": "<?= htmlspecialchars($page_meta_description) ?>",
      "url": "<?= $canonical_url ?>",
      "publisher": {
        "@type": "Organization",
        "name": "Adept Training Center"
      },
      "mainEntity": {
        "@type": "ItemList",
        "name": "Adept Training Center Certifications",
        "itemListElement": [
          <?php foreach ($certifications as $index => $cert): ?>
          {
            "@type": "ListItem",
            "position": <?= $index + 1 ?>,
            "item": {
              "@type": "EducationalOccupationalCredential",
              "name": "<?= htmlspecialchars($cert['name']) ?>",
              "description": "<?= htmlspecialchars($cert['description']) ?>",
              "url": "https://www.adepteliteconsulting.com/category.php?id=<?= htmlspecialchars($cert['related_category_id']); ?>",
              "credentialCategory": "Certification",
              "offeredBy": {
                "@type": "Organization",
                "name": "<?= htmlspecialchars($cert['issuer']) ?>"
              }
            }
          }<?= ($index < count($certifications) - 1) ? ',' : '' ?>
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
        "name": "Certifications"
      }]
    }
    </script>
</body>
</html>