<?php // /include/course_details_modal.php ?>
<div class="modal fade" id="courseDetailModal" tabindex="-1" role="dialog" aria-labelledby="courseModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="courseModalTitle">Course Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <!-- All your curriculum content goes here -->
                <h4 id="curriculumCourseName"></h4>
                <!-- etc. -->
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Back to List</button>
                <button type="button" class="btn btn-primary open-registration-modal" data-dismiss="modal">
                    Proceed to Registration
                </button>
            </div>
        </div>
    </div>
</div>