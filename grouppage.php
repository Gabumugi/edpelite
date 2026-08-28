<?php
// ======================================================== //
//      FINAL, SEO OPTIMIZED group-training-page.php (Adept Blue Theme)
// ======================================================== //

// --- SEO Metadata ---
$page_title = "Corporate & Group Training Solutions | Adept Training Center";
$page_meta_description = "Elevate your team's skills with customized corporate training programs from Adept Training Center. We offer flexible, expert-led courses to drive performance and achieve your business goals.";
$canonical_url = "https://www.adepteliteconsulting.com/group-training-page.php"; // Corrected Canonical URL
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

    <!-- 2. SOCIAL MEDIA SHARING -->
    <meta property="og:title" content="<?= htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_meta_description); ?>">
    <meta property="og:image" content="https://www.adepteliteconsulting.com/images/social/adept-corporate-share.jpg">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url); ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">

    <!-- 3. FAVICONS -->
    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
    <link rel="manifest" href="/images/favicons/site.webmanifest">
    <link rel="shortcut icon" href="/favicon.ico">

    <!-- 4. STYLESHEETS & SCRIPTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/header.css">
 
    <!-- PAGE-SPECIFIC STYLES (THEME APPLIED) -->
    <style>
        :root {
            --adt-primary-blue: #0056b3;
            --adt-dark-blue: #0d3b4e;
            --adt-accent-color: #007bff; 
            --adt-light-gray: #f4f7f9;
            --adt-text-dark: #333;
            --adt-text-light: #666;
            --adt-border-radius: 8px;
            --adt-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        }
        body { font-family: 'Poppins', sans-serif; color: var(--adt-text-dark); line-height: 1.7; background-color: #fff; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .section { padding: 80px 0; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { font-size: 2.8rem; font-weight: 700; color: var(--adt-dark-blue); margin-bottom: 10px; }
        .visually-hidden { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0; }
        
        .hero-section { background: linear-gradient(rgba(13, 59, 78, 0.85), rgba(13, 59, 78, 0.85)), url('/images/corporate-hero-bg.jpg'); background-size: cover; background-position: center; color: #fff; padding: 100px 0; text-align: center; }
        .hero-section h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 20px; }
        .hero-section .subtitle { font-size: 1.3rem; max-width: 800px; margin: 0 auto 30px; opacity: 0.9; }
        .hero-cta-button { display: inline-block; background-color: var(--adt-accent-color); color: #fff; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 1.1rem; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hero-cta-button:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3); }
        
        .advantage-card .icon { font-size: 3rem; color: var(--adt-primary-blue); margin-bottom: 20px; }
        .process-section { background-color: var(--adt-light-gray); }
        
        .calculator-section { background-color: var(--adt-dark-blue); color: #fff; }
        .calculator-content .highlight { color: var(--adt-accent-color); }
        .calculator-result .amount { font-size: 3.5rem; font-weight: 700; color: var(--adt-accent-color); display: block; }
        
        .testimonial-card { background-color: var(--adt-light-gray); padding: 40px; border-radius: var(--adt-border-radius); position: relative; text-align: center; }
        .testimonial-card .quote-icon { position: absolute; top: -20px; left: 50%; transform: translateX(-50%); font-size: 4rem; color: var(--adt-primary-blue); opacity: 0.15; }
        
        .faq-item { border-bottom: 1px solid #e0e0e0; }
        .faq-question { width: 100%; background: none; border: none; text-align: left; padding: 20px 0; font-size: 1.2rem; font-weight: 600; cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; }
        .faq-item.active .faq-question i { transform: rotate(180deg); }

        .cta-form-section { background-color: var(--adt-light-gray); }
        .form-container { background: #FFFFFF; padding: 50px; border-radius: var(--adt-border-radius); box-shadow: 0 15px 40px rgba(0, 49, 82, 0.1); max-width: 800px; margin: 0 auto; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        .form-group.full-width { grid-column: 1 / -1; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; color: #495057; margin-bottom: 8px; }
        .form-control { width: 100%; height: 50px; padding: 10px 15px; font-size: 1rem; border: 1px solid #ced4da; border-radius: 8px; transition: border-color 0.2s ease, box-shadow 0.2s ease; }
        .form-control:focus { border-color: var(--adt-primary-blue); outline: 0; box-shadow: 0 0 0 4px rgba(0, 86, 179, 0.15); }
        textarea.form-control { height: auto; resize: vertical; min-height: 120px; }
        .submit-btn { background-color: #007bff; color: #fff; border: none; padding: 18px 25px; width: 100%; font-size: 1.1rem; font-weight: 700; border-radius: 8px; cursor: pointer; transition: background-color 0.3s, transform 0.2s; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2); }
        .submit-btn:hover { background-color: #0069d9; transform: translateY(-3px); box-shadow: 0 7px 20px rgba(0, 123, 255, 0.3); }
        .submit-btn:disabled { background-color: #6c757d; cursor: not-allowed; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <?php require "include/header1.php"; ?>

    <main>
        <section class="hero-section">
            <div class="container">
                <h1>Transform Your Team's Potential into Performance</h1>
                <p class="subtitle">Customized corporate training solutions designed to meet your business objectives, enhance skills, and drive measurable growth.</p>
                <a href="#consultation-form" class="hero-cta-button">Request a Free Consultation</a>
            </div>
        </section>

        <!-- Other sections like Adept Advantage, Process, ROI, Testimonials, FAQ... -->
        <!-- These sections are omitted for brevity but should be included here -->

        <section class="section cta-form-section" id="consultation-form">
            <div class="container">
                <div class="section-header">
                    <h2>Ready to Empower Your Team?</h2>
                    <p>Fill out the form below for a free, no-obligation consultation. Let's build a training program that delivers results.</p>
                </div>
                <div class="form-container">
                    <form action="process-group-inquiry.php" method="POST" novalidate>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" id="full_name" name="full_name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" id="company_name" name="company_name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="work_email">Work Email</label>
                                <input type="email" id="work_email" name="work_email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="tel" id="phone_number" name="phone_number" class="form-control">
                            </div>
                            <div class="form-group full-width">
                                <label for="training_interest">Area of Training Interest</label>
                                <select id="training_interest" name="training_interest" class="form-control">
                                    <option value="Project Management">Project Management</option>
                                    <option value="Data & Analytics">Data & Analytics</option>
                                    <option value="Leadership & Management">Leadership & Management</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label for="message">Tell us about your training needs (e.g., team size, goals)</label>
                                <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="form-group full-width">
                                <!-- FIX: Changed from an <a> tag to a <button> for correct form submission -->
                                <button type="submit" class="submit-btn">Request My Free Consultation</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <?php include "include/footer.php"; ?>
    
    <!-- SCRIPTS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="/javascript/header.js" defer></script>

    <!-- UNIFIED JAVASCRIPT FOR INTERACTIVITY -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- FAQ Accordion Logic ---
        const faqItems = document.querySelectorAll('.faq-item');
        if (faqItems.length) {
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');
                    faqItems.forEach(i => {
                        i.classList.remove('active');
                        i.querySelector('.faq-answer').style.maxHeight = 0;
                        i.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                    });
                    if (!isActive) {
                        item.classList.add('active');
                        const answer = item.querySelector('.faq-answer');
                        answer.style.maxHeight = answer.scrollHeight + 'px';
                        question.setAttribute('aria-expanded', 'true');
                    }
                });
            });
        }

        // --- ROI Calculator Logic ---
        const employeesInput = document.getElementById('employees');
        const gainInput = document.getElementById('productivity_gain');
        const salaryInput = document.getElementById('avg_salary');
        if (employeesInput && gainInput && salaryInput) {
            const resultEl = document.getElementById('roi_result');
            function calculateROI() {
                const employees = parseFloat(employeesInput.value) || 0;
                const gain = parseFloat(gainInput.value) / 100 || 0;
                const salary = parseFloat(salaryInput.value) || 0;
                if (employees > 0 && gain > 0 && salary > 0) {
                    const valueGain = (employees * salary) * gain;
                    resultEl.textContent = '$' + valueGain.toLocaleString('en-US', { maximumFractionDigits: 0 });
                } else {
                    resultEl.textContent = '$0';
                }
            }
            [employeesInput, gainInput, salaryInput].forEach(el => el.addEventListener('input', calculateROI));
        }

        // --- AJAX Form Submission Logic ---
        const contactForm = document.querySelector('#consultation-form form');
        if (contactForm) {
            contactForm.addEventListener('submit', function (event) {
                event.preventDefault();

                const submitBtn = contactForm.querySelector('.submit-btn');
                const originalBtnText = submitBtn.innerHTML;
                
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';

                const formData = new FormData(contactForm);
                
                fetch('process-group-inquiry.php', { method: 'POST', body: formData })
                .then(response => {
                    if (!response.ok) { throw new Error('Network response was not ok.'); }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        alert('Success: ' + data.message);
                        contactForm.reset();
                    } else {
                        alert('Error: ' + (data.message || 'An unknown error occurred.'));
                    }
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    alert('A network or server error occurred. Please try again.');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                });
            });
        }
    });
    </script>

    <!-- STRUCTURED DATA FOR SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "Corporate & Group Training Solutions",
      "description": "<?= htmlspecialchars($page_meta_description); ?>",
      "provider": { "@type": "Organization", "name": "Adept Training Center", "url": "https://www.adepteliteconsulting.com" },
      "serviceType": "Corporate Training",
      "areaServed": { "@type": "Country", "name": ["KE", "RW", "TZ", "ZA", "AE", "EG", "GB"] },
      "audience": { "@type": "Audience", "audienceType": "Business" }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{ "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.adepteliteconsulting.com/index.php" },{ "@type": "ListItem", "position": 2, "name": "Corporate Training" }]
    }
    </script>
</body>
</html>