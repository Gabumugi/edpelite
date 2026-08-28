// =================================================================== //
//    JAVASCRIPT FOR COURSE DETAILS (PROSPERAS THEME)
// =================================================================== //

$(document).ready(function() {
    
    // --- 1. Tab Functionality ---
    $('.tab-btn').on('click', function() {
        const tabId = $(this).data('tab');
        
        // Update button states
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        
        // Show the correct content pane
        $('.tab-pane').removeClass('active');
        $('#tab-' + tabId).addClass('active');
    });

    // --- 2. AJAX Schedule Loading ---
    const schedulesTableBody = $('#schedules-table-body');

    function loadSchedules() {
        $.ajax({
            url: '/fetch_schedules.php',
            method: 'GET',
            dataType: 'json',
            data: { course_id: courseData.id },
            success: function(schedules) {
                schedulesTableBody.empty(); // Clear the loader

                if (schedules && schedules.length > 0) {
                    schedules.forEach(schedule => {
                        const feeForThisSchedule = schedule.training_mode === 'Online' ? courseData.onlineFee : courseData.onsiteFee;
                        
                        // Format dates nicely
                        const startDate = new Date(schedule.start_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                        const endDate = new Date(schedule.end_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });

                        const rowHTML = `
                            <tr>
                                <td>${startDate}</td>
                                <td>${endDate}</td>
                                <td>${courseData.onlineFee.toFixed(0)}</td>
                                <td>${courseData.onsiteFee.toFixed(0)}</td>
                                <td>
                                    <button class="enroll-btn open-registration-modal"
                                        data-courseid="${courseData.id}" 
                                        data-coursename="${courseData.name}"
                                        data-fee="${feeForThisSchedule}" 
                                        data-duration="${courseData.duration}"
                                        data-schedule-id="${schedule.schedule_id}"
                                        data-location="${schedule.location_city}" 
                                        data-mode="${schedule.training_mode}">
                                        Enroll
                                    </button>
                                </td>
                            </tr>
                        `;
                        schedulesTableBody.append(rowHTML);
                    });
                } else {
                    schedulesTableBody.append('<tr><td colspan="5" class="text-center p-4">No upcoming dates are currently scheduled.</td></tr>');
                }
            },
            error: function() {
                schedulesTableBody.html('<tr><td colspan="5" class="text-center p-4 text-danger">Could not load schedules. Please try again later.</td></tr>');
            }
        });
    }

    // --- 3. Initial Load ---
    loadSchedules();

});