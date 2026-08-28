<?php
// ======================================================== //
//      DYNAMIC SITEMAP GENERATOR FOR ADEPT TRAINING CENTER
// ======================================================== //

declare(strict_types=1);
require 'include/db_connect.php'; // Ensure this path is correct

// --- Helper function to create a URL entry ---
function create_url_entry(string $loc, string $lastmod, string $changefreq, string $priority): string {
    $loc = htmlspecialchars($loc);
    return "
    <url>
        <loc>{$loc}</loc>
        <lastmod>{$lastmod}</lastmod>
        <changefreq>{$changefreq}</changefreq>
        <priority>{$priority}</priority>
    </url>";
}

// --- Start XML Output ---
header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// --- 1. CORE STATIC PAGES ---
$base_url = "https://www.adepteliteconsulting.com";
$today = date('Y-m-d');

echo create_url_entry($base_url . '/', $today, 'weekly', '1.0');
echo create_url_entry($base_url . '/about_us.php', '2025-09-20', 'yearly', '0.8');
echo create_url_entry($base_url . '/adept_programs.php', $today, 'monthly', '0.9');
echo create_url_entry($base_url . '/catalog.php', $today, 'weekly', '0.9');
echo create_url_entry($base_url . '/adept_centers.php', '2025-09-20', 'monthly', '0.7');
echo create_url_entry($base_url . '/adept_blog.php', $today, 'weekly', '0.9');
echo create_url_entry($base_url . '/certifications.php', '2025-09-20', 'monthly', '0.7');
echo create_url_entry($base_url . '/resources.php', '2025-09-20', 'monthly', '0.6');
echo create_url_entry($base_url . '/faq.php', '2025-09-20', 'yearly', '0.6');
echo create_url_entry($base_url . '/policy.php', '2025-09-20', 'yearly', '0.5');
echo create_url_entry($base_url . '/contact.php', '2025-09-20', 'yearly', '0.8');

// --- 2. DYNAMIC CATEGORY PAGES ---
try {
    // Assuming 'updated_at' column exists, otherwise use a static date.
    $stmt = $pdo->query("SELECT category_id, updated_at FROM categories");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $lastmod = date('Y-m-d', strtotime($row['updated_at'] ?? 'now'));
        echo create_url_entry($base_url . '/category.php?id=' . $row['category_id'], $lastmod, 'weekly', '0.8');
    }
} catch (PDOException $e) { /* Log error if necessary, but don't break the sitemap */ }

// --- 3. DYNAMIC COURSE DETAIL PAGES ---
try {
    // Assuming 'updated_at' column exists. Note the URL is course_details.php
    $stmt = $pdo->query("SELECT course_id, updated_at FROM course");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $lastmod = date('Y-m-d', strtotime($row['updated_at'] ?? 'now'));
        echo create_url_entry($base_url . '/course_details.php?id=' . $row['course_id'], $lastmod, 'monthly', '0.7');
    }
} catch (PDOException $e) { /* Log error */ }

// --- 4. DYNAMIC BLOG ARTICLE PAGES ---
try {
    // Using the 'slug' for SEO-friendly URLs, as set up previously.
    $stmt = $pdo->query("SELECT slug, updated_at FROM blog_articles");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $lastmod = date('Y-m-d', strtotime($row['updated_at'] ?? 'now'));
        // NOTE: This assumes you have a rule in .htaccess for /blog/article/[slug]
        echo create_url_entry($base_url . '/blog/article/' . $row['slug'], $lastmod, 'yearly', '0.6');
    }
} catch (PDOException $e) { /* Log error */ }


// --- End XML Output ---
echo "\n" . '</urlset>';
?>