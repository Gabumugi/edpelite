<?php
// ======================================================== //
//      FINAL, SEO OPTIMIZED faq.php
// ======================================================== //

// --- SEO Metadata ---
$page_title = "Frequently Asked Questions (FAQ) | Adept Training Center";
$page_meta_description = "Find answers to common questions about course registration, payment, certifications, and technical support at Adept Training Center. Get the help you need, fast.";
$canonical_url = "https://www.adepteliteconsulting.com/faq.php";

// In a real application, you would fetch these from a database table `faqs`
$faqs = [
    ['category' => 'General', 'question' => 'What is Adept Training Center?', 'answer' => 'Adept Training Center is a premier provider of professional development courses, offering expert-led training both online and at various global locations to help individuals and organizations achieve their career and business goals.'],
    ['category' => 'General', 'question' => 'Who are the instructors?', 'answer' => 'Our instructors are seasoned industry experts and certified professionals with extensive real-world experience in their respective fields. They are dedicated to providing practical, hands-on knowledge that you can apply immediately.'],
    ['category' => 'Registration', 'question' => 'How do I register for a course?', 'answer' => 'You can register directly from any course page. Simply click the "Enroll" button for an upcoming schedule or the "Register Now" button to open the registration modal. Follow the steps to fill in your details and complete the process.'],
    ['category' => 'Registration', 'question' => 'Can I register a group or my team?', 'answer' => 'Absolutely! For group enrollments, we recommend contacting us directly through our contact page or by emailing info@adepteliteconsulting.com for customized solutions and potential group discounts.'],
    ['category' => 'Payment', 'question' => 'What payment methods do you accept?', 'answer' => 'We accept payments via direct bank transfer, credit card (Visa, MasterCard), and mobile money. Details for payment will be provided on the invoice you receive after registration.'],
    ['category' => 'Courses', 'question' => 'Will I receive a certificate after completing a course?', 'answer' => 'Yes, all participants who successfully complete a course will receive a verifiable certificate of completion from Adept Training Center. For specific certification prep courses, we provide guidance on how to take the official exam from the issuing body (e.g., PMI, ISACA).'],
];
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
    <link rel="stylesheet" href="/css/faq.css"> 
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>
</head>
<body>
    <?php require "include/header1.php"; ?>
    
    <main class="faq-page">
        <section class="page-hero">
            <div class="page-container">
                <h1 class="page-hero__title">Frequently Asked Questions</h1>
                <p class="page-hero__subtitle">Have a question? We're here to help. Find answers to our most common inquiries below.</p>
            </div>
        </section>

        <section class="page-content-area">
            <div class="faq-container">
                <div class="faq-search-bar" role="search">
                    <label for="faq-search-input" class="sr-only">Filter frequently asked questions</label>
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="search" id="faq-search-input" placeholder="Type a keyword to filter questions...">
                </div>

                <div class="faq-accordion" id="faq-accordion">
                    <?php if (empty($faqs)): ?>
                        <p class="no-results">No FAQs are available at this time.</p>
                    <?php else: ?>
                        <?php foreach ($faqs as $faq): ?>
                            <div class="faq-item" data-category="<?= htmlspecialchars(strtolower($faq['category'])); ?>">
                                <button class="faq-question" aria-expanded="false" aria-controls="faq-answer-<?= $loop->index ?>">
                                    <span><?= htmlspecialchars($faq['question']); ?></span>
                                    <i class="fas fa-chevron-down" aria-hidden="true"></i>
                                </button>
                                <div class="faq-answer" role="region" id="faq-answer-<?= $loop->index ?>">
                                    <p><?= nl2br(htmlspecialchars($faq['answer'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="faq-contact-cta">
                    <h2>Still Have a Question?</h2>
                    <p>If you can't find the answer you're looking for, please don't hesitate to get in touch with our support team.</p>
                    <a href="/contact.php" class="cta-button">Contact Us</a>
                </div>
            </div>
        </section>
        
        <section class="join-us-section">
            <div class="join-us-container">
                <h2>Stay Ahead of the Curve</h2>
                <p>Join our community and get the latest articles, course updates, and industry insights delivered to your inbox.</p>
                <form class="newsletter-form">
                    <label for="newsletter-email" class="sr-only">Email for newsletter</label>
                    <input type="email" id="newsletter-email" placeholder="Enter your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </section>

        <section class="cta-section" style="--bg-image: url('/images/about/cta-background.jpg');">
             <div class="cta-container">
                <h2>Ready to Advance Your Career?</h2>
                <p>Our expert-led courses give you a competitive edge. Find the right program to achieve your professional goals.</p>
                <a href="/adept_programs.php" class="cta-button">
                    Explore All Programs <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>

    <?php require "include/footer.php"; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- PERFORMANCE FIX: Use 'defer' to prevent render-blocking -->
    <script src="/javascript/header.js" defer></script>
    <script src="/javascript/faq.js" defer></script>

    <!-- SEO FIX: UPGRADED JSON-LD TO INCLUDE FAQPAGE & BREADCRUMB SCHEMA -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "name": "Frequently Asked Questions about Adept Training Center",
      "mainEntity": [
        <?php foreach ($faqs as $index => $faq): ?>
        {
          "@type": "Question",
          "name": "<?= htmlspecialchars($faq['question']); ?>",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "<?= htmlspecialchars($faq['answer']); ?>"
          }
        }<?= ($index < count($faqs) - 1) ? ',' : '' ?>
        <?php endforeach; ?>
      ]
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
        "name": "Frequently Asked Questions"
      }]
    }
    </script>
</body>
</html>