// ======================================================== //
//      /javascript/about-us-page.js (Counter Animation)
// ======================================================== //

document.addEventListener("DOMContentLoaded", () => {
    
    // 1. Select the section and the counters
    const achievementsSection = document.querySelector('.achievements-section');
    const counters = document.querySelectorAll('.achievement-number');
    
    // 2. Configuration for the animation
    const animationDuration = 2000; // Total time in ms (2 seconds)
    let hasStarted = false; // Flag to ensure it only runs once

    // 3. The Counting Function
    const startCounting = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target'); // Get target number
            const frameRate = 20; // Update every 20ms
            const totalFrames = animationDuration / frameRate;
            const increment = target / totalFrames;
            
            let currentCount = 0;

            const updateCounter = () => {
                currentCount += increment;

                if (currentCount < target) {
                    // Format number (e.g., 15000 -> 15,000) using toLocaleString
                    counter.innerText = Math.ceil(currentCount).toLocaleString();
                    setTimeout(updateCounter, frameRate);
                } else {
                    // Ensure it ends exactly on the target
                    counter.innerText = target.toLocaleString(); 
                }
            };

            updateCounter();
        });
    };

    // 4. Intersection Observer (Trigger animation on scroll)
    const observerOptions = {
        root: null,
        threshold: 0.4 // Trigger when 40% of the section is visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasStarted) {
                startCounting();
                hasStarted = true; // Stop it from running again
                observer.unobserve(entry.target); // Stop watching the section
            }
        });
    }, observerOptions);

    // 5. Start watching the section
    if (achievementsSection) {
        observer.observe(achievementsSection);
    }
});