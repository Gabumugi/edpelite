<?php
// ======================================================== //
//         PHP SCRIPT TO FETCH COURSE DATA                  //
// ======================================================== //
require 'include/db_connect.php'; // Connects to 'adept_programs' database


$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($course_id <= 0) {
    header("HTTP/1.0 400 Bad Request");
    die("Invalid course ID provided.");
}


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- 1. SEO: Optimized Title -->
    <title>Professional Training Courses | Project Management, Data & HR | Adept Training Center</title>

    <!-- 2. SEO: Compelling Meta Description -->
    <meta name="description" content="Explore Adept Training Center's comprehensive list of expert-led professional courses. Find programs in Project Management, Data Science, HR, Leadership, and more. Register online today!">

    <!-- 3. SEO: Relevant Keywords -->
    <meta name="keywords" content="professional training, corporate courses, online training, project management, data science, leadership, HR certification, Adept Training">

    <!-- 4. SEO: Canonical URL to prevent duplicate content -->
    <link rel="canonical" href="https://www.adepttrainingcenter.com/programs.php"> <!-- IMPORTANT: Replace with your actual domain -->

    <!-- 5. Social Media Sharing (Open Graph for Facebook, LinkedIn etc.) -->
    <meta property="og:title" content="Professional Training Courses | Adept Training Center">
    <meta property="og:description" content="Browse our extensive catalog of expert-led courses in Project Management, Data Science, HR, and more.">
    <meta property="og:image" content="https://www.adepttrainingcenter.com/images/social-sharing-adept.png"> <!-- IMPORTANT: Create and link to a shareable image -->
    <meta property="og:url" content="https://www.adepttrainingcenter.com/programs.php"> <!-- IMPORTANT: Replace with your actual domain -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Adept Training Center">

    <!-- 6. Social Media Sharing (Twitter Card) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Professional Training Courses | Adept Training Center">
    <meta name="twitter:description" content="Browse our extensive catalog of expert-led courses in Project Management, Data Science, HR, and more.">
    <meta name="twitter:image" content="https://www.adepttrainingcenter.com/images/social-sharing-adept.png"> <!-- IMPORTANT: Use the same shareable image -->

    <!-- 7. Favicon for Branding -->
    <link rel="icon" type="image/png" href="images/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" href="images/favicon/favicon.ico" sizes="any">
    <link rel="icon" href="images/favicon/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">

    <!-- 8. Performance: Consolidated CSS Files -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Combine your page.css, logoz.css, footaz.css, and headaz1.css into a single file -->
    <link rel="stylesheet" href="css/main.css"> 




    <link rel="stylesheet" href="page.css">
    
    <!--add-ons css-->
    <link rel="stylesheet" href="css/logoz.css">
     <link rel="stylesheet" href="css/footaz.css">
     <link rel="stylesheet" href="css/headaz1.css">
    <!--add-ons css

    /* ======================================= */
/* Styles for Floating WhatsApp Icon       */
/* ======================================= */-->


    
    <style>
 /* Style for the new expanding PDF viewer */
#pdf-viewer {
    width: 100%;
    height: 75vh;
    border: 1px solid #dee2e6;
}
</style>

</head>
<body>

     <!-- Preloader Start -->
    <div id="preloader">
        <div class="spinner"></div>
    </div>
    <!-- Preloader End -->

<?php require "include/header2prog.php"; ?>


    <!-- ======================================================== */
/*  SEO-OPTIMIZED & ACCESSIBLE COURSE SEARCH SECTION        */
/* ======================================================== */

 Use a <section> tag to define a major part of the page -->
