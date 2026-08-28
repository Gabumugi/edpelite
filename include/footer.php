<!-- 1. FLOATING ACTION BUTTONS -->
<a href="https://wa.me/254722527682" class="adt-fab adt-fab--whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Chat via WhatsApp">
    <i class="fab fa-whatsapp" aria-hidden="true"></i>
</a>
<button class="adt-fab adt-fab--scroll-top" id="scrollToTopBtn" aria-label="Scroll to top">
    <i class="fas fa-arrow-up" aria-hidden="true"></i>
</button>

<!-- 2. DRAGGABLE VIRTUAL ASSISTANT CHAT WIDGET -->
<div class="adt-chat-widget is-draggable" id="chatWidget">
    <button class="adt-fab adt-fab--chat" id="chatButton" role="button" aria-label="Open Chat Assistant" aria-expanded="false">
        <i class="fas fa-headset icon-closed" aria-hidden="true"></i>
        <i class="fas fa-times icon-opened" aria-hidden="true"></i>
    </button>
    <div class="adt-chat-callout" id="chatCallout">Ask me about Adept!</div>
    <div class="adt-chat-window" id="chatWindow">
        <div class="adt-chat-header">
            <div class="adt-chat-avatar"><img src="/images/blog/chat-avatar.png" alt="Adept virtual assistant avatar"></div>
            <div class="adt-chat-info"><span class="adt-chat-title">Adept Assistant</span><span class="adt-chat-status">Online</span></div>
        </div>
        <div class="adt-chat-body" id="chatBody"><!-- Messages populated by JS --></div>
        <div class="adt-chat-quick-replies" id="quickReplies"><!-- Quick replies populated by JS --></div>
        <div class="adt-chat-footer">
            <input type="text" id="chatInput" placeholder="Type your message..." aria-label="Chat message input">
            <button id="chatSendBtn" aria-label="Send Message"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
        </div>
    </div>
</div>

<!-- 3. MAIN SITE FOOTER -->
<footer class="adt-site-footer">
    <div class="adt-container">
        <div class="adt-footer-main">

            <!-- About Column -->
            <div class="adt-footer-column">
                <img src="/img/team/Adept_Elite_Logo.png" alt="Adept Training Center Logo" class="adt-footer-logo">
                <p class="adt-footer-about-text">Empowering professionals across the globe with high-quality, practical training designed for real-world success.</p>
            </div>

            <!-- Quick Links Column -->
            <div class="adt-footer-column">
                <h4>Quick Links</h4>
                <!-- SEO: Use <nav> for semantic navigation blocks -->
                <nav aria-label="Footer Quick Links">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="adept_programs.php">All Programs</a></li>
                        <li><a href="https://accounts.ecitizen.go.ke/en" target="_blank" rel="noopener noreferrer">Apply Kenya Visa</a></li>
                        <li><a href="adept_blog.php">Our Blog</a></li>
                        <li><a href="about_us.php">About Us</a></li>
                    </ul>
                </nav>
            </div>

            <!-- Connect With Us Column -->
            <div class="adt-footer-column">
                <h4>Connect With Us</h4>
                <address>
                    <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Nairobi, Kenya.</p>
                    <p><i class="fas fa-phone-alt" aria-hidden="true"></i> <a href="tel:+254722527682">(+254) 722-527-682</a></p>
                    <!-- SEO: Use a mailto: link for email addresses -->
                    <p><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:info@adepteliteconsulting.com">info@adepteliteconsulting.com</a></p>
                </address>
                <br>
                <div class="social-media-icons">
                    <a href="https://www.facebook.com/profile.php?id=61578905841861" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                    <a href="https://studio.youtube.com/channel/UCo76AH5dEbP3giM3oDs_ohA" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                    <a href="https://www.linkedin.com/company/adept-training-center/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                </div>
            </div>

            <!-- Newsletter Column -->
            <div class="adt-footer-column">
                <h4>Stay Updated</h4>
                <p>Subscribe for the latest course announcements and offers.</p>
                <form class="adt-newsletter-form" role="form" aria-label="Newsletter subscription">
                    <input type="email" placeholder="Your Email Address" required aria-label="Email Address for newsletter">
                    <button type="submit" aria-label="Subscribe to newsletter"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                </form>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="adt-footer-bottom">
            <div class="adt-copyright">© <span id="currentYear"></span> Adept Elite Consulting Center. All Rights Reserved.</div>
        </div>
    </div>
</footer>

<!-- ======================================================= -->
<!--         4. SCRIPTS & STYLES (NOW EXTERNAL)
/* ======================================================= -->

<!-- SEO BEST PRACTICE: Link to external CSS file for caching and performance -->
<link rel="stylesheet" href="/css/footer-styles.css">

<!-- SEO BEST PRACTICE: Link to external JS file and use 'defer' to prevent render-blocking -->
<script src="/javascript/footer-scripts.js" defer></script>


<!-- ======================================================= -->
<!--         5. SEO: JSON-LD STRUCTURED DATA
/* ======================================================= -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Adept Elite Consulting Center",
  "url": "https://www.adepteliteconsulting.com",
  "logo": "https://www.adepteliteconsulting.com/Infodata/Adept_Elite_Logode.png",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+254-722-527-682",
    "contactType": "customer service"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Nairobi",
    "addressCountry": "KE"
  },
  "sameAs": [
    "https://www.facebook.com/profile.php?id=61578905841861",
    "https://www.linkedin.com/company/adept-training-center/",
    "https://studio.youtube.com/channel/UCo76AH5dEbP3giM3oDs_ohA"
  ]
}
</script>