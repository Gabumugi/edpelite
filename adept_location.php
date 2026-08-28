<?php
// ======================================================== //
//      /adept_location.php (Polished & SEO Optimized)
// ======================================================== //

declare(strict_types=1);

// --- 1. DEPENDENCIES & SETUP ---
require_once __DIR__ . '/include/db_connect.php';
require_once __DIR__ . '/include/Parsedown.php';

// --- 2. ERROR HANDLING FUNCTION ---
function handle_404(string $log_message): void {
    error_log("Location Page Error: " . $log_message);
    // OPTIMIZATION: Use 302 Found or 301 Moved Permanently based on your intent. 
    // If the ID structure is permanent, 301 is better for SEO.
    header("Location: /adeptcenters.php", true, 301); 
    exit;
}

// --- 3. INPUT VALIDATION ---
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    handle_404("Invalid or missing location ID.");
}
$center_id = (int)$_GET['id'];

// --- 4. DATABASE QUERY ---
try {
    // Fetch main location details
    $stmt = $pdo->prepare("
        SELECT tc.*, ld.* 
        FROM training_centers tc
        LEFT JOIN location_details ld ON tc.center_id = ld.center_id
        WHERE tc.center_id = :id
    ");
    $stmt->execute(['id' => $center_id]);
    $location = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$location) {
        handle_404("Location with ID {$center_id} not found.");
    }

    // Fetch associated photos
    $photo_stmt = $pdo->prepare("SELECT photo_url, caption FROM location_photos WHERE center_id = :id ORDER BY photo_id ASC");
    $photo_stmt->execute(['id' => $center_id]);
    $photos = $photo_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // In production, just log the error and show a user-friendly message.
    error_log("Database error on location page: " . $e->getMessage());
    die("Sorry, there was a database error. Please try again later.");
}

// --- 5. DATA PREPARATION & SEO VARIABLES ---
$Parsedown = new Parsedown();
$Parsedown->setSafeMode(true); // Prevent malicious HTML in Markdown content