<section class="adept-course-finder" aria-labelledby="course-finder-title">
    <div class="container my-4">
        <div class="card">
            
            <!-- Use a header element for better structure -->
            <header class="card-header text-center">
                <!-- This h2 is now the label for the whole section via aria-labelledby -->
                <h2 id="course-finder-title">Adept Training Institute Programs</h2>
            </header>

            <div class="card-body">
                <div class="form-group">
                    <!-- Added a <label> for accessibility, visually hidden but read by screen readers -->
                    <label for="search_box" class="sr-only">Search for Courses</label>
                    <input type="text" 
                           name="search_box" 
                           id="search_box" 
                           class="form-control" 
                           placeholder="Search here for courses by name, category, or keyword..."
                           aria-describedby="search-help">
                    <small id="search-help" class="form-text text-muted">
                        Begin typing to see results update automatically.
                    </small>
                </div>

                <!-- This div will be updated by JavaScript, so we inform assistive technologies -->
                <div class="table-responsive" 
                     id="dynamic_content" 
                     aria-live="polite" 
                     aria-atomic="true">
                    
                    <!-- It's good practice to have a loading state message here -->
                    <p>Loading available courses...</p>

                </div>
            </div><!-- /.card-body -->
        </div><!-- /.card -->
    </div><!-- /.container -->
</section><!-- /.adept-course-finder -->
    <!-- ================================================== -->
    <!-- Details & Registration Modal -->
    <!-- ================================================== -->
    <div class="modal fade" id="courseDetailModal" tabindex="-1" role="dialog" aria-labelledby="courseModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                

<!-- NEW MODAL HEADER WITH LOGO AND TITLE -->
<!-- ================================================================= -->
<!-- FINAL MODAL HEADER WITH TWO LOGOS -->
<!-- ================================================================= -->
<div class="modal-header d-flex justify-content-between align-items-center" style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">

    <!-- Left side: Main Logo and Titles -->
    <div class="d-flex align-items-center">
        <!-- Main Logo -->
        <img src="images/doorcurric.png" alt="Adept Training Center Logo" style="height: 40px; margin-right: 15px;">
        
        <!-- Titles -->
        <div>
            <h5 class="modal-title mb-0"><strong>Adept Training Center</strong></h5>
            <small class="text-muted" id="courseModalTitle">Course Information</small>
        </div>
    </div>

    <!-- Right side: Second Logo and Close Button -->
    <div class="d-flex align-items-center">
        <!-- Second Logo/Seal -->
        <img src="images/Adept_Curriculum_Development.png" alt="Accreditation Seal" style="height: 45px; margin-right: 20px;">
        
        <!-- Close Button -->
        <button type="button" class="close p-0" data-dismiss="modal" aria-label="Close" style="font-size: 2rem;">
            <span aria-hidden="true">×</span>
        </button>
    </div>
    
</div>                <div class="modal-body">
                    
<!-- ====== VIEW 1: CURRICULUM PDF VIEWER (SIDE-BY-SIDE) ============== -->
<!-- ====== VIEW 1: CURRICULUM & DETAILS (WITH EXPANDING PDF VIEWER) ============== -->
<div id="curriculumView">
    <!-- This part is ALWAYS visible -->
    <div class="details-panel">
        <h4 id="curriculumCourseName"></h4>
        <hr>
        
        <div class="row">
            <div class="col-md-6">
                <strong>Fee (Onsite):</strong> 
                <span class="h5 text-success">$<span id="curriculumCourseFeeOnsite">0.00</span></span>
            </div>
            <div class="col-md-6">
                <strong>Fee (Online):</strong> 
                <span class="h5 text-primary">$<span id="curriculumCourseFeeOnline">0.00</span></span>
                <small class="d-block text-muted">(20% Discount)</small>
            </div>
        </div>
        <div class="mt-2">
            <strong>Duration:</strong> 
            <span id="curriculumCourseDuration">N/A</span> Days
        </div>
        
        <hr>

        <!-- The EXPANDING Button -->
        <p>
            <button class="btn btn-outline-info btn-block" type="button" data-toggle="collapse" data-target="#pdfCollapseArea" aria-expanded="false" aria-controls="pdfCollapseArea">
                <span class="view-text">▼ Review Course Curriculum</span>
                <span class="hide-text" style="display:none;">▲ Hide Course Curriculum</span>
            </button>
        </p>

        <!-- This is the COLLAPSIBLE Area -->
        <div class="collapse" id="pdfCollapseArea">
            <div class="card card-body" style="background-color: #f8f9fa;">
                <p class="text-muted text-center">Loading curriculum PDF...</p>
                <iframe id="pdf-viewer" src="" frameborder="0" style="display:none;"></iframe>
            </div>
        </div>
        
        <hr>
        
        <!-- Main Action Buttons -->
        <div class="mt-4 text-right">
             <button type="button" class="btn btn-secondary" data-dismiss="modal">« Back to List</button>
             <button type="button" class="btn btn-primary" id="proceedToRegisterBtn">Proceed to Registration »</button>
        </div>
    </div>
