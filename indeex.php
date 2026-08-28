<?php
// Get the current page filename just once at the top.
$currentPage = basename($_SERVER['PHP_SELF']);

// SEO: Centralized meta tags for easy management.
$pageTitle = "Adept Training Center | Professional Courses for Career Growth";
$pageDescription = "Advance your career with Adept Training Center. We offer expert-led online and onsite courses in Project Management, Data Science, HR, Leadership, and more.";

// A helper function to check for the active page.
if (!function_exists('is_active')) {
    function is_active($page_name, $current_page) {
        // Simplified for the new theme
        if (is_array($page_name)) {
            return in_array($current_page, $page_name) ? 'active' : '';
        }
        return ($page_name == $current_page) ? 'active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Analytics, Meta, SEO, and Favicons -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-35WTVBEQG2"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-35WTVBEQG2');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription); ?>">
    <link rel="canonical" href="https://www.adepteliteconsulting.com/">
    <meta name="theme-color" content="#00aeff">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription); ?>">
    <meta property="og:image" content="https://www.adepteliteconsulting.com/images/social/adept-social-share.jpg">
    <meta property="og:url" content="https://www.adepteliteconsulting.com/">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
    
    <!-- STYLESHEETS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Link to your single, new theme stylesheet -->
    <!-- PERFORMANCE: Preload the main hero image -->
    <link rel="preload" as="image" href="/Infodata/africanized.webp">
    
    <!--<link rel="stylesheet" href="/css/index.css">-->
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>
    <link rel="stylesheet" href="css/new-theme.css">
