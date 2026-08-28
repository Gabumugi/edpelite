<div class="modal fade" id="courseDetailModal" tabindex="-1" role="dialog" aria-labelledby="courseModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            
            <div class="modal-header d-flex justify-content-between align-items-center" >
                <div class="d-flex align-items-center">
                    <img src="/Infodata/Adept_Curriculum_Development.png" alt="Adept Elite Consulting Center Logo" class="adt-modal-header__logo">
                    <!--
                    <div>
                        <h5 class="modal-title mb-0"><strong>Course Details</strong></h5>
                        <small class="text-muted" id="courseModalTitle">Information & Registration</small>
                    </div>
                    -->
                </div>
                <div class="d-flex align-items-center">
                    <img src="/Infodata/Adept_Elite_Logode.png" alt="Accreditation Seal" class="adt-modal-header__seal">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>               

            <div class="modal-body" style="background-image: url('review/Adept_calm_bg.webp');">
                <!-- VIEW 1: CURRICULUM & DETAILS (Initially visible) -->
                <div id="curriculumView">
                    <div class="details-panel">
                        <h4 id="curriculumCourseName">Course Name Here</h4>
                        <hr>
                        <div class="row">
                            <div class="col-md-6"><strong>Fee (Onsite):</strong> <span class="h5 text-success">$<span id="curriculumCourseFeeOnsite">0.00</span></span></div>
                            <div class="col-md-6"><strong>Fee (Online):</strong> <span class="h5 text-primary">$<span id="curriculumCourseFeeOnline">0.00</span></span>
                            
                            <!--<small class="d-block text-muted">(20% Discount)</small>-->
                            
                            </div>
                        </div>
                        <div class="mt-2"><strong>Duration:</strong> <span id="curriculumCourseDuration">N/A</span> Days</div>
                        <hr>
                        <!--<p>
                            <button class="btn btn-outline-info btn-block" type="button" data-toggle="collapse" data-target="#pdfCollapseArea" aria-expanded="false" aria-controls="pdfCollapseArea">
                                <span class="view-text">▼ Review Course Curriculum</span>
                                <span class="hide-text" style="display:none;">▲ Hide Curriculum</span>
                            </button>
                        </p>-->
                        
                    <!-- INSIDE registration_modal.php -->

<!--<div class="collapse" id="pdfCollapseArea">
    <div class="card card-body" style="background-color: #f8f9fa;">
        
        
        <div class="pdf-viewer-container d-none d-md-block">
            <p class="text-muted text-center">Loading curriculum PDF...</p>
            <iframe id="pdf-viewer" src="" frameborder="0" style="display:none; width:100%; height:75vh;"></iframe>
        </div>

        
        <div class="html-viewer-container d-md-none">
            <p class="text-muted text-center">Loading curriculum...</p>
            <iframe id="html-viewer" src="" frameborder="0" style="display:none; width:100%; height:75vh; border: 1px solid #ccc; border-radius: 5px;"></iframe>
        </div>

    </div>
</div>-->
                        <hr>
                        <div class="mt-4 text-right">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><small>« Back to List</small></button>
                            <button type="button" class="btn btn-primary" id="proceedToRegisterBtn">Proceed to Registration »</button>
                        </div>
                    </div>
                </div>

                <!-- VIEW 2: REGISTRATION FORM (Initially Hidden) -->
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
                                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="registration_type" id="type_onsite" value="Onsite"><label class="form-check-label" for="type_onsite"><strong>[ Onsite ]</strong></label></div>
                                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="registration_type" id="type_online" value="Online" checked><label class="form-check-label" for="type_online"><strong>[ Online ]</strong></label></div>
                            </div>
                            <p><strong>Course Fees (per person):</strong> $<span id="modal_course_fee_display">0.00</span> USD</p>
                            
                            <div class="row">
                                <div class="col-md-6"><div class="form-group"><label for="student_name">Name of Applicant</label><input type="text" class="form-control" id="student_name" name="student_name" required></div></div>
                                <div class="col-md-6"><div class="form-group"><label>Country of Citizenship</label><div class="input-group"><div id="country-display-text" class="form-control" style="background-color: #e9ecef;">Select Country...</div><div class="input-group-append"><button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button><div class="dropdown-menu dropdown-menu-right w-100" id="country-dropdown"></div></div></div><input type="hidden" id="country_input" name="country" value=""></div></div>
                            </div>
                            
                            <div class="form-group"><label>Training Center (Onsite Only)</label>
                                <div class="input-group">
                                    
                                    
                                    <div id="center-display-text" class="form-control" style="background-color: #e9ecef;">Select an Onsite Center...</div>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                                        <div class="dropdown-menu dropdown-menu-right w-100" id="center-dropdown">
                                            
                                            
                                            <a class="dropdown-item center-option" href="#" data-center-name="Nairobi" data-center-fee="0">Nairobi</a>
                                            <a class="dropdown-item center-option" href="#" data-center-name="Mombasa" data-center-fee="100">Mombasa</a>
                                            <a class="dropdown-item center-option" href="#" data-center-name="Pretoria" data-center-fee="250">Pretoria</a>
                                            <a class="dropdown-item center-option" href="#" data-center-name="Lagos" data-center-fee="300">Lagos</a>
                                            <a class="dropdown-item center-option" href="#" data-center-name="Cairo" data-center-fee="200">Cairo</a>
                                            <a class="dropdown-item center-option" href="#" data-center-name="Dubai" data-center-fee="500">Dubai</a>
                                            <a class="dropdown-item center-option" href="#" data-center-name="London" data-center-fee="650">London</a>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="training_center" name="training_center" value="Online">
                                <input type="hidden" id="training_center_fee" value="0">
                            </div>
                            
                            
                            <!-- ====================================================== -->