</div>
<!-- ===== VIEW 2: REGISTRATION FORM (Initially Hidden) ===== -->
                    
                    <div id="registrationView" style="display: none;">
                        <div id="printableArea">
                            <div class="text-center mb-4">
                                <h4>ADEPT TRAINING CENTER</h4>
                                <h5>Registration Form</h5>
                            </div>
                            <form id="registrationForm">
                                
                                <h5 class="mt-4">Course Name: <span id="modal_course_name_display_1"></span></h5>
                                <input type="hidden" id="modal_course_id" name="course_id">
                                <input type="hidden" id="modal_base_fee" name="base_fee">
                                
                                <div class="form-group my-3 text-center">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="registration_type" id="type_onsite" value="Onsite">
                                        <label class="form-check-label" for="type_onsite"><strong>[ Onsite ]</strong></label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="registration_type" id="type_online" value="Online" checked>
                                        <label class="form-check-label" for="type_online"><strong>[ Online ]</strong></label>
                                    </div>
                                </div>
                                
                                <p><strong>Course Fees (per person):</strong> $<span id="modal_course_fee_display">0.00</span> USD</p>
                                
                                <!--add-ons-->
<!-- ========================================================= -->
<!-- NEW ROW WITH APPLICANT NAME AND CUSTOM COUNTRY DROPDOWN -->
<!-- ========================================================= -->
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="student_name">Name of Applicant</label>
            <input type="text" class="form-control" id="student_name" name="student_name" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Country of Citizenship</label>
            <div class="input-group">
                <div id="country-display-text" class="form-control" style="background-color: #e9ecef;">
                    Select Country...
                </div>
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                    <div class="dropdown-menu dropdown-menu-right w-100" id="country-dropdown">
                        <!-- Items are populated from the countryCodes object in JS -->
                    </div>
                </div>
            </div>
            <!-- Hidden input to store the selected country for form submission -->
            <input type="hidden" id="country_input" name="country" value="">
        </div>
    </div>
</div>

<hr>
                               
<!--add-ons-->
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
<!--add-ons-->
<label>Training Center (Onsite Only)</label>
<!-- This now looks like a regular input field -->
<div class="input-group">

 <div id="center-display-text" class="form-control" style="background-color: #e9ecef;">
            Select an Onsite Center...
                    </div>


        <div class="input-group-append">
            <!-- This is the dropdown toggle button with just an arrow -->
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
            <div class="dropdown-menu dropdown-menu-right w-100" id="center-dropdown">
                <a class="dropdown-item center-option" href="#" data-center-name="Nairobi" data-center-fee="0">Nairobi </a>
                <a class="dropdown-item center-option" href="#" data-center-name="Mombasa" data-center-fee="100">Mombasa</a>
                <a class="dropdown-item center-option" href="#" data-center-name="Pretoria" data-center-fee="250">Pretoria</a>
                <a class="dropdown-item center-option" href="#" data-center-name="Lagos" data-center-fee="300">Lagos </a>
                <a class="dropdown-item center-option" href="#" data-center-name="Cairo" data-center-fee="200">Cairo </a>
                <a class="dropdown-item center-option" href="#" data-center-name="Dubai" data-center-fee="500">Dubai </a>
                <a class="dropdown-item center-option" href="#" data-center--name="London" data-center-fee="650">London </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item center-option" href="#" data-center-name="Online" data-center-fee="0">Not Applicable / Online</a>
            </div>
        </div>

                    </div>
                </div>
                    </div>
                    </div>

                                <!--add-ons-->
                                
                                <div class="row">
                                    
                                       
                                <!--add-ons-->

                                       <!-- ========================================================= -->