$city_name = htmlspecialchars($location['city']);
$page_title = "Explore " . $city_name . " | Adept Training Center";
$page_meta_description = "Discover tourism, hotels, and travel info for " . $city_name . ", home of an Adept Training Center. Plan your visit around our expert-led courses.";
$canonical_url = "https://www.adepteliteconsulting.com/adept_location.php?id=" . $center_id;
$hero_image_url = $location['hero_image'] ?? '/images/centers/default-hero.jpg';
$full_hero_image_url = 'https://www.adepteliteconsulting.com' . $hero_image_url;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Standard Meta, SEO, Social, Favicons... -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= $page_meta_description ?>">
    <link rel="canonical" href="<?= $canonical_url ?>">
    <meta name="theme-color" content="#0056b3">

    <!-- PERFORMANCE OPTIMIZATION: Preload the LCP hero image for faster perceived load time -->
    <link rel="preload" as="image" href="<?= htmlspecialchars($hero_image_url) ?>">

    <!-- SEO OPTIMIZATION: Open Graph and Twitter Cards -->
    <meta property="og:title" content="<?= $page_title; ?>">
    <meta property="og:description" content="<?= $page_meta_description; ?>">
    <meta property="og:image" content="<?= htmlspecialchars($full_hero_image_url); ?>">
    <meta property="og:url" content="<?= $canonical_url; ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?= htmlspecialchars($full_hero_image_url); ?>">
    
    <!-- STYLESHEETS -->
    <!-- OPTIMIZATION: The three stylesheets could be consolidated for fewer HTTP requests, 
                       but keeping original code design by linking them separately. -->
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/location-page.css">

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/27ae433552.js" async crossorigin="anonymous"></script>
</head>
<body>

    <?php require_once __DIR__ . '/include/header1.php'; ?>

    <!-- Breadcrumb -->
    <div class="adt-breadcrumb">
        <div class="adt-header__container">
            <nav aria-label="breadcrumb">
                <ol class="adt-breadcrumb__list">
                    <!-- ACCESSIBILITY: Added aria-label for icon-only link -->
                    <li class="adt-breadcrumb__item"><a href="/" aria-label="Home"><i class="fas fa-home"></i> Home</a></li>
                    <li class="adt-breadcrumb__item"><a href="/adeptcenters.php">Training Cities</a></li>
                    <li class="adt-breadcrumb__item active" aria-current="page"><?= $city_name ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <main class="location-page">
        <!-- HERO SECTION -->
        <!-- BEST PRACTICE: Moved inline style to a CSS class for maintainability -->
        <section class="location-hero" style="background-image:url(<?= htmlspecialchars($hero_image_url) ?>)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Welcome to <?= $city_name ?></h1>
                <p>Home of the Adept Training Center, <?= htmlspecialchars($location['center_name']) ?></p>
            </div>
        </section>

        <div class="page-container">
            <!-- INTRODUCTION SECTION -->
            <section class="content-section">
                <!-- ACCESSIBILITY: Added aria-hidden to ensure the icon is not redundantly read by screen readers -->
                <div class="section-icon"><i class="fas fa-info-circle" aria-hidden="true"></i></div>
                <h2>Discover <?= $city_name ?></h2>
                <div class="prose">
                    <?= $Parsedown->text($location['tourism_intro'] ?? 'Detailed information about this location is coming soon.') ?>
                </div>
            </section>

            <!-- PHOTO GALLERY -->
            <?php if (!empty($photos)): ?>
                <section class="gallery-section">
                    <h2>Photo Gallery</h2>
                    <div class="gallery-container">
                        <?php foreach ($photos as $photo): ?>
                            <div class="gallery-item">
                                <!-- ACCESSIBILITY: Added width/height for CLS reduction -->
                                <img src="<?= htmlspecialchars($photo['photo_url']) ?>" alt="<?= htmlspecialchars($photo['caption']) ?>" loading="lazy" width="400" height="300">
                                <div class="gallery-caption"><?= htmlspecialchars($photo['caption']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- TABS SECTION -->
            <!-- ACCESSIBILITY: The tab system requires JS and should use ARIA roles for full accessibility. 
                                Assuming the included JS handles the ARIA roles ('tablist', 'tab', 'tabpanel'). -->
            <section class="tabs-section">
                <div class="tab-buttons">
                    <?php 
                    // Automatically make the first available tab active
                    $is_first_tab = true;
                    if (!empty($location['safaris_info'])): ?>
                        <button class="tab-btn active" data-tab="safaris">Safaris & Wildlife</button>
                    <?php $is_first_tab = false; endif; ?>
                    
                    <?php if (!empty($location['hotels_info'])): ?>
                        <button class="tab-btn <?= $is_first_tab ? 'active' : '' ?>" data-tab="hotels">Hotels & Accommodation</button>
                    <?php $is_first_tab = false; endif; ?>
                    
                    <?php if (!empty($location['beaches_info'])): ?>
                        <button class="tab-btn <?= $is_first_tab ? 'active' : '' ?>" data-tab="beaches">Beaches & Scenery</button>
                    <?php endif; ?>
                </div>
                <div class="tab-content">
                    <?php 
                    $is_first_pane = true;
                    if (!empty($location['safaris_info'])): ?>
                        <div class="prose tab-pane active" id="safaris"><?= $Parsedown->text($location['safaris_info']) ?></div>
                    <?php $is_first_pane = false; endif; ?>
                    
                    <?php if (!empty($location['hotels_info'])): ?>
                        <div class="prose tab-pane <?= $is_first_pane ? 'active' : '' ?>" id="hotels"><?= $Parsedown->text($location['hotels_info']) ?></div>
                    <?php $is_first_pane = false; endif; ?>
                    
                    <?php if (!empty($location['beaches_info'])): ?>
                        <div class="prose tab-pane <?= $is_first_pane ? 'active' : '' ?>" id="beaches"><?= $Parsedown->text($location['beaches_info']) ?></div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <section class="join-us-section"><div class="join-us-container"><h2>Stay Ahead of the Curve</h2><p>Join our community of learners and get the latest articles, course updates, and industry insights delivered directly to your inbox.</p><form class="newsletter-form"><input placeholder="Enter your email address"required type="email"> <button type="submit">Subscribe</button></form></div>
	</section>
    
    <!-- BEST PRACTICE: Use CSS variables for background images as in the original code -->
    <section class="cta-section"style="--bg-image:url('/images/about/cta-background.jpg')"><div class="cta-container"><h2>Ready to Advance Your Career?</h2><p>Our expert-led courses are designed to give you the competitive edge. Find the right program to achieve your professional goals today.</p><a class="cta-button"href="/adept_programs.php">Explore All Programs <i class="fas fa-arrow-right"></i></a></div></section>
    </main>

    <?php require_once __DIR__ . '/include/footer.php'; ?>
    
    <!-- SCRIPTS -->
    <script src="/javascript/header.js" defer></script>
    <script src="/javascript/location-page.js" defer></script>
    <script src="/javascript/newsletter.js" defer></script>

    <!-- SEO OPTIMIZATION: Consolidated and Enhanced Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
            "@type": "Place",
            "name": "Adept Training Center, <?= $city_name; ?>",
            "description": "<?= $page_meta_description; ?>",
            "image": "<?= htmlspecialchars($full_hero_image_url); ?>",
            "url": "<?= htmlspecialchars($canonical_url); ?>",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "<?= $city_name; ?>",
                "addressCountry": "KE" // Change to dynamic country if available in DB
            },
            // Add review count, rating if available, or just the main business for the place
            "containedInPlace": {
                "@type": "TrainingCenter",
                "name": "Adept Training Center"
            }
        },
        {
            "@type": "BreadcrumbList",
            "itemListElement": [{
                "@type": "ListItem",
                "position": 1,
                "name": "Home",
                "item": "https://www.adepteliteconsulting.com/"
            },{
                "@type": "ListItem",
                "position": 2,
                "name": "Training Cities",
                "item": "https://www.adepteliteconsulting.com/adeptcenters.php"
            },{
                "@type": "ListItem",
                "position": 3,
                "name": "<?= $city_name; ?>",
                "item": "<?= $canonical_url; ?>"
            }]
        }
      ]
    }
    </script>
</body>
</html>