<!--         *** START OF NEW DATES SECTION ***             -->
<!-- ====================================================== -->
<div class="form-group" id="registration-dates-section" style="display: none;">
    <label for="registration_date">Available Start Dates</label>
    <div class="input-group">
        <select class="form-control" id="registration_date" name="schedule_id" required>
            <!-- Dates will be loaded here by JavaScript -->
        </select>
        <div class="input-group-append">
            <span class="input-group-text" id="datesLoader" style="display: none;">
                <span class="spinner-border spinner-border-sm"></span>
            </span>
        </div>
    </div>
    <small class="form-text text-muted">Select a scheduled date or request a custom one.</small>
</div>
<!-- ====================================================== -->
<!--          *** END OF NEW DATES SECTION ***              -->
<!-- ====================================================== -->
                           
                           
                            <div class="row">
                                <div class="col-md-6"><div class="form-group"><label for="email_applicant">Email of Applicant</label><input type="email" class="form-control" id="email_applicant" name="email_applicant" required></div></div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="telephone">Telephone No.</label>
                                        <!-- ====================================================== -->
                                        <!--         *** START OF TELEPHONE HTML FIX ***            -->
                                        <!-- ====================================================== -->
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="tel-country-code">+254</span>
                                            </div>
                                            <input type="tel" class="form-control" id="telephone" name="telephone" placeholder="722 123 456" required>
                                        </div>
                                        <!-- ====================================================== -->
                                        <!--          *** END OF TELEPHONE HTML FIX ***             -->
                                        <!-- ====================================================== -->
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6"><div class="form-group"><label for="gender">Gender</label><select class="form-control" id="gender" name="gender" required><option value="" disabled selected>-- Select --</option><option value="Male">Male</option><option value="Female">Female</option><option value="Prefer not to say">Prefer not to say</option></select></div></div>
                                <div class="col-md-6"><div class="form-group"><label for="organization_name">Name of Organisation</label><input type="text" class="form-control" id="organization_name" name="organization_name"></div></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6"><div class="form-group"><label>Course Selected</label><input type="text" class="form-control" id="modal_course_name_display_2" readonly style="background-color: #e9ecef;"></div></div>
                                <div class="col-md-6"><div class="form-group"><label>Course ID</label><input type="text" class="form-control" id="modal_course_id_display" readonly style="background-color: #e9ecef;"></div></div>
                            </div>
                            <div class="form-group"><label for="num_individuals">Number of Individuals</label><input type="number" class="form-control" id="num_individuals" name="num_individuals" value="1" min="1" required></div>
                            <hr>
                            <div class="form-group"><label for="total_fees_usd">Fees Total (USD)</label><input type="text" class="form-control" id="total_fees_usd" name="total_fees_usd" readonly style="font-weight: bold; font-size: 1.2rem; background-color: #e9ecef;"></div>
                            <div class="form-group"><label for="invoicing_email">Invoicing Email</label><input type="email" class="form-control" id="invoicing_email" name="invoicing_email" required></div>
                            
                            <div class="modal-footer mt-4">
                                <button type="button" class="btn btn-secondary" id="backToCurriculumBtn"><small>« Back</small></button>
                                <button type="button" class="btn btn-info" id="printRegFormBtn"><small>Print</small></button>
                                <button type="submit" class="btn btn-primary"><small>Submit</small></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>