<?php
// Get the current page filename just once at the top.
$currentPage = basename($_SERVER['PHP_SELF']);

// A helper function to check for the active page.
// Using a function keeps the HTML cleaner and is better practice.
if (!function_exists('is_active')) {
    function is_active($page_name, $current_page) {
        return ($page_name == $current_page) ? 'active' : '';
    }
}
?>
<!-- Toast Notification Container (for JS pop-ups) -->
<div id="toast-container"></div>

<header class="site-header" id="main-header">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container top-bar-content">
            <div class="contact-info">
                <a href="mailto:info@adepteliteconsulting.com"><i class="fas fa-envelope"></i> info@adepteliteconsulting.com</a>
                <a href="tel:+254722527682"><i class="fas fa-phone-alt"></i> +254 722 527 682</a> 
            </div>
            <div class="social-links-top">
                <a href="https://facebook.com/yourpage" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://linkedin.com/company/yourpage" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://wa.me/254794432341" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Header Navigation Area -->
    <div class="main-nav-area">
        <div class="container main-nav-content">
            <div class="logo-container">
                <!-- Using root-relative path for reliability -->
                <a href="index.php">
                    <img src="review/doorcurric.png" alt="Adept Training Center - Official Logo" width="80" height="45">
                </a>
            </div>
            
            <!-- DESKTOP NAVIGATION -->
            <nav class="main-navigation-desktop">
                <ul>
                    <!-- Removed <b> tags, styling is handled by CSS -->
                    <li><a href="index.php" class="nav-link <?= is_active('index.php', $currentPage); ?>">Home</a></li>
                    <li><a href="adept_programs.php" class="nav-link <?= is_active('adept_programs.php', $currentPage); ?>">Our Programs</a></li>
                    <li><a href="catalog.php" class="nav-link <?= is_active('catalog.php', $currentPage); ?>">Our Courses</a></li>
                    <li><a href="adept_centers.php" class="nav-link <?= is_active('adept_centers.php', $currentPage); ?>">Training Centers</a></li>
                    <li><a href="adept_blog.php" class="nav-link <?= is_active('adept_blog.php', $currentPage); ?>">Blog</a></li>
                    <li><a href="about_us.php" class="nav-link <?= is_active('about_us.php', $currentPage); ?>">About Us</a></li>
                </ul>
            </nav>

            <!-- HAMBURGER BUTTON FOR MOBILE -->
            <button class="hamburger-menu" id="hamburger-toggle" aria-label="Toggle Menu">
                <span class="line"></span><span class="line"></span><span class="line"></span>
            </button>
        </div>
    </div>

    <!-- MOBILE NAVIGATION DRAWER (Initially hidden) -->
    <nav class="main-navigation-mobile" id="main-menu-mobile">
        <ul>
            <li><a href="/index.php">Home</a></li>
            <li><a href="/adept_programs.php">Our Programs</a></li>
            <li><a href="/catalog.php">Our Courses</a></li>
            <li><a href="/adept_centers.php">Training Centers</a></li>
            <li><a href="/adept_blog.php">Blog</a></li>
            <li><a href="/about_us.php">About Us</a></li>
        </ul>
    </nav>
    <div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>
</header>