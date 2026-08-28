<?php
// ======================================================== //
//      FINAL, SEO OPTIMIZED adeptcenters.php (with Custom Sort)
// ======================================================== //

declare(strict_types=1);
require 'include/db_connect.php';

// --- Helper Functions ---
function handle_error(string $message, ?\Throwable $exception = null): void {
    if ($exception) {
        error_log("Adept Centers Error: " . $exception->getMessage());
    }
    // In a production environment, you would show a branded error page.
    exit("Error: " . htmlspecialchars($message));
}

// --- Data Fetching ---
try {
    // --- SQL QUERY OPTIMIZATION ---
    // This query now uses a CASE statement to create a custom sort order.
    // It will order by Nairobi (1), then Mombasa (2), and then all other cities alphabetically (3).
    $all_centers_stmt = $pdo->query("
        SELECT center_id, center_name, latitude, longitude, photo_url, address, city 
        FROM training_centers 
        ORDER BY
            CASE
                WHEN city = 'Nairobi' THEN 1
                WHEN city = 'Mombasa' THEN 2
                ELSE 3
            END,
            city ASC
    ");
    $all_centers = $all_centers_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_centers = [];
    handle_error("Could not retrieve training center information.", $e);
}

// --- Data Processing for JavaScript and Pagination ---
$centers_for_js = [];
foreach ($all_centers as $center) {
    $centers_for_js[] = ['id' => $center['center_id'], 'name' => $center['center_name'], 'lat' => (float)$center['latitude'], 'lng' => (float)$center['longitude']];
}

$centers_per_page = 3;
$total_centers = count($all_centers);
$total_pages = (int)ceil($total_centers / $centers_per_page);
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1 || ($current_page > $total_pages && $total_pages > 0)) {
    $current_page = 1;
}
$offset = ($current_page - 1) * $centers_per_page;
$centers_for_display = array_slice($all_centers, $offset, $centers_per_page);

// --- SEO Metadata ---
$page_title = "Our Training Centers | Adept Training Center";
$page_meta_description = "Find Adept Training Center locations. We offer professional onsite training in major cities like Nairobi, Mombasa, Pretoria, and more.";
$canonical_url = "https://www.adepteliteconsulting.com/adept_centers.php";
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
    <meta property="og:title" content="Our Global Training Centers | Adept Training Center">
    <meta property="og:description" content="Find Adept Training Center locations for professional onsite training in major cities.">
    <meta property="og:image" content="https://www.adepteliteconsulting.com/images/social/adept-centers-share.jpg">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Adept Training Center">
    <meta name="twitter:card" content="summary_large_image">

    <!-- 3. FAVICONS & ICONS -->
    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
    <link rel="manifest" href="/images/favicons/site.webmanifest">
    <link rel="shortcut icon" href="/favicon.ico">

    <!-- 4. STYLESHEETS & SCRIPTS -->
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/centers-page.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://kit.fontawesome.com/27ae433552.js" async crossorigin="anonymous"></script>
</head>
<body>
    <?php require_once 'include/header1.php'; ?>

    <main class="centers-page">
        <section class="page-hero">
            <br><br>
            <h1 class="page-hero__title">Our Global Training Centers</h1>
            <p class="page-hero__subtitle">Expert-led training, closer to you. Find a center and view its location on the map.</p>
        </section>

        <div class="centers-page__container">
            <div class="centers-page__layout">
                <section class="centers-page__main-content">
                    <?php if (empty($centers_for_display)): ?>
                        <p class="no-results">No training centers are currently listed.</p>
                    <?php else: ?>
                        <div class="centers-page__grid" id="centersGrid">
                            <?php foreach ($centers_for_display as $center): ?>
                                <a class="center-card-link" href="adept_location.php?id=<?= $center['center_id'] ?>">
                                    <article class="center-card" data-center-id="<?= $center['center_id'] ?>">
                                        <div class="center-card__image" style="background-image:url(<?= htmlspecialchars($center['photo_url'] ?? 'images/centers/default.jpg') ?>)"></div>
                                        <div class="center-card__content">
                                            <h2 class="center-card__title"><?= htmlspecialchars($center['center_name']) ?></h2>
                                            <p class="center-card__address">
                                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?= htmlspecialchars($center['address']) ?>, <?= htmlspecialchars($center['city']) ?>
                                            </p>
                                        </div>
                                    </article>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Center pages" class="centers-page__pagination">
                            <ul class="pagination-list">
                                <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $current_page - 1 ?>" aria-label="Previous">« Prev</a>
                                </li>
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $current_page + 1 ?>" aria-label="Next">Next »</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </section>

                <aside class="centers-page__sidebar">
                    <div class="map-widget">
                        <h2 class="map-widget__title">Center Locations</h2>
                        <div class="centers-page__map" id="centersMap" aria-label="Map of training center locations"></div>
                    </div>
                </aside>
            </div>
        </div>

        <section class="join-us-section">
            <div class="join-us-container">
                <h2>Stay Ahead of the Curve</h2>
                <p>Join our community and get the latest articles, course updates, and industry insights delivered to your inbox.</p>
                <form class="newsletter-form">
                    <label for="newsletter-email" class="sr-only">Email for newsletter</label>
                    <input id="newsletter-email" placeholder="Enter your email address" required type="email">
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </section>

        <section class="cta-section" style="--bg-image:url('/images/about/cta-background.jpg')">
            <div class="cta-container">
                <h2>Ready to Advance Your Career?</h2>
                <p>Our expert-led courses give you the competitive edge. Find the right program to achieve your professional goals.</p>
                <a class="cta-button" href="/adept_programs.php">Explore All Programs <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>
    </main>

    <?php require_once 'include/footer.php'; ?>

    <script>const centersData = <?= json_encode($centers_for_js, JSON_NUMERIC_CHECK); ?>;</script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
    <script src="/javascript/centers-page.js" defer></script>
    <script src="/javascript/header.js" defer></script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Adept Training Center",
      "url": "https://www.adepteliteconsulting.com",
      "logo": "https://www.adepteliteconsulting.com/images/Adept_Training_Center_Logo.png",
      "location": [<?php foreach ($all_centers as $index => $center): ?>{
          "@type": "Place",
          "name": "<?= htmlspecialchars($center['center_name']) ?>",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?= htmlspecialchars($center['address']) ?>",
            "addressLocality": "<?= htmlspecialchars($center['city']) ?>"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": <?= (float)$center['latitude'] ?>,
            "longitude": <?= (float)$center['longitude'] ?>
          }
        }<?= ($index < count($all_centers) - 1) ? ',' : '' ?><?php endforeach; ?>]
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
        "name": "Training Centers"
      }]
    }
    </script>
</body>
</html>