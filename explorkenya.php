<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

     <link rel="stylesheet" href="css/style.css">
     <!--  -->
     <link rel="stylesheet" href="css/headaz1.css">
     <link rel="stylesheet" href="css/footaz.css">
    

    <title>Explore Kenya </title>
    <!-- Font Awesome (Optional, if you use icons not shown in this basic example) -->
     <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous"></script> 

    <style>
        /* === GLOBAL RESETS & BASE STYLES === */
     <style>
        /* === GLOBAL Styles & Font Imports === */
        @import url('https://fonts.googleapis.com/css2?family=Lobster&family=Roboto:wght@400;500;700&display=swap');
        /* === Previous CSS (Global, Variables, Grid, etc. - Keep those) === 
@import url('https://fonts.googleapis.com/css2?family=Lobster&family=Roboto:wght@400;500;700&display=swap');*/

        :root {
            --primary-color: #0056b3; /* Adept's blue */
            --artistic-font: 'Lobster', cursive;
            --body-font: 'Roboto', sans-serif;
            --card-accent-color: #ffc107; /* Yellow for duration */
            --card-text-light:#0056b3 ; /* #ffffff; */
            --card-text-dark: #0056b3 ;/*#212529;*/
        }

        html {
            box-sizing: border-box;
            font-size: 16px;
        }
        *, *::before, *::after {
            box-sizing: inherit;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--body-font);
            line-height: 1.6;
            background-color: #f4f7f9; /* Light page background */
            background-image: url('');
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        a {
            text-decoration: none;
            color: var(--primary-color);
        }
        a:hover {
            text-decoration: underline;
        }

        .container {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Preloader Styles (Keep if you're using it) 
        #preloader {
            position: fixed;
            left: 0;
            top: 0;
            z-index: 99999;
            width: 100%;
            height: 100%;
            overflow: visible;
            background: #fff url('images/preloader.gif') no-repeat center center; Replace with your preloader gif if any 
        }
        #preloader .spinner { 
            border: 8px solid #f3f3f3;
            border-top: 8px solid var(--primary-color);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -30px;
            margin-top: -30px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        */


        /* Page Title Bar / Button Container */
        .page-title-bar {
            background-color: #e9ecef; /* Lighter background for button area */
            padding: 20px 0;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }
        .button_container { /* Assuming this is inside .page-title-bar based on your HTML */
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }
        .Courses_buttons {
            padding: 8px 18px;
            font-size: 0.9rem;
            font-weight: 500;
            color:#0056b3 ;/* #495057;*/
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .Courses_buttons:hover,
        .Courses_buttons.active { /* Add .active class to current filter button */
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }


        /* === COURSE LISTING SECTION === */
        .course-listing-page { /* Changed from -section for consistency */
            padding: 40px 0;
        }

        /* === COURSE GRID === */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        /* === COURSE GRID (adjust minmax for the card's min-width) === */
/* === COURSE GRID (adjust minmax for the card's min-width) === */
.course-grid {
    display: grid;
    /* The min in minmax should align with your smallest desired card width */
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* START with a more reasonable min */
    gap: 20px; /* Adjust gap */
}
/* === Animated Floating Course Card === */
.course-card.animated-floating-box {
    background-color:rgba(0, 86, 179, 0.30); /*#ccc;  Fallback */
    border-radius: 10px; /* Slightly smaller radius */
    box-shadow: 0 5px 15px rgba(0, 128, 0, 0.17);
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    min-height: 200px; /* Start with a reasonable height, will adjust */
    background-size: cover;
    background-position: center;
    display: flex; /* To make the link wrapper fill it */
}

.course-card.animated-floating-box:hover {
    transform: translateY(-7px) scale(1.02);
    box-shadow: 0 10px 25px rgba(0, 128, 0, 0.1);
}

.card-link-wrapper {
    display: flex; /* Use flex to control inner content better */
    flex-direction: column; /* Stack duration, content vertically initially */
    width: 100%;
    height: 100%;
    text-decoration: none;
    color: inherit;
    position: relative; /* For absolute children */
    overflow: hidden;
}

/* Gradient overlay */
.card-link-wrapper::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to top, rgba(0,86,179,0.45) 0%, rgba(0,86,179,0.1) 60%, rgba(0,86,179,0) 90%);
    z-index: 1;
    border-radius: inherit;
}

