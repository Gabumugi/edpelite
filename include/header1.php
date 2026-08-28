<?php
// ======================================================== //
//      include/header1.php (with Dynamic Centers Dropdown)
// ======================================================== //

// Get the current page filename just once at the top.
$currentPage = basename($_SERVER['PHP_SELF']);

if (!function_exists('is_active')) {
    function is_active($page_name, $current_page) {
        $active_class = 'adt-header__nav-link--active';
        if (is_array($page_name)) {
            return in_array($current_page, $page_name) ? $active_class : '';
        } else {
            return ($page_name == $current_page) ? $active_class : '';
        }
    }
}

// --- NEW: Fetch training centers dynamically for the dropdown menu ---
// Use a robust, absolute path to the database connection file, but fail gracefully if it is unavailable.
$training_centers = [];
$pdo = null;
if (file_exists(__DIR__ . '/db_connect.php')) {
    require_once __DIR__ . '/db_connect.php';
}

if (!empty($pdo) && $pdo instanceof PDO) {
    try {
        $has_training_centers = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'training_centers' LIMIT 1")->fetchColumn();

        if ($has_training_centers) {
            $centers_stmt = $pdo->query("
                SELECT center_id, center_name, city 
                FROM training_centers 
                ORDER BY 
                    CASE 
                        WHEN city = 'Nairobi' THEN 1 
                        WHEN city = 'Mombasa' THEN 2 
                        ELSE 3 
                    END, 
                    city ASC
            ");
            if ($centers_stmt) {
                $training_centers = $centers_stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    } catch (PDOException $e) {
        error_log("Header DB Error: Could not fetch training centers. " . $e->getMessage());
        $training_centers = [];
    }
}
?>
<!-- ======================================================= -->
<!--         HEADER WITH DROPDOWN MENUS (SEO Optimized)
/* ======================================================= -->
<header class="adt-header" id="main-header">
    <!-- Structured Data for SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Adept Training Center",
      "url": "https://www.adepteliteconsulting.com",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://www.adepteliteconsulting.com/catalog.php?search={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SiteNavigationElement",
      "name": ["Home", "Training Programs", "Training Cities", "About Us", "Resources"],
      "url": [
        "https://www.adepteliteconsulting.com/", 
        "https://www.adepteliteconsulting.com/adept_programs.php",
        "https://www.adepteliteconsulting.com/adeptcenters.php",
        "https://www.adepteliteconsulting.com/about_us.php",
        "https://www.adepteliteconsulting.com/resources.php"
      ]
    }
    </script>

    <!-- Top Bar -->
    <div class="adt-header__top-bar">
        <div class="adt-header__container adt-header__top-bar-content">
            <div class="adt-header__contact-info">
                <a href="mailto:info@adepteliteconsulting.com"><i class="fas fa-envelope" aria-hidden="true"></i> info@adepteliteconsulting.com</a>
                <a href="tel:+254722527682"><i class="fas fa-phone-alt" aria-hidden="true"></i> +254 722 527 682</a>
            </div>
            <div class="adt-header__social-links">
                <a href="https://www.facebook.com/profile.php?id=61578905841861" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                <a href="https://www.linkedin.com/company/adept-training-center/" target="_blank" rel="noopener noreferrer" aria-label="Follow us on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                <a href="https://wa.me/254794432341" target="_blank" rel="noopener noreferrer" aria-label="Contact us on WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Area -->
    <div class="adt-header__main-nav">
        <div class="adt-header__container adt-header__main-nav-content">
            <div class="adt-header__logo">
                <a href="/"><img src="/img/team/Adept_Elite_Logo.png" alt="Adept Training Center Logo - Home"></a>
            </div>

            <nav class="adt-header__nav-desktop" aria-label="Main navigation">
                <ul>
                    <li><a href="/" class="adt-header__nav-link <?= is_active('index.php', $currentPage); ?>">Home</a></li>
                    <li><a href="/landingpage/" class="adt-header__nav-link">Landing Preview</a></li>

                    <li class="adt-header__nav-item--has-dropdown">
                        <a href="adept_programs.php" class="adt-header__nav-link <?= is_active(['adept_programs.php', 'catalog.php', 'certifications.php', 'category.php'], $currentPage); ?>" aria-haspopup="true" aria-expanded="false">Training Programs <i class="fas fa-chevron-down" aria-hidden="true"></i></a>
                        <div class="adt-header__dropdown">
                            <a href="adept_programs.php" class="adt-header__dropdown-link">All Training Programs</a>
                            <a href="catalog.php" class="adt-header__dropdown-link">Full Course Catalog</a>
                            <a href="certifications.php" class="adt-header__dropdown-link">Our Certifications</a>
                        </div>
                    </li>

                    <li class="adt-header__nav-item--has-dropdown">
                        <a href="adeptcenters.php" class="adt-header__nav-link <?= is_active(['adeptcenters.php', 'adept_location.php'], $currentPage); ?>" aria-haspopup="true" aria-expanded="false">Training Cities <i class="fas fa-chevron-down" aria-hidden="true"></i></a>
                        <div class="adt-header__dropdown">
                            <?php if (!empty($training_centers)): ?>
                                <?php foreach ($training_centers as $center): ?>
                                    <a href="adept_location.php?id=<?= $center['center_id'] ?>" class="adt-header__dropdown-link">
                                        <?= htmlspecialchars($center['center_name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="adeptcenters.php" class="adt-header__dropdown-link">View All Centers</a>
                            <?php endif; ?>
                        </div>
                    </li>

                    <li class="adt-header__nav-item--has-dropdown">
                        <a href="about_us.php" class="adt-header__nav-link <?= is_active(['about_us.php', 'contact.php', 'adept_blog.php', 'faq.php', 'policy.php', 'adept_article.php'], $currentPage); ?>" aria-haspopup="true" aria-expanded="false">About Us <i class="fas fa-chevron-down" aria-hidden="true"></i></a>
                        <div class="adt-header__dropdown">
                            <a href="about_us.php" class="adt-header__dropdown-link">About Our Mission</a>
                            <a href="adept_blog.php" class="adt-header__dropdown-link">Adept Insights Blog</a>
                            <a href="faq.php" class="adt-header__dropdown-link">FAQ</a>
                            <a href="policy.php" class="adt-header__dropdown-link">Legal & Policy</a>
                            <a href="contact.php" class="adt-header__dropdown-link">Contact Us</a>
                        </div>
                    </li>

                    <li class="adt-header__nav-item--has-dropdown">
                        <a href="/resources.php" class="adt-header__nav-link <?= is_active('resources.php', $currentPage); ?>" aria-haspopup="true" aria-expanded="false">Resources <i class="fas fa-chevron-down" aria-hidden="true"></i></a>
                        <div class="adt-header__dropdown">
                            <a href="/resources.php" class="adt-header__dropdown-link">Free Tools & Guides</a>
                        </div>
                    </li>
                </ul>
            </nav>

            <button class="adt-header__hamburger" id="hamburger-toggle" aria-label="Toggle Menu" aria-expanded="false">
                <span class="adt-header__hamburger-line"></span>
                <span class="adt-header__hamburger-line"></span>
                <span class="adt-header__hamburger-line"></span>
            </button>
            
        </div>
    </div>
</header>

<!--add-on001-->
<!-- ======================================================== -->
<!--      BREADCRUMB NAVIGATION (Visible on All Screens)      -->
<!-- ======================================================== -->
<div class="adt-breadcrumb">
    <div class="adt-header__container">
        
       <nav class="adt-header__nav-mobile" id="main-menu-mobile" aria-label="Mobile navigation">
    <ul>
        <!-- Standard Link -->
        <li><a href="/">Home</a></li>
        <li><a href="/landingpage/">Landing Preview</a></li>

        <!-- Accordion Item: Training Programs -->
        <li class="has-submenu">
            <button class="submenu-toggle" aria-expanded="false">
                Training Programs <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="submenu">
                <li><a href="adept_programs.php">All Training Programs</a></li>
                <li><a href="catalog.php">Full Course Catalog</a></li>
                <li><a href="certifications.php">Our Certifications</a></li>
            </ul>
        </li>

        <!-- Accordion Item: Training Cities -->
        <li class="has-submenu">
            <button class="submenu-toggle" aria-expanded="false">
                Training Cities <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="submenu">
                <?php if (!empty($training_centers)): ?>
                    <?php foreach ($training_centers as $center): ?>
                        <li>
                            <a href="adept_location.php?id=<?= $center['center_id'] ?>">
                                <?= htmlspecialchars($center['center_name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li><a href="adeptcenters.php">View All Centers</a></li>
                <?php endif; ?>
            </ul>
        </li>
        
        <!-- Accordion Item: About Us -->
        <li class="has-submenu">
            <button class="submenu-toggle" aria-expanded="false">
                About Us <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="submenu">
                <li><a href="about_us.php">About Our Mission</a></li>
                <li><a href="adept_blog.php">Adept Insights Blog</a></li>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="policy.php">Legal & Policy</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </li>

        <!-- Standard Link -->
        <li><a href="/resources.php">Resources</a></li>
    </ul>
</nav> 
        
    </div>
</div>
<!--add-on001-->

<!-- ============================================= -->
<!-- ==      MOBILE NAVIGATION (ACCORDION)      == -->
<!-- ============================================= 
<nav class="adt-header__nav-mobile" id="main-menu-mobile" aria-label="Mobile navigation">
    <ul>
        <!-- Standard Link 
        <li><a href="/">Home</a></li>

        <!-- Accordion Item: Training Programs 
        <li class="has-submenu">
            <button class="submenu-toggle" aria-expanded="false">
                Training Programs <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="submenu">
                <li><a href="adept_programs.php">All Training Programs</a></li>
                <li><a href="catalog.php">Full Course Catalog</a></li>
                <li><a href="certifications.php">Our Certifications</a></li>
            </ul>
        </li>

        <!-- Accordion Item: Training Cities 
        <li class="has-submenu">
            <button class="submenu-toggle" aria-expanded="false">
                Training Cities <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="submenu">
                <?php if (!empty($training_centers)): ?>
                    <?php foreach ($training_centers as $center): ?>
                        <li>
                            <a href="adept_location.php?id=<?= $center['center_id'] ?>">
                                <?= htmlspecialchars($center['center_name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li><a href="adeptcenters.php">View All Centers</a></li>
                <?php endif; ?>
            </ul>
        </li>
        
        <!-- Accordion Item: About Us 
        <li class="has-submenu">
            <button class="submenu-toggle" aria-expanded="false">
                About Us <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="submenu">
                <li><a href="about_us.php">About Our Mission</a></li>
                <li><a href="adept_blog.php">Adept Insights Blog</a></li>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="policy.php">Legal & Policy</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </li>

         Standard Link 
        <li><a href="/resources.php">Resources</a></li>
    </ul>
</nav>-->

<div class="body-overlay" id="body-overlay"></div>