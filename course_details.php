<?php
// ======================================================== //
//      MODERN & PROFESSIONAL course_details.php (With 404 Prevention)
// ======================================================== //

declare(strict_types=1);

require 'include/db_connect.php';

// --- Functions & Setup ---
function handle_error(int $code, string $message): void {
    http_response_code($code);
    error_log("Course Details Error: " . $message);
    exit("Error: " . htmlspecialchars($message));
}

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($course_id <= 0) {
    handle_error(400, "An invalid course ID was provided.");
}

// --- Data Fetching ---
try {
    // Check if categories table exists
    $has_categories = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'categories' LIMIT 1")->fetchColumn();
    
    // Build query based on table availability
    if ($has_categories) {
        $sql = "SELECT c.*, cat.category_name, d.duration_days, f.fee_amount_usd 
                FROM course AS c
                LEFT JOIN duration AS d ON d.duration_id = c.duration_id
                LEFT JOIN fees AS f ON f.fee_id = c.fee_id
                LEFT JOIN categories AS cat ON cat.category_id = c.category_id
                WHERE c.course_id = :id";
    } else {
        $sql = "SELECT c.*, NULL AS category_name, d.duration_days, f.fee_amount_usd 
                FROM course AS c
                LEFT JOIN duration AS d ON d.duration_id = c.duration_id
                LEFT JOIN fees AS f ON f.fee_id = c.fee_id
                WHERE c.course_id = :id";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $course_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$course) {
        handle_error(404, "The course you are looking for could not be found.");
    }
} catch (PDOException $e) {
    handle_error(500, "A server error occurred while retrieving course data.");
}

// =================================================================== //
//      *** INTELLIGENT CURRICULUM URL LOGIC ***
// =================================================================== //
// 1. Construct the full server path to the specific PDF for this course.
$specific_pdf_path = $_SERVER['DOCUMENT_ROOT'] . '/curriculums/' . ($course['pdf_filename'] ?? '');

// 2. Check if the PDF filename is set in the database AND if the file actually exists on the server.
if (!empty($course['pdf_filename']) && file_exists($specific_pdf_path)) {
    // If it exists, the iframe URL will be the specific PDF.
    $curriculum_url = '/curriculums/' . urlencode($course['pdf_filename']);
} else {
    // If it does NOT exist (or is not set), the iframe URL will be our professional default page.
    $curriculum_url = '/curriculums/default_curriculum.html';
}
// =================================================================== //