<!-- NEW TRAINING CENTER SELECTION WITH DYNAMIC FEES -->
<!-- ========================================================= -->
<!-- ========================================================= -->
<!-- NEW CLEANER TRAINING CENTER SELECTION -->
<!-- ========================================================= -->
<div class="form-group">

    

    
    <div class="input-group">
        
    

    </div>
    <!-- Hidden inputs to store the selected values for calculation and submission -->
    <input type="hidden" id="training_center" name="training_center" value="Online">
    <input type="hidden" id="training_center_fee" value="0">
</div>
<hr>                                        <!--add-ons-->

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email_applicant">Email of Applicant</label>
                                            <input type="email" class="form-control" id="email_applicant" name="email_applicant" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="telephone">Telephone No.</label>
                                            <input type="tel" class="form-control" id="telephone" name="telephone" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" id="gender" name="gender" required>
                                                <option value="" disabled selected>-- Select Gender --</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Prefer not to say">Prefer not to say</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="organization_name">Name of Organisation</label>
                                            <input type="text" class="form-control" id="organization_name" name="organization_name">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Course Selected</label>
                                            <input type="text" class="form-control" id="modal_course_name_display_2" readonly style="background-color: #e9ecef;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Course ID</label>
                                            <input type="text" class="form-control" id="modal_course_id_display" readonly style="background-color: #e9ecef;">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="num_individuals">Number of Individuals</label>
                                    <input type="number" class="form-control" id="num_individuals" name="num_individuals" value="1" min="1" required>
                                </div>
                                <hr>
                                
                                <div class="form-group">
                                    <label for="total_fees_usd">Fees Total (USD)</label>
                                    <input type="text" class="form-control" id="total_fees_usd" name="total_fees_usd" readonly style="font-weight: bold; font-size: 1.2rem; background-color: #e9ecef;">
                                </div>

                                <div class="form-group">
                                    <label for="invoicing_email">Invoicing Email (if different from applicant's)</label>
                                    <input type="email" class="form-control" id="invoicing_email" name="invoicing_email" required>
                                </div>

                                <div class="modal-footer mt-4">
                                    <button type="button" class="btn btn-secondary" id="backToCurriculumBtn">« [BACK ]</button>
                                    <button type="button" class="btn btn-info" id="printRegFormBtn">[ PRINT ]</button>
                                    <button type="submit" class="btn btn-primary">[ SUBMIT ]</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer -->
<!--add-ons-whatssaapp-->

<a href="https://wa.me/254722527682" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!--add-ons-whatssaapp-->


    <div>.</div>
    <?php require "include/footer.php"; ?>
    <!-- footer -->

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <!-- Main Application Script -->
    <script>
    $(document).ready(function(){

    
    const countryCodes = {
    'Afghanistan': '+93','Albania': '+355', 'Algeria': '+213','Andorra': '+376','Angola': '+244',
    'Argentina': '+54','Armenia': '+374','Australia': '+61','Austria': '+43','Azerbaijan': '+994','Bahamas': '+1-242','Bahrain': '+973','Bangladesh': '+880','Barbados': '+1-246',
    'Belarus': '+375','Belgium': '+32', 'Belize': '+501', 'Benin': '+229', 'Bhutan': '+975',
    'Bolivia': '+591', 'Bosnia and Herzegovina': '+387', 'Botswana': '+267',
    'Brazil': '+55',   'Brunei': '+673', 'Bulgaria': '+359','Burkina Faso': '+226',
    'Burundi': '+257',  'Cambodia': '+855', 'Cameroon': '+237', 'Canada': '+1',
    'Cape Verde': '+238', 'Central African Republic': '+236', 'Chad': '+235',
    'Chile': '+56',  'China': '+86', 'Colombia': '+57', 'Comoros': '+269',
    'Congo, Democratic Republic of the': '+243', 'Congo, Republic of the': '+242',
    'Costa Rica': '+506',  'Croatia': '+385',  'Cuba': '+53', 'Cyprus': '+357',
    'Czech Republic': '+420', 'Denmark': '+45',  'Djibouti': '+253', 'Dominica': '+1-767',
    'Dominican Republic': '+1-809', 'Ecuador': '+593', 'Egypt': '+20', 'El Salvador': '+503',
    'Equatorial Guinea': '+240', 'Eritrea': '+291', 'Estonia': '+372','Eswatini': '+268',
    'Ethiopia': '+251','Fiji': '+679','Finland': '+358','France': '+33','Gabon': '+241',
    'Gambia': '+220','Georgia': '+995','Germany': '+49','Ghana': '+233','Greece': '+30',
    'Grenada': '+1-473','Guatemala': '+502','Guinea': '+224','Guinea-Bissau': '+245',
    'Guyana': '+592','Haiti': '+509','Honduras': '+504','Hungary': '+36','Iceland': '+354',
    'India': '+91','Indonesia': '+62','Iran': '+98','Iraq': '+964','Ireland': '+353',
    'Israel': '+972','Italy': '+39','Jamaica': '+1-876','Japan': '+81','Jordan': '+962',
    'Kazakhstan': '+7','Kenya': '+254','Kiribati': '+686','Kuwait': '+965','Kyrgyzstan': '+996',
    'Laos': '+856','Latvia': '+371','Lebanon': '+961','Lesotho': '+266','Liberia': '+231',
    'Libya': '+218','Liechtenstein': '+423','Lithuania': '+370','Luxembourg': '+352',
    'Madagascar': '+261','Malawi': '+265','Malaysia': '+60','Maldives': '+960',
    'Mali': '+223','Malta': '+356','Mauritania': '+222','Mauritius': '+230','Mexico': '+52',
    'Moldova': '+373','Monaco': '+377','Mongolia': '+976','Montenegro': '+382','Morocco': '+212',
    'Mozambique': '+258','Myanmar': '+95','Namibia': '+264','Nepal': '+977','Netherlands': '+31',
    'New Zealand': '+64','Nicaragua': '+505','Niger': '+227','Nigeria': '+234','North Korea': '+850','North Macedonia': '+389','Norway': '+47','Oman': '+968','Pakistan': '+92',
    'Palau': '+680','Palestine': '+970','Panama': '+507','Papua New Guinea': '+675',
    'Paraguay': '+595','Peru': '+51','Philippines': '+63','Poland': '+48','Portugal': '+351',
    'Qatar': '+974','Romania': '+40','Russia': '+7','Rwanda': '+250','Saint Kitts and Nevis': '+1-869','Saint Lucia': '+1-758','Saint Vincent and the Grenadines': '+1-784','Samoa': '+685','San Marino': '+378','Sao Tome and Principe': '+239','Saudi Arabia': '+966',
    'Senegal': '+221','Serbia': '+381','Seychelles': '+248','Sierra Leone': '+232','Singapore': '+65','Slovakia': '+421','Slovenia': '+386','Solomon Islands': '+677','Somalia': '+252',
    'South Africa': '+27','South Korea': '+82','South Sudan': '+211','Spain': '+34','Sri Lanka': '+94','Sudan': '+249','Suriname': '+597','Sweden': '+46','Switzerland': '+41','Syria': '+963','Taiwan': '+886','Tajikistan': '+992','Tanzania': '+255','Thailand': '+66','Timor-Leste': '+670','Togo': '+228','Tonga': '+676','Trinidad and Tobago': '+1-868',
    'Tunisia': '+216','Turkey': '+90','Turkmenistan': '+993','Tuvalu': '+688','Uganda': '+256',
    'Ukraine': '+380','United Arab Emirates': '+971','United Kingdom': '+44','United States': '+1','Uruguay': '+598','Uzbekistan': '+998','Vanuatu': '+678','Vatican City': '+379','Venezuela': '+58','Vietnam': '+84','Yemen': '+967','Zambia': '+260','Zimbabwe': '+263'
};    

        const countryDropdown = $('#country-dropdown');

for (const country in countryCodes) {
    let code = countryCodes[country];
    countryDropdown.append(
        `<a class="dropdown-item country-option" href="#" data-country-name="${country}" data-country-code="${code}">${country}</a>`
    );
}
        // --- Initial Data Load ---
        load_data(1);

        // --- Populate the custom country dropdown automatically ---

            

        // --- Function to fetch course list ---
        function load_data(page, query = '') {
            $.ajax({
                url: "fetchdata.php",
                method: "POST",
                data: { page: page, query: query },
                success: function(data) { $('#dynamic_content').html(data); },
                error: function() { $('#dynamic_content').html('<p class="text-danger">Failed to load course data.</p>'); }
            });
        }

        //add-ons
        // --- Handler for expanding curriculum and lazy-loading the PDF ---
$('#pdfCollapseArea').on('show.bs.collapse', function () {
    // --- When the area is starting to expand ---
    var reviewButton = $('[data-target="#pdfCollapseArea"]');
    var pdfViewer = $('#pdf-viewer');
    var pdfUrl = reviewButton.data('pdf-url');

    // Toggle button text
    reviewButton.find('.view-text').hide();
    reviewButton.find('.hide-text').show();

    // Load PDF only if it hasn't been loaded yet
    if (pdfViewer.attr('src') !== pdfUrl) {
        pdfViewer.attr('src', pdfUrl);
        // Once the iframe has loaded, hide the "Loading..." message and show the iframe
        pdfViewer.on('load', function() {
            $(this).siblings('p.text-muted').hide(); // Hide the "Loading..." text
            $(this).show(); // Show the iframe
        });
    }
});

$('#pdfCollapseArea').on('hide.bs.collapse', function () {
    // --- When the area is starting to collapse ---
    var reviewButton = $('[data-target="#pdfCollapseArea"]');
    // Toggle button text back
    reviewButton.find('.view-text').show();
    reviewButton.find('.hide-text').hide();
});
        //add-ons
// --- Handler for the custom Country dropdown selection ---
$('#country-dropdown').on('click', '.country-option', function(e) {
    e.preventDefault();

    var countryName = $(this).data('country-name');
    var countryCode = $(this).data('country-code');

    // Update the display text
    $('#country-display-text').text(countryName);

    // Update the hidden input for form submission
    $('#country_input').val(countryName);

    // Update the telephone placeholder with the country code
    $('#telephone').attr('placeholder', countryCode);
});

//add-ons
// --- Handler for Training Center selection ---
// --- Handler for Training Center selection ---
$('#center-dropdown').on('click', '.center-option', function(e) {
    e.preventDefault(); // Prevent page from jumping

    var centerName = $(this).data('center-name');
    var centerFee = parseFloat($(this).data('center-fee'));

    // Update the display text
    $('#center-display-text').text(centerName);

    // Store the values in the hidden inputs
    $('#training_center').val(centerName);
    $('#training_center_fee').val(centerFee);

    // Recalculate the total immediately
    calculateTotal();
});
//add-ons

        // --- Function to calculate total fees ---
        // --- Function to calculate total fees (with Training Center logic) ---
function calculateTotal() {
    var baseFee = parseFloat($('#modal_base_fee').val());
    if (isNaN(baseFee)) return;

    var numIndividuals = parseInt($('#num_individuals').val()) || 1;
    var registrationType = $('input[name="registration_type"]:checked').val();
    
    // Get the extra fee for the selected training center
    var centerFee = parseFloat($('#training_center_fee').val()) || 0;
    
    var currentFee = baseFee;

    // Apply 20% discount for Online
    if (registrationType === 'Online') {
        currentFee = baseFee * 0.8;
    }

    // IMPORTANT: The training center fee ONLY applies to Onsite training
    if (registrationType === 'Onsite') {
        currentFee += centerFee;
    }

    // Display the fee per person for the selected type
    $('#modal_course_fee_display').text(currentFee.toFixed(2));
    
    // Calculate the final total
    var total = currentFee * numIndividuals;
    $('#total_fees_usd').val(total.toFixed(2));
}
        
        // --- Event Handlers ---

        $('#search_box').keyup(function(){
            load_data(1, $(this).val());
        });

        $(document).on('click', '.page-link', function(e){
            e.preventDefault();
            load_data($(this).data('page_number'), $('#search_box').val());
        });

   // **MODIFIED**: When a user clicks a course row
// **MODIFIED**: When a user clicks a course row
$(document).on('click', '.course-row', function(){
    // --- Reset form and modal views ---
    $('#registrationForm')[0].reset(); 
    $('#registrationView').hide();
    $('#curriculumView').show();

    // --- Reset the curriculum viewer state ---
    $('#pdfCollapseArea').removeClass('show'); // Ensure it's collapsed
    $('.view-text').show();
    $('.hide-text').hide();
    $('#pdf-viewer').hide().attr('src', ''); // Hide viewer and clear its src

   // Inside the .course-row click handler, with the other resets...

// Reset the Training Center selection
$('#center-display-text').text('Select an Onsite Center...');
$('#training_center').val('Online');
$('#training_center_fee').val('0');

// **ADD THIS LINE TO RESET THE COUNTRY SELECTION**
$('#country-display-text').text('Select Country...');
$('#country_input').val('');
$('#telephone').attr('placeholder', ''); // Clear phone placeholder

    // --- Get data from the clicked row's data attributes ---
    var courseId = $(this).data('courseid');
    var courseName = $(this).data('coursename');
    var onsiteFee = parseFloat($(this).data('fee'));
    var courseDuration = $(this).data('duration');
    var pdfUrl = $(this).data('pdf-url');

    if (!pdfUrl) {
        alert('Curriculum PDF not found for this course.');
        // Optionally disable the review button if no PDF
        $('[data-target="#pdfCollapseArea"]').addClass('disabled');
    } else {
        $('[data-target="#pdfCollapseArea"]').removeClass('disabled');
    }

    // --- Store pdfUrl in the button itself for later use ---
    $('[data-target="#pdfCollapseArea"]').data('pdf-url', pdfUrl);

    // --- Populate the main details panel ---
    $('#curriculumCourseName').text(courseName);
    var onlineFee = onsiteFee * 0.8;
    $('#curriculumCourseFeeOnsite').text(onsiteFee.toFixed(2));
    $('#curriculumCourseFeeOnline').text(onlineFee.toFixed(2));
    $('#curriculumCourseDuration').text(courseDuration);

    // --- Populate the hidden Registration Form ---
    $('#modal_course_id').val(courseId);
    $('#modal_base_fee').val(onsiteFee.toFixed(2));
    $('#modal_course_name_display_1').text(courseName);
    $('#modal_course_name_display_2').val(courseName);
    $('#modal_course_id_display').val(courseId);
    $('#num_individuals').val(1);
    $('input[name="registration_type"][value="Online"]').prop('checked', true);
    
    calculateTotal();
    $('#courseDetailModal').modal('show');
});    $('#printPdfBtn').on('click', function(){
            const pdfFrame = document.getElementById('pdf-viewer');
            if (pdfFrame && pdfFrame.contentWindow) {
                pdfFrame.contentWindow.print();
            }
        });
        
        // **NEW**: Handler for printing the registration form itself
        $('#printRegFormBtn').on('click', function(){
            window.print();
        });

        $('#proceedToRegisterBtn').on('click', function() {
            $('#curriculumView').fadeOut(200, function() {
                $('#registrationView').fadeIn(200);
                $('#courseModalTitle').text('Registration Form');
            });
        });
        
        $('#backToCurriculumBtn').on('click', function() {
            $('#registrationView').fadeOut(200, function() {
                $('#curriculumView').fadeIn(200);
                $('#courseModalTitle').text('Course Information');
            });
        });

        $('input[name="registration_type"], #num_individuals').on('change input', calculateTotal);

        //$('#country').on('change', function(){
          //  var selectedCountry = $(this).val();
           // var phoneCode = countryCodes[selectedCountry] || '';
            // Update placeholder with country code
            //$('#telephone').attr('placeholder', phoneCode);
             //Also pre-fill the applicant's email into the invoicing email field
           // $('#email_applicant').on('change', function() {
             // $('#invoicing_email').val($(this).val());
            //});
       // });

        $('#registrationForm').on('submit', function(event){
            event.preventDefault();
            $.ajax({
                url: "register_action.php",
                method: "POST",
                data: $(this).serialize(),
                success: function(response){
                    alert(response);
                    if(response.toLowerCase().includes("successful")){
                        $('#courseDetailModal').modal('hide');
                    }
                },
                error: function(){
                    alert("An error occurred while submitting. Please try again.");
                }
            });
        });
    });
    </script>

    <script src="javascript/main.js"></script>

</body>
</html>