/* --- Slanted Duration --- */
.card-duration {
    position: absolute;
    top: 30px;    /* Adjust */
    right: -7px;  /* Adjust - this will be tricky at 100px width */
    background-color: var(--card-accent-color, #ffc107);
    color: var(--card-text-dark, #212529);
    padding: 3px 5px; /* Reduced padding */
    font-size: 0.8em;  /* Smaller font */
    font-weight: 700;
    transform: rotate(45deg);
    transform-origin: top right;
    z-index: 10;
    box-shadow: 2px 4px 8px rgba(0,86,179,0.06);
    white-space: nowrap;
    user-select: none;
}

/* --- Content Container --- */
.card-content {
    position: relative;
    z-index: 2; /* Above overlay */
    flex-grow: 1; /* Take remaining space */
    padding: 10px; /* Reduced padding */
    display: flex;
    flex-direction: column;
    justify-content: center; /* Center content vertically */
    align-items: center; /* Center content horizontally */
    text-align: center; /* Center all text within */
    overflow-y: auto; /* Add scroll if content overflows vertically at small sizes */
}

/* --- Artistic Course Title --- */
.card-title.artistic-font {
    font-family: sans-serif, arial, verdana, 'Times New Roman';
    font-size: 1em; /* Base size, will shrink in media query */
    color: #0056b3; /* Adept Blue  var(--card-text-light, #ffffff);*/
    line-height: 1.1;
    margin-top:20px!important ;
    margin-bottom: 5px; /* Space below title */
    width: 100%;
}

/* --- Card Subheading (formerly .cardz-content) --- */
.card-subheading {
    font-size: 0.7em; /* Base size, will shrink */
    color: #000000;/*#e0e0e0; /* Lighter text for subheading */
    line-height: 1.3;
    margin-bottom: 2px;
    font-style: italic; /* As in your HTML */
    max-height: 60px; /* Limit height, add overflow if needed or ellipsis */
    overflow: hidden; /* Hide overflowing text */
    /* text-overflow: ellipsis; /* For single line */
    /* For multi-line ellipsis (more complex, often needs JS or specific line-clamp CSS) */
    /* display: -webkit-box; */
    /* -webkit-line-clamp: 3; /* Number of lines to show */
    /* -webkit-box-orient: vertical; */
}

/* --- "Click to View" CTA --- */
.card-cta {
    /* position: absolute; /* Removing absolute to allow it to flow in flex */
    /* bottom: 10px; */
    /* left: 10px; */
    margin-top: auto; /* Pushes it to the bottom of the flex container (.card-content) */
    font-size: 0.7em; /* Base size */
    color: #f0f0f0;
    font-weight: 500;
    background-color: rgba(0, 0, 0, 0.3);
    padding: 4px 8px;
    border-radius: 3px;
    z-index: 2;
    align-self: flex-start; /* Align to the left if text-align on parent is center */
}

.course-card.animated-floating-box:hover .card-cta {
    background-color: var(--primary-color, #0056b3);
    color: white;
}


/* Add this to your existing CSS */

/* ... (All your previous CSS for .course-grid, .course-card, etc.) ... */

.course-card.hidden-course {
    display: none !important; /* Hide cards not on the current page */
}

.pagination-controls {
    text-align: center;
    margin-top: 40px;
    margin-bottom: 20px;
}

.pagination-btn {
    background-color: var(--primary-color, #0056b3);
    color: white;
    border: none;
    padding: 10px 20px;
    margin: 0 5px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 0.95em;
    transition: background-color 0.2s ease;
}

.pagination-btn:hover:not(:disabled) {
    background-color: var(--primary-hover-color, #00418a);
}

.pagination-btn:disabled {
    background-color: #ccc;
    cursor: not-allowed;
    opacity: 0.7;
}

#pageInfo {
    margin: 0 15px;
    font-size: 0.95em;
    color: #555;
    vertical-align: middle;
}

/* === MEDIA QUERIES === */
/* Start with a default that looks okay, then adjust for smaller sizes */

/* Medium devices (tablets, smaller desktops) */
@media (max-width: 992px) {
    .course-grid {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); /* Smaller min */
        gap: 15px;
    }
    .course-card.animated-floating-box {
        min-height: 220px;
    }
    .card-title.artistic-font {
        font-size: 1.2em;
    }
     .card-subheading {
        font-size: 0.65em;
        max-height: 50px;
    }
    .card-duration {
        font-size: 0.55em;
        padding: 2px 20px;
        right: -20px;
        top: 6px;
    }
    .card-cta {
        font-size: 0.65em;
    }
}

/* Small devices (landscape phones, large portrait phones) */
@media (max-width: 767px) {
    .course-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); /* Even smaller min */
    }
    .course-card.animated-floating-box {
        min-height: 180px; /* Adjust height */
        border-radius: 8px;
    }
    .card-content {
        padding: 8px;
    }
    .card-title.artistic-font {
        font-size: 1em; /* Smaller title */
        line-height: 1.1;
        margin-bottom: 3px;
    }
    .card-subheading {
        font-size: 0.6em;
        line-height: 1.2;
        margin-bottom: 5px;
        max-height: 40px; /* Further restrict height */
    }
    .card-duration {
        font-size: 0.5em;
        padding: 2px 15px;
        right: -15px; /* Adjust slant position */
        top: 5px;
    }
    .card-cta {
        font-size: 0.6em;
        padding: 3px 6px;
        /* Making CTA absolute again for very small sizes for precise control */
        position: absolute;
        bottom: 8px;
        left: 8px;
    }
}

/* Targetting the very small card width (around 100px-150px if auto-fit produces it) */
/* This media query might not be hit if minmax(180px, 1fr) is the smallest grid column size */
/* If you truly want cards to go down to 100px, the grid minmax above needs to be smaller too e.g. minmax(100px, 1fr) */
@media (max-width: 400px) { /* Example for when cards get really small */
    .course-grid {
        /* If you want to ensure cards can be 100px wide, change minmax here */
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    }
    .course-card.animated-floating-box {
        min-height: 150px; /* Very compact height */
        border-radius: 6px;
    }
    .card-content {
        padding: 5px;
    }
    .card-title.artistic-font {
        font-size: 0.8em; /* Very small artistic font */
        line-height: 1;
    }
    .card-subheading {
        font-size: 0.5em;
        line-height: 1.1;
        /* Consider hiding subheading at this size if too cramped */
        display: none; 
        max-height: 25px;
    }
    .card-duration {
        /* May need to hide duration or make it extremely small */
        font-size: 0.4em;
        padding: 1px 2.5px;
        right: -50px;
        top: 55px;
        /* Or display: none; */
    }
    .card-cta {
        font-size: 0.5em;
        padding: 2px 4px;
        bottom: 5px;
        left: 5px;
        /* Or display: none; */
    }
}

    </style>

</head>
<body>


    <!-- Preloader Start -->
    <div id="preloader">
        <div class="spinner"></div>
    </div>
    <!-- Preloader End -->

<?php require "include/header1cent.php"; ?>

   

    <!----><header class="site-header">
        <div class="container">
 
        
            <h1>Explore Kenya</h1>


            <!--<nav>
                <a href="#">Home</a> | <a href="#">About</a> | <a href="#">Courses</a> | <a href="#">Contact</a>
            </nav>-->

        </div>
    </header>


  

    <main class="course-listing-page" style="background-image:;">

        <div class="container">

            <section class="course-grid" id="courseGrid">

                               



<!-- Card 1 (album gallery, expanding 12 pics at a time on mouseover) -->

<div class="course-card animated-floating-box explorable-gallery-card">
    <!-- Background image can be set here or on .card-link-wrapper if overlay is used -->
    <a href="explorkenya.php" class="card-link-wrapper"
       style="background-image: url('images/kenya-teaser-thumbnail.jpg');">
        <!-- Teaser content visible before hover -->
        <div class="card-teaser-content">
            <!--<span class="card-duration">5 Days</span>
            <div class="card-main-text">
                <h4 class="card-title artistic-font">Kenya</h4>
                <p class="card-subheading">Magical Safaris</p>
            </div>
            <span class="card-cta hover-cta-text">Hover to Explore Gallery</span>-->
        </div>

        <!-- Hidden Gallery - Revealed on Hover -->
        <div class="hover-image-gallery">
            <div class="gallery-grid-preview">
                <!-- Add 9-12 images for the gallery -->
                <img src="images/kenya/gallery/im1.jpg" alt="Kenya Scene 1">
                <img src="images/kenya/gallery/im2.jpg" alt="Kenya Scene 2">
                <img src="images/kenya/gallery/im3.jpg" alt="Kenya Scene 3">
                <img src="images/kenya/gallery/im4.jpg" alt="Kenya Scene 4">
                <img src="images/kenya/gallery/im5.jpg" alt="Kenya Scene 5">
                <img src="images/kenya/gallery/im6.jpg" alt="Kenya Scene 6">
                <img src="images/kenya/gallery/im7.jpg" alt="Kenya Scene 7">
                <img src="images/kenya/gallery/im8.jpg" alt="Kenya Scene 8">
                <img src="images/kenya/gallery/im9.jpg" alt="Kenya Scene 9">
                <!-- Optional: Add up to 12 images 
                 <img src="images/kenya/gallery/im10.jpg" alt="Kenya Scene 10">
                 <img src="images/kenya/gallery/im11.jpg" alt="Kenya Scene 11">
                 <img src="images/kenya/gallery/im12.jpg" alt="Kenya Scene 12">-->
            </div>
            <!--<div class="gallery-view-more">
                Click anywhere to visit Kenya page
            </div>-->
        </div>
    </a>
</div>

    
<!-- Card 1 (album gallery,expandin 12 pics at a time on mouse oover) -->

             
               
            </section>

         

        </div>
    </main>

        <?php require "include/footer.php"; ?> 

        <script type="text/javascript">
        

document.addEventListener('DOMContentLoaded', function() {
    const courseGrid = document.getElementById('courseGrid');
    if (!courseGrid) {
        console.error('Course grid not found!');
        return;
    }

    const courseCards = Array.from(courseGrid.getElementsByClassName('course-card'));
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    const pageInfo = document.getElementById('pageInfo');

    const itemsPerPage = 8;
    let currentPage = 1;
    const totalItems = courseCards.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);

    function displayPage(page) {
        currentPage = page;
        const startIndex = (page - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;

        courseCards.forEach((card, index) => {
            if (index >= startIndex && index < endIndex) {
                card.classList.remove('hidden-course');
            } else {
                card.classList.add('hidden-course');
            }
        });

        updatePaginationControls();
    }

    function updatePaginationControls() {
        if (pageInfo) {
            pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
        }

        if (prevPageBtn) {
            prevPageBtn.disabled = currentPage === 1;
        }

        if (nextPageBtn) {
            nextPageBtn.disabled = currentPage === totalPages;
        }
    }

    if (prevPageBtn) {
        prevPageBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                displayPage(currentPage - 1);
            }
        });
    }

    if (nextPageBtn) {
        nextPageBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                displayPage(currentPage + 1);
            }
        });
    }

    // Initial display
    if (totalItems > 0) {
        displayPage(1);
    } else {
        if (pageInfo) pageInfo.textContent = "No courses to display.";
        if (prevPageBtn) prevPageBtn.style.display = 'none';
        if (nextPageBtn) nextPageBtn.style.display = 'none';
    }
});
        </script>   

    <script src="javascript/script.js"></script>
    <script src="javascript/adeptinstitute.js"></script>
    <script src="javascript/instituters.js"></script>
    <script src="assets/js/main.js"></script>
    
</body>
</html>