window.addEventListener('load', function() {
  const preloader = document.getElementById('preloader');
  const body = document.body;

  // Add 'hidden' class to fade out preloader
  preloader.classList.add('hidden');

  // Optional: Make body visible after preloader starts fading
  // This prevents content from appearing abruptly before preloader is gone
  // Adjust timing based on your preloader's fade-out duration
  setTimeout(() => {
       body.style.opacity = '1';
  }, 100); // Small delay ensures transition starts

  // Alternative (Simpler, no fade):
  // preloader.style.display = 'none';
  // body.style.opacity = '1'; // Make body visible immediately
// });


///document.addEventListener('DOMContentLoaded', () => {
  //  const statsSection = document.getElementById('stats-counters');
    //const counterNumbers = document.querySelectorAll('.counter-number');
    //let animationStarted = false; // Flag to prevent re-animating

    // Function to animate counter
    //const animateCount = (element, target) => {
      //  const duration = 2000; // Animation duration in milliseconds
        //let startValue = 0;
//        const finalValue = parseInt(target, 10); // Ensure target is an integer
  //      let startTime = null;
//
  //      const step = (timestamp) => {
    //        if (!startTime) startTime = timestamp;
      //      const progress = timestamp - startTime;
        //    const percentage = Math.min(progress / duration, 1); // Calculate progress (0 to 1)

            // Calculate the current value based on progress
          //  const currentValue = Math.floor(percentage * (finalValue - startValue) + startValue);

            // Update the element's text content, adding commas for readability
            //element.textContent = currentValue.toLocaleString();

            //if (percentage < 1) {
                // If animation is not complete, request next frame
              //  requestAnimationFrame(step);
           // } else {
                // Ensure final value is exactly the target, with formatting
             //   element.textContent = finalValue.toLocaleString();
            //}


            
        //};

        // Start the animation
      //  requestAnimationFrame(step);
   // };

    // --- Intersection Observer Setup ---
    //const observerCallback = (entries, observer) => {
       // entries.forEach(entry => {
            // If the section is intersecting (visible) and animation hasn't started
       //     if (entry.isIntersecting && !animationStarted) {
     //           animationStarted = true; // Set flag to true
     //          counterNumbers.forEach(counter => {
       //             const target = counter.getAttribute('data-target');
       //             counter.textContent = '0'; // Ensure starting from 0 visually
      //             animateCount(counter, target);
         //       });
                // Optional: Stop observing after animation starts to save resources
      //          observer.unobserve(entry.target);
     //      }
       // });
   // };

 //   const observerOptions = {
   //     root: null, // Use the viewport as the container
     //   threshold: 0.1 // Trigger when 10% of the element is visible
    //};

    // Create and start the observer
   // const observer = new IntersectionObserver(observerCallback, observerOptions);

    // Observe the stats section if it exists
   // if (statsSection) {
     //   observer.observe(statsSection);
   // } else {
     //   console.warn("Stats counter section not found (ID: stats-counters). Counter animation will not run.");
        // Optionally, you could run the animation immediately if the section isn't found
        // counterNumbers.forEach(counter => { /* ... call animateCount ... */ });
    //}
});