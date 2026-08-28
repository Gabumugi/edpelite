<!-- register_form.php -->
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
                            <div id="country-display-text" class="form-control" style="background-color: #e9ecef;">Select Country...</div>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown"></button>
                                <div class="dropdown-menu dropdown-menu-right w-100" id="country-dropdown"></div>
                            </div>
                        </div>
                        <input type="hidden" id="country_input" name="country" value="">
                    </div>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Training Center (Onsite Only)</label>
                        <div class="input-group">
                            <div id="center-display-text" class="form-control" style="background-color: #e9ecef;">Select an Onsite Center...</div>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown"></button>
                                <div class="dropdown-menu dropdown-menu-right w-100" id="center-dropdown">
                                    <a class="dropdown-item center-option" href="#" data-center-name="Nairobi" data-center-fee="0">Nairobi</a>
                                    <a class="dropdown-item center-option" href="#" data-center-name="Mombasa" data-center-fee="100">Mombasa</a>
                                    <a class="dropdown-item center-option" href="#" data-center-name="Pretoria" data-center-fee="250">Pretoria</a>
                                    <a class="dropdown-item center-option" href="#" data-center-name="Lagos" data-center-fee="300">Lagos</a>
                                    <a class="dropdown-item center-option" href="#" data-center-name="Cairo" data-center-fee="200">Cairo</a>
                                    <a class="dropdown-item center-option" href="#" data-center-name="Dubai" data-center-fee="500">Dubai</a>
                                    <a class="dropdown-item center-option" href="#" data-center-name="London" data-center-fee="650">London</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item center-option" href="#" data-center-name="Online" data-center-fee="0">Not Applicable / Online</a>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="training_center" name="training_center" value="Online">
                        <input type="hidden" id="training_center_fee" value="0">
                    </div>
                </div>
            </div>

            <hr>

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
                <button type="button" class="btn btn-secondary" id="backToCurriculumBtn">« [BACK]</button>
                <button type="button" class="btn btn-info" id="printRegFormBtn">[ PRINT ]</button>
                <button type="submit" class="btn btn-primary">[ SUBMIT ]</button>
            </div>
        </form>
    </div>
</div>
