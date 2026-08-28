<?php
// --- Get the slug from the URL ---
$post_slug = isset($_GET['slug']) ? $_GET['slug'] : null;
$current_post = null;

// --- Mock Blog Post Data (In real app, fetch ONE post from DB based on slug) ---
$blog_posts_data = [ // This would be your database or data source
    "5-key-project-management-skills-2024" => [
        'id' => 1,
        'title' => "5 Key Project Management Skills for Career Success in 2024",
        'slug' => "5-key-project-management-skills-2024",
        'content' => "<p>The landscape of project management is constantly evolving. To thrive in 2024 and beyond, professionals need a blend of traditional expertise and modern competencies. Here are five key skills that are indispensable for success:</p>
                      <h3>1. Strong Leadership & People Management</h3>
                      <p>Effective project managers are more than just taskmasters; they are leaders who can inspire, motivate, and guide their teams. This involves clear communication, empathy, conflict resolution, and the ability to delegate effectively. Building a cohesive and high-performing team is paramount.</p>
                      <img src='images/blog/leadership-in-pm.jpg' alt='Leadership in Project Management' style='width:100%; max-width:600px; margin:15px 0; border-radius:5px;'>
                      <h3>2. Advanced Communication Skills</h3>
                      <p>From stakeholders to team members, clear, concise, and timely communication is critical. This includes active listening, persuasive speaking, effective reporting, and adapting communication styles for different audiences.</p>
                      <h3>3. Risk Management & Adaptability</h3>
                      <p>Identifying potential risks, assessing their impact, and developing mitigation strategies is crucial. Equally important is the ability to adapt to unforeseen changes and navigate uncertainty with resilience and strategic thinking.</p>
                      <h3>4. Data Analysis & Decision Making</h3>
                      <p>In an increasingly data-driven world, project managers need to be comfortable with analyzing data to inform decisions, track progress, and measure outcomes. This doesn't mean being a data scientist, but understanding key metrics and how to use data tools is beneficial.</p>
                      <h3>5. Technical Proficiency & Tooling</h3>
                      <p>While soft skills are vital, a good grasp of project management methodologies (Agile, Waterfall, Hybrid) and proficiency with relevant tools (e.g., MS Project, Jira, Asana, Trello) can significantly enhance efficiency and project success.</p>
                      <p>At Adept Training Center, our courses are designed to equip you with these essential skills. <a href='courses.php'>Explore our Project Management programs today!</a></p>",
        'featured_image' => "images/blog/pm-skills-banner.jpg", // Larger banner image for single post
        'author' => "Jane Doe, PMP",
        'publish_date' => "2023-10-26",
        'category' => "Project Management", // Example category
        'tags' => ["skills", "career", "PMP", "leadership"], // Example tags
        'meta_description' => "In-depth look at the top 5 project management skills needed for career success in 2024: leadership, communication, risk management, data analysis, and technical proficiency.",
        'meta_keywords' => "project management skills, PMP certification, career development, agile, leadership, risk management"
    ],
    "introduction-to-gis-mapping-your-world" => [
        'id' => 2,
        'title' => "Introduction to GIS: Mapping Your World",
        'slug' => "introduction-to-gis-mapping-your-world",
        'content' => "<p>Geographic Information Systems (GIS) have become indispensable tools across numerous industries, from urban planning and environmental science to public health and business analytics. But what exactly is GIS, and how can it help you map and understand your world?</p>
                      <img src='images/blog/gis-world-map.jpg' alt='GIS World Map Visualization' style='width:100%; max-width:600px; margin:15px 0; border-radius:5px;'>
                      <h3>Understanding the Core Components</h3>
                      <p>At its heart, GIS is a system designed to capture, store, manipulate, analyze, manage, and present all types of spatial or geographical data. Key components include:</p>
                      <ul>
                        <li><strong>Hardware:</strong> The computers and devices used to run GIS software.</li>
                        <li><strong>Software:</strong> Applications like ArcGIS, QGIS, etc., that provide the tools for data analysis and visualization.</li>
                        <li><strong>Data:</strong> The geographic information itself, which can be vector (points, lines, polygons) or raster (grid-based, like satellite imagery).</li>
                        <li><strong>People:</strong> The users who operate the system and make decisions based on its output.</li>
                        <li><strong>Methods:</strong> The procedures and workflows used to conduct GIS analysis.</li>
                      </ul>
                      <h3>Applications of GIS</h3>
                      <p>The applications are vast: urban planning, environmental impact assessment, disaster management, resource management, market analysis, and much more. By visualizing data geographically, GIS helps uncover patterns, relationships, and trends that might otherwise be missed.</p>
                      <p>Ready to start your GIS journey? Adept Training Center offers <a href='courses.php#gis'>foundational and advanced GIS courses</a> to get you started.</p>",
        'featured_image' => "images/blog/gis-intro-banner.jpg",
        'author' => "John Smith, GISP",
        'publish_date' => "2023-10-20",
        'category' => "GIS & Mapping",
        'tags' => ["GIS", "mapping", "spatial data", "technology", "beginners"],
        'meta_description' => "A comprehensive introduction to Geographic Information Systems (GIS). Learn about its core components, data types, and diverse applications in mapping our world.",
        'meta_keywords' => "GIS introduction, what is GIS, mapping technology, spatial analysis basics, QGIS, ArcGIS"
    ],
    // Add other posts with their slugs as keys
];