// --- Prepare Other Data for Page ---
$page_title = htmlspecialchars($course['course_name']) . " | Adept Training Center";
$page_meta_description = htmlspecialchars(substr(strip_tags($course['course_description']), 0, 160)) . (strlen(strip_tags($course['course_description'])) > 160 ? '...' : '');
$canonical_url = "https://www.adepteliteconsulting.com/course_details.php?id=" . $course_id;
$onsite_fee = (float)($course['fee_amount_usd'] ?? 0);
$online_fee = 960; // Your fixed online fee
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title; ?></title>
    <meta name="description" content="<?= $page_meta_description; ?>">
    <link rel="canonical" href="<?= $canonical_url ?>">
    <meta property="og:title" content="<?= $page_title ?>">
    <meta property="og:description" content="<?= $page_meta_description ?>">
    <meta property="og:image" content="<?= htmlspecialchars($course['thumbnail_url'] ?? 'https://www.adepteliteconsulting.com/images/social/adept-course-share.jpg') ?>">
    <link rel="apple-touch-icon" href="/images/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="/images/favicons/favicon-32x32.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/course-details-page.css">
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous" async></script>
</head>
<body>
    <?php require "include/header1.php"; ?>

    <main class="details-page-pro">
        <section class="details-hero" style="background-image: url('<?= htmlspecialchars($course['thumbnail_url'] ?: '/assets/img/default-course-image.jpg') ?>');">
            <div class="details-hero__overlay"></div>
            <div class="details-hero__content">
                <?php if (!empty($course['category_name'])): ?>
                    <a href="/category.php?id=<?= $course['category_id'] ?>" class="details-hero__breadcrumb"><?= htmlspecialchars($course['category_name']) ?></a>
                <?php endif; ?>
                <h1 class="details-hero__title"><?= htmlspecialchars($course['course_name']); ?></h1>
            </div>
        </section>

        <div class="page-container details-page__layout">
            <div class="details-page__main-content">
                <br>
                <h1 class="details-page__title"><?= htmlspecialchars($course['course_name']); ?></h1>
                <div class="details-page__meta">
                    <div class="meta-item"><i class="fas fa-clock"></i> Duration: <strong><?= htmlspecialchars($course['duration_days'] ?? 'N/A'); ?> Days</strong></div>
                    <div class="meta-item"><i class="fas fa-map-marker-alt"></i> Location: <strong>Nairobi</strong></div>
                </div>

                <div class="details-tabs">
                    <button class="details-tabs__btn active" data-tab="about">Overview</button>
                    <button class="details-tabs__btn" data-tab="curriculum">Curriculum</button>
                    <button class="details-tabs__btn" data-tab="more">More</button>
                </div>

                <div class="details-tab-content">
                    <div id="tab-about" class="details-tab-pane active">
                        <h2>Overview</h2>
                        <div class="details-page__description">
                            <?= nl2br(htmlspecialchars($course['course_description'] ?? 'Detailed description not available.')); ?>
                        </div>
                    </div>
                    <div id="tab-curriculum" class="details-tab-pane">
                        <h2>Curriculum</h2>
                        <iframe class="details-page__pdf-viewer" src="<?= htmlspecialchars($curriculum_url); ?>" title="<?= htmlspecialchars($course['course_name']); ?> Curriculum" loading="lazy"></iframe>
                    </div>
                    <div id="tab-more" class="details-tab-pane">
                        <!-- More Details Section Content -->
                    </div>
                </div>
            </div>

            <aside class="details-page__dates-table-wrapper">
                <div id="dates-loader" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-3 text-muted">Loading schedules...</p>
                </div>
                <table class="dates-table" id="dates-table-container" style="display: none;">
                    <thead>
                        <tr>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Online Fee (USD)</th>
                            <th>In-Person Fee (USD)</th>
                            <th>Register</th>
                        </tr>
                    </thead>
                    <tbody id="dates-table-body"></tbody>
                </table>
            </aside>
        </div>
           
    <section 
        id="newsletter-cta" 
        class="newsletter-cta-section" 
        data-bg-image="<?= htmlspecialchars($course['thumbnail_url'] ?? '/assets/img/default-cta-background.jpg') ?>"
    >
        <div class="newsletter-cta__overlay"></div>
        <div class="newsletter-cta__content page-container">
            <h2 class="newsletter-cta__title">Join Our Community</h2>
            <p class="newsletter-cta__subtitle">Enter your email address to get our newsletter</p>
            <!-- UPDATED: Added an action, method, and feedback div -->
            <form class="newsletter-form" action="/newsletter_action.php" method="POST">
                <input type="email" name="email" class="newsletter-form__input" placeholder="Your email address..." required>
                <button type="submit" class="newsletter-form__button">Subscribe</button>
            </form>
            <div class="newsletter-form__feedback"></div>
        </div>
    </section>
    
    <section class="adept-clients-section">
        <div class="container">
            <div class="adept-logo-scroller-viewport" aria-label="A scrolling list of our clients and partners">
                <div class="adept-logo-scroller-track">
                    <figure class="adept-client-logo"><img src="Infodata/partners/api.png" alt="API - American Petroleum Institute Logo" width="120" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/asce.png" alt="ASCE - American Society of Civil Engineers Logo" width="130" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/asme.png" alt="ASME - American Society of Mechanical Engineers Logo" width="140" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/astm1.png" alt="ASTM International Logo" width="150" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/bsi1.png" alt="BSI Group Logo" width="100" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/api.png" alt="API - American Petroleum Institute Logo" width="120" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/asce.png" alt="ASCE - American Society of Civil Engineers Logo" width="130" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/asme.png" alt="ASME - American Society of Mechanical Engineers Logo" width="140" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/astm1.png" alt="ASTM International Logo" width="150" height="60" loading="lazy"></figure>
                    <figure class="adept-client-logo"><img src="Infodata/partners/bsi1.png" alt="BSI Group Logo" width="100" height="60" loading="lazy"></figure>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require "include/footer.php"; ?>
<?php require "include/registration_modal.php"; ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script src="/javascript/script.js"></script>
<script src="/javascript/header.js"></script>

    <script>
