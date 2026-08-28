// ======================================================== //
//      Main Unified Script (FINAL INTEGRATED VERSION)
// ======================================================== //

$(document).ready(function() {
    console.log("Main unified script started.");

    // --- CARD BUILDER FUNCTIONS (Your original functions) ---

    function buildCourseCard(course) {
        // This function is already robust and will show "N/A" for duration, which is correct.
        const imageUrl = course.thumbnail_url ? `url('${course.thumbnail_url}')` : 'url("/assets/img/default-course-image.jpg")';
        const durationText = course.duration_days ? `${course.duration_days} Days` : 'N/A';
        
        return `
            <div class="course-card-v2">
                <div class="course-card-v2__image-wrapper" style="background-image: ${imageUrl}"></div>
                <div class="course-card-v2__content">
                    <h3 class="course-card-v2__title">${course.course_name || 'Untitled Course'}</h3>
                    <div class="course-card-v2__meta-tags">
                        <span class="meta-tag"><i class="fas fa-award"></i><span>Certification</span></span>
                        <span class="meta-tag"><i class="fas fa-clock"></i><span>${durationText}</span></span>
                        <span class="meta-tag"><i class="fas fa-globe-africa"></i><span>Global</span></span>
                        <span class="meta-tag"><i class="fas fa-chalkboard-teacher"></i><span>Online & In-Person</span></span>
                    </div>
                </div>
                <a href="/course_details.php?id=${course.course_id}" class="course-card-v2__cta">COURSE DETAILS</a>
            </div>`;
    }

    function buildProgramCard(program) {
        const imageUrl = program.category_image_url ? `url('${program.category_image_url}')` : 'url("/assets/img/default-program-image.jpg")';
        return `
            <div class="course-card-v2">
                <div class="course-card-v2__image-wrapper" style="background-image: ${imageUrl}"></div>
                <div class="course-card-v2__content">
                    <h3 class="course-card-v2__title">${program.category_name}</h3>
                    <p style="flex-grow: 1; color: #6c757d; font-size: 0.9rem;">${program.category_description || 'Explore our comprehensive course selection.'}</p>
                </div>
                <a href="/category.php?id=${program.category_id}" class="course-card-v2__cta">VIEW COURSES</a>
            </div>`;
    }
 
    function renderLegacyTable(courses, container) {
        if (!container || !container.length) return;
        const tableRows = courses.map(course => `
            <tr class="course-row" id="legacy-course-${course.course_id}"
                data-courseid="${course.course_id}"
                data-coursename="${course.course_name || 'Untitled Course'}"
                data-fee="${course.fee_amount_usd || 0}"
                data-duration="${course.duration_days || 'N/A'}"
                data-pdf-url="/curriculums/${course.pdf_filename || ''}"
                data-html-url="/curriculums-html/${course.html_filename || ''}">
                <td>${course.course_name || 'Untitled Course'}</td>
            </tr>`).join('');
        container.html(`<table><tbody>${tableRows}</tbody></table>`);
    }

    // --- PAGE INITIALIZATION (Your original structure with corrected logic) ---
    if ($('main.catalog-page, main.category-page, main.programs-page').length) {
        console.log("Grid page detected. Initializing...");
        const itemGrid = $('#courseGrid, #programGrid');
        const legacyContainer = $('#legacyTableContainer, #legacy-course-list-container');
        const paginationControls = $('#paginationControls');
        const loader = $('#courseLoader, .course-grid__loading-placeholder');
        let currentPage = 1;
        let searchTimeout;
        let pageConfig = {};

        if ($('main.catalog-page').length) {
            pageConfig = {
                itemType: 'course', perPage: 24, apiEndpoint: '/fetch_courses.php', cardBuilder: buildCourseCard,
                searchFilter: $('#searchFilter'), categoryFilterContainer: $('#categoryFilterContainer'),
                catalogTitle: $('#catalog-title'), isCatalog: true
            };
        } else if ($('main.category-page').length) {
            pageConfig = {
                itemType: 'course', perPage: 12, apiEndpoint: '/fetch_courses.php', cardBuilder: buildCourseCard,
                searchFilter: $('#courseFilterInput'), isCatalog: false
            };
        } else if ($('main.programs-page').length) {
            pageConfig = {
                itemType: 'program', perPage: 12, apiEndpoint: '/fetch_categories.php', cardBuilder: buildProgramCard,
                searchFilter: $('#programFilterInput'), isCatalog: false
            };
        }

        function loadItems() {
            loader.show();
            itemGrid.children().not(loader).remove(); // Clear grid but keep loader
            let ajaxData = {
                page: currentPage,
                perPage: pageConfig.perPage,
                search: pageConfig.searchFilter ? pageConfig.searchFilter.val() : ''
            };

            // **THE FIRST FIX**: The parameter must be 'id', not 'category_id'
            if (pageConfig.itemType === 'course' && !pageConfig.isCatalog) {
                ajaxData.id = new URLSearchParams(window.location.search).get('id');
            }
            
            if (pageConfig.isCatalog) {
                const selectedCategory = $('input[name="category_filter"]:checked');
                if (selectedCategory.length > 0) {
                    // **THE SECOND FIX**: The parameter must be 'id', not 'category_id'
                    ajaxData.id = selectedCategory.val();
                    if (pageConfig.catalogTitle) pageConfig.catalogTitle.text(`Showing: ${selectedCategory.data('name')}`);
                } else {
                    if (pageConfig.catalogTitle) pageConfig.catalogTitle.text('Showing: All Courses');
                }
            }

            $.ajax({
                url: pageConfig.apiEndpoint,
                method: 'GET',
                dataType: 'json',
                data: ajaxData,
                success: function(data) {
                    loader.hide();
                    const items = data.courses || data.items || [];
                    const total = data.total || 0;

                    if (items.length > 0) {
                        itemGrid.html(items.map(pageConfig.cardBuilder).join(''));
                        if (pageConfig.itemType === 'course') {
                            renderLegacyTable(items, legacyContainer);
                        }
                    } else {
                        itemGrid.html(`<p class="course-grid__no-results" style="grid-column: 1 / -1; text-align:center;">No ${pageConfig.itemType}s found.</p>`);
                    }

                    if (pageConfig.itemType === 'program') {
                        paginationControls.hide();
                    } else {
                        buildPagination(total);
                    }
                },
                error: function() {
                    loader.hide();
                    itemGrid.html('<p class="text-danger" style="grid-column: 1 / -1; text-align:center;">Error loading items.</p>');
                }
            });
        }

      
        function buildPagination(total) {
            paginationControls.empty().hide();
            const perPage = pageConfig.perPage || 9;
            const totalPages = Math.ceil(total / perPage);
            if (totalPages <= 1) return;
            paginationControls.show();
            let paginationHTML = "";
            const maxPagesToShow = 5;
            if (currentPage > 1) {
                paginationHTML += `<li class="page-item"><button class="page-link" data-page="${currentPage - 1}">&laquo; Previous</button></li>`;
            } else {
                paginationHTML += `<li class="page-item disabled"><span class="page-link">&laquo; Previous</span></li>`;
            }
            let startPage, endPage;
            if (totalPages <= maxPagesToShow) {
                startPage = 1;
                endPage = totalPages;
            } else {
                const maxPagesBeforeCurrent = Math.floor(maxPagesToShow / 2);
                const maxPagesAfterCurrent = Math.ceil(maxPagesToShow / 2) - 1;
                if (currentPage <= maxPagesBeforeCurrent) {
                    startPage = 1;
                    endPage = maxPagesToShow;
                } else if (currentPage + maxPagesAfterCurrent >= totalPages) {
                    startPage = totalPages - maxPagesToShow + 1;
                    endPage = totalPages;
                } else {
                    startPage = currentPage - maxPagesBeforeCurrent;
                    endPage = currentPage + maxPagesAfterCurrent;
                }
            }
            if (startPage > 1) {
                paginationHTML += `<li class="page-item"><button class="page-link" data-page="1">1</button></li>`;
                if (startPage > 2) {
                    paginationHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }
            for (let i = startPage; i <= endPage; i++) {
                paginationHTML += `<li class="page-item ${i === currentPage ? "active" : ""}"><button class="page-link" data-page="${i}">${i}</button></li>`;
            }
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    paginationHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                paginationHTML += `<li class="page-item"><button class="page-link" data-page="${totalPages}">${totalPages}</button></li>`;
            }
            if (currentPage < totalPages) {
                paginationHTML += `<li class="page-item"><button class="page-link" data-page="${currentPage + 1}">Next &raquo;</button></li>`;
            } else {
                paginationHTML += `<li class="page-item disabled"><span class="page-link">Next &raquo;</span></li>`;
            }
            paginationControls.html(paginationHTML);
        }
        // --- Event Listeners ---
        if (pageConfig.searchFilter) {
            pageConfig.searchFilter.on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    loadItems();
                }, 500);
            });
        }
        
        paginationControls.on('click', '.page-link', function(e) {
             e.preventDefault();
             currentPage = parseInt($(this).data('page'));
             loadItems();
        });
        
        loadItems(); // Your original script already had the initial call, which is correct.
       
    }

    // =====================================================================
    // ALL YOUR EXISTING MODAL & REGISTRATION CODE REMAINS UNCHANGED BELOW
    // =====================================================================
    function loadRegistrationDates() {
        const courseId = $("#modal_course_id").val();
        const location = $("#training_center").val();
        const mode = $('input[name="registration_type"]:checked').val();
        const datesSection = $("#registration-dates-section");
        const datesDropdown = $("#registration_date");
        const datesLoader = $("#datesLoader");
        if (!courseId || (mode === "Onsite" && (!location || location === "Online"))) {
            datesSection.slideUp();
            return;
        }
        datesLoader.show();
        datesSection.slideDown();
        datesDropdown.html('<option value="">Loading dates...</option>').prop("disabled", true);
        $.ajax({
            url: "/fetch_schedules.php",
            method: "GET",
            dataType: "json",
            data: { course_id: courseId, location: location, mode: mode },
            success: function (schedules) {
                datesDropdown.empty().prop("disabled", false);
                if (schedules && schedules.length > 0) {
                    datesDropdown.append('<option value="" disabled selected>-- Select a training date --</option>');
                    schedules.forEach((schedule) => {
                        datesDropdown.append(
                            `<option value="${schedule.schedule_id}">${schedule.display_date} (${schedule.location_city})</option>`
                        );
                    });
                } else {
                    datesDropdown.append('<option value="" disabled selected>No scheduled dates found</option>');
                }
                datesDropdown.append('<option value="custom">Request a custom date</option>');
            },
            error: function () {
                datesDropdown
                    .empty()
                    .prop("disabled", false)
                    .append('<option value="" disabled selected>Could not load dates</option>')
                    .append('<option value="custom">Request a custom date</option>');
            },
            complete: function () {
                datesLoader.hide();
            },
        });
    }
    function calculateTotal() {
        const fixedOnlineFee = 960;
        const baseFee = parseFloat($("#modal_base_fee").val()) || 0;
        const numIndividuals = parseInt($("#num_individuals").val()) || 1;
        const registrationType = $('input[name="registration_type"]:checked').val();
        let feePerPerson = 0;
        if (registrationType === "Online") {
            feePerPerson = fixedOnlineFee;
        } else {
            const centerFee = parseFloat($("#training_center_fee").val()) || 0;
            feePerPerson = baseFee + centerFee;
        }
        const finalTotal = feePerPerson * numIndividuals;
        $("#modal_course_fee_display").text(feePerPerson.toFixed(2));
        $("#total_fees_usd").val(finalTotal.toFixed(2));
    }
    $('input[name="registration_type"]').on("change", function () {
        calculateTotal();
    });
    $("#num_individuals").on("input", function () {
        calculateTotal();
    });
    $("#center-dropdown").on("click", ".center-option", function () {
        setTimeout(calculateTotal, 100);
    });
    function openModalWithData(courseData) {
        const countryDropdown = $("#country-dropdown");
        if (countryDropdown.children().length < 5) {
            const countryCodes = {
                Afghanistan: "+93",
                Albania: "+355",
                Algeria: "+213",
                Andorra: "+376",
                Angola: "+244",
                Argentina: "+54",
                Armenia: "+374",
                Australia: "+61",
                Austria: "+43",
                Azerbaijan: "+994",
                Bahamas: "+1-242",
                Bahrain: "+973",
                Bangladesh: "+880",
                Barbados: "+1-246",
                Belarus: "+375",
                Belgium: "+32",
                Belize: "+501",
                Benin: "+229",
                Bhutan: "+975",
                Bolivia: "+591",
                "Bosnia and Herzegovina": "+387",
                Botswana: "+267",
                Brazil: "+55",
                Brunei: "+673",
                Bulgaria: "+359",
                "Burkina Faso": "+226",
                Burundi: "+257",
                Cambodia: "+855",
                Cameroon: "+237",
                Canada: "+1",
                "Cape Verde": "+238",
                "Central African Republic": "+236",
                Chad: "+235",
                Chile: "+56",
                China: "+86",
                Colombia: "+57",
                Comoros: "+269",
                "Congo, Dem. Rep. of the": "+243",
                "Congo, Rep. of the": "+242",
                "Costa Rica": "+506",
                Croatia: "+385",
                Cuba: "+53",
                Cyprus: "+357",
                "Czech Republic": "+420",
                Denmark: "+45",
                Djibouti: "+253",
                Dominica: "+1-767",
                "Dominican Republic": "+1-809",
                Ecuador: "+593",
                Egypt: "+20",
                "El Salvador": "+503",
                "Equatorial Guinea": "+240",
                Eritrea: "+291",
                Estonia: "+372",
                Eswatini: "+268",
                Ethiopia: "+251",
                Fiji: "+679",
                Finland: "+358",
                France: "+33",
                Gabon: "+241",
                Gambia: "+220",
                Georgia: "+995",
                Germany: "+49",
                Ghana: "+233",
                Greece: "+30",
                Grenada: "+1-473",
                Guatemala: "+502",
                Guinea: "+224",
                "Guinea-Bissau": "+245",
                Guyana: "+592",
                Haiti: "+509",
                Honduras: "+504",
                Hungary: "+36",
                Iceland: "+354",
                India: "+91",
                Indonesia: "+62",
                Iran: "+98",
                Iraq: "+964",
                Ireland: "+353",
                Israel: "+972",
                Italy: "+39",
                Jamaica: "+1-876",
                Japan: "+81",
                Jordan: "+962",
                Kazakhstan: "+7",
                Kenya: "+254",
                Kiribati: "+688",
                Kuwait: "+965",
                Kyrgyzstan: "+996",
                Laos: "+856",
                Latvia: "+371",
                Lebanon: "+961",
                Lesotho: "+266",
                Liberia: "+231",
                Libya: "+218",
                Liechtenstein: "+423",
                Lithuania: "+370",
                Luxembourg: "+352",
                Madagascar: "+261",
                Malawi: "+265",
                Malaysia: "+60",
                Maldives: "+960",
                Mali: "+223",
                Malta: "+356",
                Mauritania: "+222",
                Mauritius: "+230",
                Mexico: "+52",
                Moldova: "+373",
                Monaco: "+377",
                Mongolia: "+976",
                Montenegro: "+382",
                Morocco: "+212",
                Mozambique: "+258",
                Myanmar: "+95",
                Namibia: "+264",
                Nepal: "+977",
                Netherlands: "+31",
                "New Zealand": "+64",
                Nicaragua: "+505",
                Niger: "+227",
                Nigeria: "+234",
                "North Korea": "+850",
                "North Macedonia": "+389",
                Norway: "+47",
                Oman: "+968",
                Pakistan: "+92",
                Palau: "+680",
                Palestine: "+970",
                Panama: "+507",
                "Papua New Guinea": "+675",
                Paraguay: "+595",
                Peru: "+51",
                Philippines: "+63",
                Poland: "+48",
                Portugal: "+351",
                Qatar: "+974",
                Romania: "+40",
                Russia: "+7",
                Rwanda: "+250",
                "Saint Kitts and Nevis": "+1-869",
                "Saint Lucia": "+1-758",
                "Saint Vincent and the Grenadines": "+1-784",
                Samoa: "+685",
                "San Marino": "+378",
                "Sao Tome and Principe": "+239",
                "Saudi Arabia": "+966",
                Senegal: "+221",
                Serbia: "+381",
                Seychelles: "+248",
                "Sierra Leone": "+232",
                Singapore: "+65",
                Slovakia: "+421",
                Slovenia: "+386",
                "Solomon Islands": "+677",
                Somalia: "+252",
                "South Africa": "+27",
                "South Korea": "+82",
                "South Sudan": "+211",
                Spain: "+34",
                "Sri Lanka": "+94",
                Sudan: "+249",
                Suriname: "+597",
                Sweden: "+46",
                Switzerland: "+41",
                Syria: "+963",
                Taiwan: "+886",
                Tajikistan: "+992",
                Tanzania: "+255",
                Thailand: "+66",
                "Timor-Leste": "+670",
                Togo: "+228",
                Tonga: "+676",
                "Trinidad and Tobago": "+1-868",
                Tunisia: "+216",
                Turkey: "+90",
                Turkmenistan: "+993",
                Tuvalu: "+688",
                Uganda: "+256",
                Ukraine: "+380",
                "United Arab Emirates": "+971",
                "United Kingdom": "+44",
                "United States": "+1",
                Uruguay: "+598",
                Uzbekistan: "+998",
                Vanuatu: "+678",
                "Vatican City": "+379",
                Venezuela: "+58",
                Vietnam: "+84",
                Yemen: "+967",
                Zambia: "+260",
                Zimbabwe: "+263",
            };
            for (const country in countryCodes) {
                countryDropdown.append(
                    `<a class="dropdown-item country-option" href="#" data-country-name="${country}" data-country-code="${countryCodes[country]}">${country}</a>`
                );
            }
        }
        $("#registrationForm")[0].reset();
        $("#registrationView").hide();
        $("#curriculumView").show();
        $("#courseModalTitle").text("Course Information");
        $("#pdfCollapseArea").removeClass("hide");
        $(".view-text").show();
        $(".hide-text").hide();
        $("#pdf-viewer").hide().attr("src", "");
        $("#html-viewer").hide().attr("src", "");
        $("#center-display-text").text("Select an Onsite Center...").parent().parent().show();
        $("#training_center").val("");
        $("#training_center_fee").val("0");
        $("#country-display-text").text("Select Country...");
        $("#country_input").val("");
        $("#tel-country-code").text("+254");
        $("#telephone").val("").attr("placeholder", "722 123 456");
        const fee = parseFloat(courseData.fee) || 0;
        $("#curriculumCourseName").text(courseData.coursename);
        $("#curriculumCourseFeeOnsite").text(fee.toFixed(2));
        $("#curriculumCourseFeeOnline").text((fee - 540).toFixed(2));
        $("#curriculumCourseDuration").text(courseData.duration);
        $("#modal_course_id").val(courseData.courseid);
        $("#modal_base_fee").val(fee.toFixed(2));
        $("#modal_course_name_display_1").text(courseData.coursename);
        $("#modal_course_name_display_2").val(courseData.coursename);
        $("#modal_course_id_display").val(courseData.courseid);
        const reviewButton = $('[data-target="#pdfCollapseArea"]');
        const pdfUrl = courseData.pdfUrl;
        const htmlUrl = courseData.htmlUrl;
        reviewButton.data("pdf-url", pdfUrl);
        reviewButton.data("html-url", htmlUrl);
        const hasPdf = pdfUrl && pdfUrl !== "/curriculums/";
        const hasHtml = htmlUrl && htmlUrl !== "/curriculums-html/";
        if (!hasPdf && !hasHtml) {
            reviewButton.addClass("disabled");
        } else {
            reviewButton.removeClass("disabled");
        }
        $("#registration-dates-section").hide();
        loadRegistrationDates();
        calculateTotal();
        $("#courseDetailModal").modal("show");
    }
    $(document).on("click", ".open-registration-modal", function (event) {
        event.preventDefault();
        const targetId = $(this).data("trigger-id");
        if (targetId && $("#" + targetId).length) {
            $("#" + targetId).trigger("click");
        } else {
            const courseData = $(this).data();
            openModalWithData(courseData);
        }
    });
    $("body").on("click", ".course-row", function () {
        const courseData = $(this).data();
        openModalWithData(courseData);
    });
    $("#country-dropdown").on("click", ".country-option", function (e) {
        e.preventDefault();
        const countryName = $(this).data("country-name");
        const countryCode = $(this).data("country-code");
        $("#country-display-text").text(countryName);
        $("#country_input").val(countryName);
        $("#tel-country-code").text(countryCode);
        $("#telephone").val("").focus();
    });
    $("#center-dropdown").on("click", ".center-option", function (e) {
        e.preventDefault();
        $("#center-display-text").text($(this).data("center-name"));
        $("#training_center").val($(this).data("center-name"));
        $("#training_center_fee").val($(this).data("center-fee"));
        calculateTotal();
        loadRegistrationDates();
    });
    $("#proceedToRegisterBtn").on("click", function () {
        $("#curriculumView").fadeOut(200, () => $("#registrationView").fadeIn(200));
        $("#courseModalTitle").text("Registration Form");
    });
    $("#backToCurriculumBtn").on("click", function () {
        $("#registrationView").fadeOut(200, () => $("#curriculumView").fadeIn(200));
        $("#courseModalTitle").text("Course Information");
    });
    $('input[name="registration_type"]').on("change", function () {
        const datesSection = $("#registration-dates-section");
        const datesDropdown = $("#registration_date");
        datesDropdown.html('<option value="">Loading...</option>').prop("disabled", true);
        if ($(this).val() === "Online") {
            $("#center-display-text").text("Not Applicable").parent().parent().hide();
            $("#training_center").val("Online");
            loadRegistrationDates();
        } else {
            $("#center-display-text").text("Select an Onsite Center...").parent().parent().show();
            $("#training_center").val("");
            datesSection.slideUp();
        }
        calculateTotal();
    });
    $("#num_individuals").on("change input", calculateTotal);
    $("#registrationForm").on("submit", function (event) {
        event.preventDefault();
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Submitting...');
        $.ajax({
            url: "/register_action.php",
            method: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (response) {
                alert(response.message);
                $("#registrationForm")[0].reset();
                $("#courseDetailModal").modal("hide");
            },
            error: function (jqXHR, textStatus, errorThrown) {
                let errorMessage = "An unknown error occurred. Please try again later.";
                if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                    errorMessage = jqXHR.responseJSON.message;
                } else if (jqXHR.status === 0) {
                    errorMessage = "Connection error. Please check your internet connection.";
                } else if (jqXHR.status == 404) {
                    errorMessage = "The requested resource was not found. [404]";
                } else if (jqXHR.status == 500) {
                    errorMessage = "Internal Server Error [500]. Please contact support.";
                }
                alert(errorMessage);
            },
            complete: function () {
                submitBtn.prop("disabled", false).html("Submit Registration");
            },
        });
    });
    $("body").on("click", '[data-target="#pdfCollapseArea"]:not(.disabled)', function () {
        const reviewButton = $(this);
        const pdfViewer = $("#pdf-viewer");
        const htmlViewer = $("#html-viewer");
        const pdfLoader = $("#pdf-loader");
        if (!$("#pdfCollapseArea").hasClass("show")) {
            pdfLoader.hide();
            pdfViewer.hide();
            htmlViewer.hide();
            const pdfUrl = reviewButton.data("pdf-url");
            const htmlUrl = reviewButton.data("html-url");
            const hasValidPdf = pdfUrl && pdfUrl !== "/curriculums/";
            const hasValidHtml = htmlUrl && htmlUrl !== "/curriculums-html/";
            if (window.innerWidth > 767) {
                if (hasValidPdf) {
                    pdfViewer.off("load").on("load", function () {
                        pdfLoader.hide();
                        $(this).show();
                    });
                    if (pdfViewer.attr("src") !== pdfUrl) {
                        pdfViewer.attr("src", pdfUrl);
                    } else {
                        pdfLoader.hide();
                        pdfViewer.hide();
                    }
                } else if (hasValidHtml) {
                    htmlViewer.load(htmlUrl, function (response, status) {
                        if (status === "error") {
                            htmlViewer.html(
                                '<p class="text-center text-muted p-3">Sorry, the curriculum preview could not be loaded.</p>'
                            );
                        }
                        pdfLoader.hide();
                        htmlViewer.show();
                    });
                }
            } else {
                if (hasValidHtml) {
                    htmlViewer.load(htmlUrl, function (response, status) {
                        if (status === "error") {
                            htmlViewer.html(
                                '<p class="text-center text-muted p-3">Sorry, the curriculum preview could not be loaded.</p>'
                            );
                        }
                        pdfLoader.hide();
                        htmlViewer.show();
                    });
                } else {
                    htmlViewer
                        .html(
                            '<p class="text-center text-muted p-3">Curriculum preview is best viewed on a larger screen. Please use the course details page to download the PDF.</p>'
                        )
                        .show();
                    pdfLoader.hide();
                }
            }
        }
    });
    $("#pdfCollapseArea").on("show.bs.collapse", function () {
        $(this).parent().find(".view-text").hide();
        $(this).parent().find(".hide-text").show();
    });
    $("#pdfCollapseArea").on("hide.bs.collapse", function () {
        $(this).parent().find(".view-text").show();
        $(this).parent().find(".hide-text").hide();
    });

});