if ($post_slug && isset($blog_posts_data[$post_slug])) {
    $current_post = $blog_posts_data[$post_slug];
    $page_title = htmlspecialchars($current_post['title']) . " | Adept Training Blog";
    $page_meta_description = htmlspecialchars($current_post['meta_description']);
    $page_meta_keywords = htmlspecialchars(implode(", ", $current_post['tags']) . ", " . $current_post['category']); // Combine tags and category
} else {
    // Post not found, handle error (e.g., redirect to blog listing or 404 page)
    // For this example, we'll just show a simple message.
    $page_title = "Post Not Found | Adept Training Blog";
    $page_meta_description = "The blog post you are looking for could not be found.";
    // header("HTTP/1.0 404 Not Found"); // Send 404 header
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $page_meta_description; ?>">
    <?php if ($current_post && !empty($current_post['meta_keywords'])): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($current_post['meta_keywords']); ?>">
    <?php endif; ?>
    <title><?php echo $page_title; ?></title>

    <!-- Schema.org markup for Article -->
    <?php if ($current_post): ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; /* Current URL */ ?>"
      },
      "headline": "<?php echo htmlspecialchars($current_post['title']); ?>",
      <?php if (!empty($current_post['featured_image'])): ?>
      "image": "<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/' . ltrim($current_post['featured_image'], '/'); /* Full URL to image */ ?>",
      <?php endif; ?>
      "datePublished": "<?php echo htmlspecialchars($current_post['publish_date']); ?>",
      "dateModified": "<?php echo htmlspecialchars($current_post['publish_date']); /* Use an updated_at field if you have one */ ?>",
      "author": {
        "@type": "Person",
        "name": "<?php echo htmlspecialchars($current_post['author']); ?>"
      },
       "publisher": {
        "@type": "Organization",
        "name": "Adept Training Center",
        "logo": {
          "@type": "ImageObject",
          "url": "<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/images/adept-logo.png'; /* Path to your site logo */ ?>"
        }
      },
      "description": "<?php echo htmlspecialchars($current_post['meta_description']); ?>"
    }
    </script>
    <?php endif; ?>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/blog-style.css">
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous"></script>
</head>
<body>

    <?php
    if (file_exists('include/header1.php')) {
        require 'include/header1.php';
    } else {
        echo "<header><h1>Adept Training Center</h1><nav><a href='index.php'>Home</a> <a href='blog.php'>Blog</a></nav></header>";
    }
    ?>

    <main class="single-post-page">
        <div class="container">
            <?php if ($current_post): ?>
                <article class="blog-post-full">
                    <header class="post-full-header">
                        <h1><?php echo htmlspecialchars($current_post['title']); ?></h1>
                        <div class="post-meta">
                            <span class="post-date"><i class="fas fa-calendar-alt"></i> <?php echo date("F j, Y", strtotime($current_post['publish_date'])); ?></span>
                            <span class="post-author"><i class="fas fa-user"></i> <?php echo htmlspecialchars($current_post['author']); ?></span>
                            <?php if (!empty($current_post['category'])): ?>
                                <span class="post-category"><i class="fas fa-folder-open"></i> <?php echo htmlspecialchars($current_post['category']); ?></span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <?php if (!empty($current_post['featured_image']) && file_exists($current_post['featured_image'])): ?>
                        <img src="<?php echo htmlspecialchars($current_post['featured_image']); ?>" alt="<?php echo htmlspecialchars($current_post['title']); ?>" class="post-full-featured-image">
                    <?php endif; ?>

                    <div class="post-full-content">
                        <?php echo $current_post['content']; // Output HTML content directly ?>
                    </div>

                    <?php if (!empty($current_post['tags'])): ?>
                        <footer class="post-full-footer">
                            <div class="post-tags">
                                <strong>Tags:</strong>
                                <?php foreach ($current_post['tags'] as $index => $tag): ?>
                                    <a href="blog.php?tag=<?php echo urlencode($tag); ?>"><?php echo htmlspecialchars($tag); ?></a><?php if ($index < count($current_post['tags']) - 1) echo ', '; ?>
                                <?php endforeach; ?>
                            </div>
                        </footer>
                    <?php endif; ?>
                </article>

                <!-- Optional: Author bio, related posts, comments section -->
                <section class="post-extras">
                    <!-- <div class="author-bio"> ... </div> -->
                    <!-- <div class="related-posts"><h3>Related Articles</h3> ... </div> -->
                    <!-- <div class="comments-section"><h3>Comments</h3> ... </div> -->
                </section>

            <?php else: ?>
                <div class="post-not-found">
                    <h2>Post Not Found</h2>
                    <p>Sorry, the blog post you are looking for does not exist or has been moved.</p>
                    <a href="blog.php" class="btn">Back to Blog</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php
    if (file_exists('include/footer.php')) {
        require 'include/footer.php';
    } else {
        echo "<footer><p>© Adept Training Center</p></footer>";
    }
    ?>

</body>
</html>

