<?php
// ======================================================== //
//      FINAL, SEO & PERFORMANCE OPTIMIZED adept_programs.php
// ======================================================== //
$page_title = "Our Training Programs | Adept Training Center";
$page_meta_description = "Explore all professional training programs offered by Adept. We provide expert-led courses in Project Management, Data Science, HR, Leadership, and more.";
$canonical_url = "https://www.adepteliteconsulting.com/adept_programs.php";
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
    <!-- OPTIMIZATION: Only keep necessary preconnects -->
    <link rel="preconnect" href="https://stackpath.bootstrapcdn.com" crossorigin>
    <link rel="preconnect" href="https://ajax.googleapis.com" crossorigin>
    
    <!-- OPTIMIZATION: Preload CSS files for faster rendering (LCP/FCP improvement) -->
    <link rel="preload" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" as="style">
    <link rel="preload" href="css/main.css" as="style">
    <link rel="preload" href="css/header.css" as="style">
    <link rel="preload" href="css/catalog-page.css" as="style">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/catalog-page.css"> 
    <!-- FontAwesome: Good practice to load async -->
    <script src="https://kit.fontawesome.com/27ae433552.js" async crossorigin="anonymous"></script>
    
    <style>
        .professional-search-bar { position: relative; max-width: 500px; margin: 0 auto; }
        .professional-search-bar .search-icon { position: absolute; top: 50%; left: 20px; transform: translateY(-50%); color: #adb5bd; pointer-events: none; font-size: 1rem; }
        .professional-search-bar .form-control { padding-left: 50px; border-radius: 5px; border: 1px solid #dee2e6; box-shadow: 0 4px 12px rgba(0,0,0,.06); transition: border-color .2s,box-shadow .2s; height: 50px; font-size: 1rem; }
        .professional-search-bar .form-control:focus { border-color: #0056b3; box-shadow: 0 0 0 4px rgba(0,86,179,.15); outline: 0; }
        /* ACCESSIBILITY FIX: Class to visually hide the accessible label (maintained from original) */
        .visually-hidden { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0; }
    </style>
</head>
<body>
    <?php require "include/header1.php"; ?>

    <main class="programs-page">
        <section class="page-hero">
            <div class="page-container">
                <h1 class="page-hero__title">Our Training Programs</h1>
                <p class="page-hero__subtitle">Browse our comprehensive categories to find the perfect course for your career goals.</p>
            </div>
        </section>

        <section class="page-content-area">
            <div class="page-container">
                
                <div class="filter-bar">
                    <!-- ACCESSIBILITY FIX: Label and form role are correct --> 
                   <form role="search" class="professional-search-bar" onsubmit="return false;">
                        <label for="programFilterInput" class="visually-hidden">Search for training programs by keyword</label>
                        <i class="fas fa-search search-icon" aria-hidden="true"></i>
                        <input type="search" class="form-control" id="programFilterInput" placeholder="Search training programs...">
                    </form>
                </div>

                <div class="course-grid" id="programGrid">
                    <!-- Placeholder HTML is good practice for pages relying on JS -->
                    <div class="course-grid__loading-placeholder" style="grid-column:1/-1;text-align:center;padding:4rem 1rem">
                        <div class="spinner" style="margin-bottom:1rem"></div>
                        <p style="font-size:1.1rem;color:#6c757d">Loading Programs...</p>
                    </div>
                    <noscript>
                        <div style="grid-column:1/-1;text-align:center;border:1px solid #dee2e6;border-radius:8px;padding:2rem">
                            <h3 style="margin-bottom:1rem">JavaScript is Required to View Our Programs</h3>
                            <p>Please enable JavaScript in your browser to explore our full range of training programs.</p>
                        </div>
                    </noscript>
                    <div style="display:none;grid-column:1/-1;text-align:center" id="courseLoader">
                        <div class="spinner"></div>
                    </div>
                </div>

                <nav aria-label="Program pages" class="course-pagination">
                    <ul id="paginationControls"></ul>
                </nav>
            </div>
        </section>
    </main>
    
    <?php require "include/footer.php"; ?>

    <!-- JAVASCRIPT: Load jQuery and Bootstrap bundle, then custom scripts deferred -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <!-- PERFORMANCE FIX: Added 'defer' to non-critical scripts to speed up initial page render (maintained from original request) -->
    <script src="/javascript/script.js" defer></script>
    <script src="/javascript/header.js" defer></script>

    <!-- SEO OPTIMIZATION: Added CollectionPage Schema to properly categorize the page content -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "<?= htmlspecialchars($page_title); ?>",
      "description": "<?= htmlspecialchars($page_meta_description); ?>",
      "url": "<?= htmlspecialchars($canonical_url); ?>",
      "publisher": {
        "@type": "Organization",
        "name": "Adept Training Center",
        "logo": {
          "@type": "ImageObject",
          "url": "https://www.adepteliteconsulting.com/images/Adept_Training_Center_Logo.png"
        }
      }
    }
    </script>
    
    <!-- SEO FIX: BREADCRUMB SCHEMA for ENHANCED SERP APPEARANCE (maintained from original) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://www.adepteliteconsulting.com/"
      },{
        "@type": "ListItem",
        "position": 2,
        "name": "Training Programs",
        "item": "<?= htmlspecialchars($canonical_url); ?>"
      }]
    }
    </script>
</body>
</html>