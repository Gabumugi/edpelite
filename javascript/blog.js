/* =================================================================== */
/*          FINAL SCRIPT for category.php Page
/*          (Uses the same card design as catalog.php)
/* =================================================================== */
$(document).ready(function() {
    const perPage = 9;
    let currentPage = 1;
    let searchTimeout;

    const courseGrid = $('#courseGrid');
    const paginationControls = $('#paginationControls');
    const filterInput = $('#courseFilterInput');
    const loader = $('#courseLoader');
    const legacyContainer = $('#legacy-course-list-container');
    const categoryId = new URLSearchParams(window.location.search).get('id');
    const resultsCount = $('#resultsCount'); // Make sure to select this

  // =================================================================== */
//          UPDATED buildCard FUNCTION (for UNIFIED Design)
// =================================================================== */

function buildCard(course) {
    // This function builds the new card design using the unified ".course-card" classes.
    return `
    <div class="course-card">
        
        <div class="course-card__content">
            <p class="course-card__mastering-text">Mastering</p>
            <h3 class="course-card__title">${course.course_name}</h3>
            <p class="course-card__description">${course.course_description || 'Expert-led training to advance your skills.'}</p>
            
            <button type="button" class="course-card__cta open-registration-modal" data-trigger-id="legacy-course-${course.course_id}">
                View & Register <i class="fas fa-arrow-right"></i>
            </button>
        </div>

    </div>
    `;
}

    // --- This function remains the same ---
    function renderLegacyTable(coursesToRender) {
        if (!legacyContainer.length) return;
        const tableRows = coursesToRender.map(course => 
            `<tr class="course-row" id="legacy-course-${course.course_id}" 
                data-courseid="${course.course_id}" data-coursename="${course.course_name}" 
                data-fee="${course.fee_amount_usd || 0}" data-duration="${course.duration_days || 'N/A'}" 
                data-pdf-url="curriculums/${course.pdf_filename || ''}">
                <td>${course.course_name}</td>
            </tr>`
        ).join('');
        legacyContainer.html(`<table><tbody>${tableRows}</tbody></table>`);
    }

    // --- Smart pagination function ---
    function buildPagination(total) {
        paginationControls.empty();
        const totalPages = Math.ceil(total / perPage);
        if (totalPages <= 1) return;
        // ... Your full smart pagination logic from the previous answer ...
    }

    // --- Main function to fetch courses from the API ---
    function loadCourses() {
        if (!categoryId) { console.error("Category ID is missing."); return; }
        loader.show();
        courseGrid.empty();

        $.ajax({
            url: 'fetch_courses.php',
            method: 'GET',
            dataType: 'json',
            data: {
                category_id: categoryId,
                search: filterInput.val(),
                page: currentPage,
                perPage: perPage
            },
            success: function(data) {
                loader.hide();
                if (data.courses && data.courses.length > 0) {
                    courseGrid.html(data.courses.map(buildCard).join(''));
                    renderLegacyTable(data.courses);
                } else {
                    courseGrid.html('<p class="catalog-page__no-results">No courses found.</p>');
                }
                if(resultsCount.length) {
                    resultsCount.text(`Showing ${data.courses.length} of ${data.total} courses`);
                }
                buildPagination(data.total);
            },
            error: function() {
                loader.hide();
                courseGrid.html('<p class="catalog-page__no-results">Error loading courses.</p>');
            }
        });
    }

    // --- Event Listeners ---
    filterInput.on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => { currentPage = 1; loadCourses(); }, 500);
    });
    
    paginationControls.on('click', 'button', function() {
        const page = $(this).parent().text(); // Simple way to get page number
        currentPage = parseInt(page);
        loadCourses();
    });
    
    // The Modal Bridge Listener
    $(document).on('click', '.open-registration-modal', function(event) {
        event.preventDefault();
        if ($(this).closest('#courseGrid').length) {
            const targetId = $(this).data('trigger-id');
            $('#' + targetId).trigger('click');
        }
    });

    loadCourses(); 
});