$(document).ready(function() {
    // --- Data from PHP ---
    const courseId = <?= json_encode($course['course_id']); ?>;
    const courseName = <?= json_encode($course['course_name']); ?>;
    const onsiteFee = <?= json_encode($onsite_fee); ?>;
    const onlineFee = <?= json_encode($online_fee); ?>;
    const courseDuration = <?= json_encode($course['duration_days'] ?? 'N/A'); ?>;

    // --- Element Selectors ---
    const loader = $('#dates-loader');
    const datesTable = $('#dates-table-container');
    const datesTableBody = $('#dates-table-body');
    
    // --- Tab Functionality ---
    $('.details-tabs__btn').on('click', function() {
        const tabId = $(this).data('tab');
        $('.details-tabs__btn').removeClass('active');
        $(this).addClass('active');
        $('.details-tab-pane').removeClass('active');
        $('#tab-' + tabId).addClass('active');
    });

    // --- Date Loading and Table Population ---
    function populateDatesTable(schedules) {
        datesTableBody.empty();
        if (schedules && schedules.length > 0) {
            schedules.forEach(schedule => {
                const feeForThisSchedule = schedule.training_mode === 'Online' ? onlineFee : onsiteFee;
                const rowHTML = `
                    <tr>
                        <td>${new Date(schedule.start_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })}</td>
                        <td>${new Date(schedule.end_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })}</td>
                        <td>$${onlineFee.toFixed(2)}</td>
                        <td>$${onsiteFee.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-primary btn-sm enroll-btn-table open-registration-modal"
                                data-courseid="${courseId}" data-coursename="${courseName}"
                                data-fee="${feeForThisSchedule}" data-duration="${courseDuration}"
                                data-schedule-id="${schedule.schedule_id}"
                                data-location="${schedule.location_city}" data-mode="${schedule.training_mode}">
                                Enroll
                            </button>
                        </td>
                    </tr>
                `;
                datesTableBody.append(rowHTML);
            });
        } else {
            datesTableBody.append('<tr><td colspan="5" class="text-center text-muted">No upcoming dates are currently scheduled.</td></tr>');
        }
    }

    function loadUpcomingDates() {
        $.ajax({
            url: '/fetch_schedules.php', method: 'GET', dataType: 'json', data: { course_id: courseId },
            success: function(schedules) {
                loader.hide();
                populateDatesTable(schedules);
                datesTable.show();
            },
            error: function() {
                loader.hide();
                datesTableBody.append('<tr><td colspan="5" class="text-center text-danger">Could not load schedules. Please try again later.</td></tr>');
                datesTable.show();
            }
        });
    }
    
    // --- Modal Pre-filling Logic ---
    $('.details-page-pro').on('click', '.open-registration-modal', function() {
        const button = $(this);
        setTimeout(() => {
            const scheduleId = button.data('schedule-id');
            if (scheduleId) {
                const location = button.data('location');
                const mode = button.data('mode');
                $('input[name="registration_type"][value="' + mode + '"]').prop('checked', true).trigger('change');
                if (mode === 'Onsite') {
                    $('#center-display-text').text(location);
                    $('#training_center').val(location);
                }
                setTimeout(() => { $('#registration_date').val(scheduleId); }, 500);
            }
        }, 100);
    });
    
    // --- Initial Load ---
    loadUpcomingDates();
    
    // =================================================================== //
    //      *** START OF COMPLETED CODE ***
    // =================================================================== //

    // --- Lazy-Loading for Newsletter Section Background Image ---
    const newsletterSection = document.getElementById('newsletter-cta');
    if (newsletterSection) {
        const imageUrl = newsletterSection.dataset.bgImage;
        // Use IntersectionObserver for modern, efficient lazy-loading
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // When the section is about to be visible, set its background image
                    entry.target.style.backgroundImage = `url('${imageUrl}')`;
                    // Stop observing once the image is loaded
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px 100px 0px' }); // Load image 100px before it enters the viewport
        observer.observe(newsletterSection);
    }

    // --- AJAX Logic for Newsletter Subscription Form ---
    const newsletterForm = $('.newsletter-form');
    const feedbackDiv = $('.newsletter-form__feedback');
    const submitButton = newsletterForm.find('button[type="submit"]');

    newsletterForm.on('submit', function(event) {
        event.preventDefault(); // Stop the form from reloading the page
        
        const emailInput = $(this).find('input[type="email"]');
        const email = emailInput.val();
        
        // Basic front-end validation
        if (!email || email.indexOf('@') === -1) {
            feedbackDiv.text('Please enter a valid email address.').css('color', '#ffc107'); // Yellow for warning
            return;
        }

        // Provide user feedback while the form is submitting
        submitButton.prop('disabled', true).text('Subscribing...');
        feedbackDiv.empty();

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'), // Uses the action="/newsletter_action.php" from your HTML
            data: { email: email },
            dataType: 'json',
            success: function(response) {
                // This runs if the server responds with a success status
                if (response.status === 'success') {
                    feedbackDiv.text(response.message).css('color', '#28a745'); // Green for success
                    emailInput.val(''); // Clear the input field on success
                } else {
                    feedbackDiv.text(response.message).css('color', '#dc3545'); // Red for error
                }
            },
            error: function() {
                // This runs if there's a network error (e.g., server is down)
                feedbackDiv.text('A network error occurred. Please try again.').css('color', '#dc3545');
            },
            complete: function() {
                // This runs after success or error, to re-enable the button
                setTimeout(function() {
                    submitButton.prop('disabled', false).text('Subscribe');
                }, 2000); // Wait 2 seconds before re-enabling
            }
        });
    });
    
    // =================================================================== //
    //      *** END OF COMPLETED CODE ***
    // =================================================================== //
});
</script>
</body>
</html>