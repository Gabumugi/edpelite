// ======================================================== //
//      /javascript/header.js (Complete & Pure JS)
// ======================================================== //

document.addEventListener("DOMContentLoaded", function() {

    // --- 1. VARIABLES ---
    const hamburger = document.getElementById("hamburger-toggle");
    const mobileMenu = document.getElementById("main-menu-mobile");
    const bodyOverlay = document.getElementById("body-overlay");
    const mainHeader = document.getElementById("main-header");
    const submenuToggles = document.querySelectorAll('.submenu-toggle');

    // --- 2. MOBILE MENU TOGGLE LOGIC ---
    function toggleMobileMenu() {
        if (!hamburger || !mobileMenu) return;

        // Toggle Classes (Matches css/header.css)
        hamburger.classList.toggle("is-active");
        mobileMenu.classList.toggle("is-open");
        bodyOverlay.classList.toggle("is-visible");

        // Update ARIA for accessibility
        const expanded = hamburger.classList.contains("is-active");
        hamburger.setAttribute("aria-expanded", expanded);

        // Lock Body Scroll
        document.body.style.overflow = expanded ? "hidden" : "";
    }

    // Event Listeners for Menu
    if (hamburger) hamburger.addEventListener("click", toggleMobileMenu);
    if (bodyOverlay) bodyOverlay.addEventListener("click", toggleMobileMenu);


    // --- 3. MOBILE ACCORDION (Submenus) ---
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const parentLi = this.parentElement;
            const submenu = this.nextElementSibling;
            const icon = this.querySelector('i');

            // Option: Close other open menus (Accordion behavior)
            document.querySelectorAll('.has-submenu').forEach(item => {
                if (item !== parentLi && item.classList.contains('open')) {
                    item.classList.remove('open');
                    item.querySelector('.submenu').style.maxHeight = null;
                    item.querySelector('i').style.transform = 'rotate(0deg)';
                }
            });

            // Toggle Current Menu
            parentLi.classList.toggle('open');
            this.classList.toggle('active');

            // Smooth Height Animation
            if (submenu.style.maxHeight) {
                submenu.style.maxHeight = null; // Close
                icon.style.transform = 'rotate(0deg)';
            } else {
                submenu.style.maxHeight = submenu.scrollHeight + "px"; // Open to exact height
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });


    // --- 4. STICKY HEADER (Hide on Scroll Down) ---
    let lastScrollTop = 0;
    const delta = 5; // Sensitivity threshold

    window.addEventListener("scroll", function() {
        if (!mainHeader) return;
        
        let currentScroll = window.pageYOffset || document.documentElement.scrollTop;
        
        // Make sure they scroll more than delta
        if (Math.abs(lastScrollTop - currentScroll) <= delta) return;

        // If scrolled down and past the header height
        if (currentScroll > lastScrollTop && currentScroll > mainHeader.offsetHeight) {
            // Scroll Down -> Hide
            mainHeader.style.top = `-${mainHeader.offsetHeight}px`; 
        } else {
            // Scroll Up -> Show
            mainHeader.style.top = "0";
        }
        
        lastScrollTop = currentScroll;
    });
});