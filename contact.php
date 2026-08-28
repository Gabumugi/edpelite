<?php
// ======================================================== //
//      FINAL, SEO OPTIMIZED contact.php
// ======================================================== //
$page_title = "Contact Us | Adept Training Center";
$page_meta_description = "Get in touch with Adept Training Center. Contact us for course inquiries, group registration, support, or visit our office. We're here to help you advance your career.";
$canonical_url = "https://www.adepteliteconsulting.com/contact.php";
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
    <link rel="stylesheet" href="/css/contact.css"> 
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>
</head>
<body>
    <?php require "include/header1.php"; ?>
    
    <main class="contact-page-pro">
        
        <section class="contact-hero">
            <div class="contact-hero__content">
                <h1 class="contact-hero__title">Connect With Our <span>Experts</span></h1>
                <p class="contact-hero__subtitle">We're here to answer your questions and kick-start your professional learning journey.</p>
            </div>
        </section>

        <div class="contact-container">
            <div class="contact-info-grid">
                <div class="info-card">
                    <!-- ACCESSIBILITY FIX: Hide decorative icon -->
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                    <h2>OUR MAIN OFFICE</h2>
                    <p>1st Ave, Gigiri Suburbs,<br>Nairobi, Kenya.</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-phone-alt" aria-hidden="true"></i>
                    <h2>PHONE NUMBER</h2>
                    <p><a href="tel:+254722527682">+254 722 527 682</a></p>
                </div>
                <div class="info-card">
                    <i class="fas fa-building" aria-hidden="true"></i>
                    <h2>CORPORATE</h2>
                    <p><a href="/group-training-page.php">Request On-Site Training</a></p>
                </div>
                <div class="info-card">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <h2>EMAIL</h2>
                    <p><a href="mailto:info@adepteliteconsulting.com">info@adepteliteconsulting.com</a></p>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <h2 class="contact-form-title">Send Us a Message</h2>
                <form id="contact-form" action="/include/contact_action.php" method="POST" novalidate>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="contact-name" class="sr-only">Your Name</label>
                            <input type="text" class="form-control" id="contact-name" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="contact-email" class="sr-only">Your Email</label>
                            <input type="email" class="form-control" id="contact-email" name="email" placeholder="Your Email Address" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact-subject" class="sr-only">Subject</label>
                        <input type="text" class="form-control" id="contact-subject" name="subject" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-message" class="sr-only">Your Message</label>
                        <textarea class="form-control" id="contact-message" name="message" rows="5" placeholder="Your Message" required></textarea>
                    </div>
                    <div class="form-group text-center">
                         <button type="submit" class="cta-button">
                            <span class="btn-text">SEND MESSAGE</span>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        </button>
                    </div>
                    <div id="form-feedback" class="mt-3 text-center" role="alert"></div>
                </form>
            </div>
        </div>
        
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
    <script src="/javascript/contact-form.js" defer></script> <!-- Separated form logic -->
    
    <!-- SEO FIX: UPGRADED JSON-LD TO INCLUDE BREADCRUMBS & CONTACTPAGE SCHEMA -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ContactPage",
      "name": "Contact Adept Training Center",
      "description": "<?= htmlspecialchars($page_meta_description); ?>",
      "url": "<?= htmlspecialchars($canonical_url); ?>",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?= htmlspecialchars($canonical_url); ?>"
      },
      "publisher": {
        "@type": "Organization",
        "name": "Adept Training Center",
        "url": "https://www.adepteliteconsulting.com",
        "logo": "https://www.adepteliteconsulting.com/images/Adept_Training_Center_Logo.png",
        "contactPoint": {
          "@type": "ContactPoint",
          "telephone": "+254-722-527-682",
          "contactType": "Customer Service",
          "areaServed": "KE",
          "availableLanguage": "en"
        },
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "1st Ave, Gigiri Suburbs",
          "addressLocality": "Nairobi",
          "addressCountry": "KE"
        },
        "sameAs": [
          "https://www.facebook.com/YourProfile",
          "https://www.twitter.com/YourProfile",
          "https://www.linkedin.com/company/adept-training-center/"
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
        "name": "Contact Us"
      }]
    }
    </script>
</body>
</html>