</head>
<body>
    
     <?php require "include/header1.php"; ?>


    <!-- Header & Navigation (Adapted for the new theme with your links) 
    <header class="main-header">
        <nav class="container">
            <a href="/" class="logo">
                <img src="/Infodata/Adept_Elite_Logode.png" alt="Adept Training Center Logo" style="height: 50px; width: auto;">
            </a>
            <ul class="nav-links">
                <li><a href="/" class="<?= is_active('index.php', $currentPage); ?>">Home</a></li>
                <li><a href="adept_programs.php" class="<?= is_active(['adept_programs.php', 'catalog.php', 'certifications.php', 'category.php'], $currentPage); ?>">Training Programs</a>
                
                
                
                </li>
                <li><a href="adeptcenters.php" class="<?= is_active(['adeptcenters.php', 'adept_location.php'], $currentPage); ?>">Training Cities</a></li>
                <li><a href="about_us.php" class="<?= is_active(['about_us.php', 'contact.php'], $currentPage); ?>">About Us</a></li>
                <li><a href="/resources.php" class="<?= is_active('resources.php', $currentPage); ?>">Resources</a></li>
                <li><a href="contact.php" class="nav-contact-btn">Contact</a></li>
            </ul>
        </nav>
    </header>-->

    <main>
        <!-- The rest of your page content (Hero, About Us, etc.) remains here -->
        <!-- I have omitted it for brevity, but it should be the same as in my previous responses -->
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="container hero-content">
                <!--add-on_001-->
                <div class="adept-hero-background" style="background-image:url('/Infodata/africanized.webp')"></div>
                        <div class="adept-hero-overlay"></div>
                <!--add-on_001-->
                <div class="hero-text">
                    <h1>Master Project Management <span class="highlight"></span></h1>
                    <p>Learn powerful methodologies like Agile, Scrum, and Lean Leadership using our fully-featured training programs.</p>
                    <a href="catalog.php" class="btn-primary">APPLY NOW!</a>
                </div>
                <div class="hero-image">
                    <img src="/Infodata/africanized.webp" alt="Professional woman smiling in a bright office environment">
                </div>
            </div>
        </section>

        <!-- About Us / Features Section -->
        <section class="about-us"  
        <!--add-on_001-->
                <div class="adept-hero-background" style="background-image:url('/Infodata/africanized.webp')"></div>
                        <div class="adept-hero-overlay"></div>
                <!--add-on_001-->
    >
            <div class="container" >
                <div class="section-title">
                    <h2>About Us</h2>
                    <p>Empower your team with our flexible and comprehensive training solutions.</p>
                </div>
                <div class="features-grid">
                     <div class="feature-card">
                        <i class="fas fa-sitemap feature-icon"></i>
                        <h3>Corporate Training Solutions</h3>
                        <p>Tailored programs to meet your organization's specific goals and challenges.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-user-graduate feature-icon"></i>
                        <h3>Individual Course Enrollment</h3>
                        <p>Access a wide range of courses to enhance your personal skills and career prospects.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-users feature-icon"></i>
                        <h3>Groups Enrollment</h3>
                        <p>Special packages and discounts available for group and team learning experiences.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- ... (All other sections like Popular Courses, Stats, Testimonials, Contact) ... -->
        <!-- Popular Courses Section -->
        <section class="popular-courses">
            <div class="container">
                <div class="section-title">
                    <p class="subtitle">POPULAR COURSES</p>
                    <h2>Our Most Popular And Trending Online Courses</h2>
                </div>
                <div class="courses-grid">
                    <!-- Course Card 1 -->
                    <div class="course-card">
                        <img src="review/ds/adept_online_training.webp" alt="Social Science and Humanities Course Thumbnail">
                        
                        <div class="course-info">
                            <div class="rating">★★★★☆</div>
                            <h3>Social Science and Humanities</h3>
                            <p>Explore practices for tackling today's global and social challenges.</p>
                            <div class="price">$15.00</div>
                            <a href="#" class="btn-secondary">Read More</a>
                        </div>
                    </div>
                    <!-- Course Card 2 -->
                    <div class="course-card">
                        <img src="review/ds/adept_corporate_training.webp" alt="Data Science and Software Course Thumbnail">
                        <div class="course-info">
                            <div class="rating">★★★★☆</div>
                            <h3>Data science and software</h3>
                            <p>Develop critical skills in data analysis, turning raw data into actionable insights.</p>
                            <div class="price">$30.00</div>
                            <a href="#" class="btn-secondary">Read More</a>
                        </div>
                    </div>
                    <!-- Course Card 3 -->
                    <div class="course-card">
                        <img src="review/ds/adept_human_resource.webp" alt="Programming and Masterclass Course Thumbnail">
                        <div class="course-info">
                            <div class="rating">★★★★★</div>
                            <h3>Project Management Masterclass</h3>
                            <p>Master the methodologies that drive project success from start to finish.</p>
                            <div class="price">$27.00</div>
                            <a href="#" class="btn-secondary">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Statistics Section -->
        <section class="stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                        <div class="stat-number">1500+</div>
                        <p>Professionals Trained</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                        <div class="stat-number">500+</div>
                        <p>Corporate Partners</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-number">45+</div>
                        <p>Countries Represented</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="testimonials">
            <div class="container">
                <div class="section-title">
                    <h2>Views of our guardians</h2>
                    <p>Feedback from professionals who have advanced their careers with us.</p>
                </div>
                <div class="testimonials-grid">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card">
                        <img src="/images/testimonials/Adept_Testimonial_003.jpg" alt="Photo of Brenda M." class="testimonial-avatar">
                        <blockquote>
                            “This course was excellent! The practical exercises helped solidify everything I learned.”
                        </blockquote>
                        <cite>
                            <strong>Brenda M.</strong>
                            <span>Project Manager, Oxyfam Corp</span>
                        </cite>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="testimonial-card">
                        <img src="/images/testimonials/Adept_Testimonial_002.jpg" alt="Photo of Alex P." class="testimonial-avatar">
                        <blockquote>
                            “Highly recommended! The instructors are true experts and genuinely supportive.”
                        </blockquote>
                        <cite>
                            <strong>Alex P.</strong>
                            <span>Data Analyst, Tech Solutions</span>
                        </cite>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact">
            <div class="container contact-container">
                <div class="contact-image-area">
                    <!-- Image of a person using a laptop -->
                </div>
                <div class="contact-form-area">
                    <h3>CONTACT US!</h3>
                    <p>From K-12</p>
                    <form action="your-form-handler.php" method="POST">
                        <input type="text" name="fullName" placeholder="Full Name" required>
                        <input type="email" name="email" placeholder="Email Address" required>
                        <input type="tel" name="phone" placeholder="Phone Number">
                        <input type="text" name="state" placeholder="State">
                        <button type="submit" class="btn-primary">Send Message</button>
                        <p class="or-call">Or call us (925) 699-4664</p>
                    </form>
                </div>
            </div>
        </section>

    
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <p>Copyright &copy; <?php echo date("Y"); ?> all rights reserved Adept Training Center</p>
        </div>
    </footer>
    
    <!-- JSON-LD and other scripts remain here -->

</body>
</html>