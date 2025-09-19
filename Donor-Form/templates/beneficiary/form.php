<form method="post"
    id="aseef-form"
    class="aseef-form-class"
    enctype="multipart/form-data"
    action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
    novalidate>


    <!-- Success Modal -->
    <div id="submission-modal" class="submission-modal" style="display: none;">
        <div class="modal-content">
            <div id="modal-message"></div>
            <button id="modal-home-btn" class="modal-home-btn" type="button">Back to Home</button>
        </div>
    </div>



    <script>
        // Check for submission status and show modal
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('submission-modal');
            const modalMessage = document.getElementById('modal-message');
            const homeBtn = document.getElementById('modal-home-btn');
            const homeUrl = '<?php echo esc_url(home_url()); ?>'; // WordPress home URL

            // Handle home button click
            homeBtn.addEventListener('click', function() {
                window.location.href = homeUrl;
            });

            // Check URL parameters
            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.has('submission')) {
                const status = urlParams.get('submission');
                if (status === 'success') {
                    showModal('Your submission has been received successfully! Thank you.');
                } else if (status === 'pending') {
                    showModal('Your request is pending for review. Thank you for your patience.');
                } else if (status === 'approved') {
                    showModal('Your previous submission was approved. Thank you!');
                } else if (status === 'exists') {
                    showModal('You already have a submission. Please wait while we process it.');
                }

                // Clear the parameter from URL without reload
                window.history.replaceState({}, document.title, window.location.pathname);
            }

            function showModal(message) {
                modalMessage.textContent = message;
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
            }
        });
    </script>




    <!-- Add WordPress nonce field -->
    <input type="hidden" name="action" value="my_plugin_submit">
    <!-- ✅ Nonce field -->
    <?php wp_nonce_field('my_plugin_form', 'my_plugin_nonce'); ?>



    <div class="heading">Beneficiary Form</div>

    <!-- Step 1 - Personal Details -->
    <div class="form-step step-1 active">
        <div>
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name*</label>
                    <input type="text" name="FirstName" id="first_name" placeholder="First Name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name*</label>
                    <input type="text" name="LastName" id="last_name" placeholder="Last Name" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email*</label>
                    <input type="email" name="EmailAddress" id="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number*</label>
                    <input type="tel" name="PhoneNumber" id="phone" pattern="^\+?[0-9]{10,14}$" placeholder="Phone Number" required>
                </div>
            </div>
            <div class="address-group">
                <div class="form-group">
                    <label for="street_address">Street Address*</label>
                    <input type="text" name="Address1" id="street_address" placeholder="Street Address" required>
                </div>
                <div class="form-group">
                    <label for="city">City*</label>
                    <input type="text" name="City" id="city" placeholder="City" required>
                </div>
                <div class="form-group">
                    <label for="state">Province*</label>
                    <input type="text" name="State" id="state" placeholder="State" required>
                </div>
                <div class="form-group">
                    <label for="zip">Postal Code*</label>
                    <input type="text" name="ZipCode" id="zip"
                        placeholder="Postal Code" required>
                </div>
            </div>


        </div>
        <div>
            <!-- Service Selection -->
            <h5 class="assistance-Heading ">Which support service do you need assistance with?</h5>
            <div class="service-option-container">
                <div class="service-option">
                    <input type="radio" id="phone_request" name="service_type" value="Phone Request" required>
                    <label for="phone_request">
                        Phone Request
                        <div class="service-description">Request a phone for communication purposes</div>
                    </label>
                </div>
                <div class="service-option">
                    <input type="radio" id="calling_card" name="service_type" value="Calling Card Request">
                    <label for="calling_card">
                        Calling Card Request
                        <div class="service-description">Request calling cards for communication</div>
                    </label>
                </div>
                <div class="service-option">
                    <input type="radio" id="helping_hero" name="service_type" value="Helping Hero Request">
                    <label for="helping_hero">
                        Helping Hero Request
                        <div class="service-description">Request assistance from our helping heroes</div>
                    </label>
                </div>
            </div>
            <div id="service-error" class="error" style="display:none;">Please select a service type</div>
        </div>
    </div>

    <!-- Step 2 Content Placeholders - Initially hidden -->
    <!-- Phone Request Step 2 -->
    <div class="form-step step-2 step-phone">


        <!-- Phone Request Additional Fields -->
        <div class="phone-request-fields" id="phoneRequestFields">
            <h6>Additional Information</h6>
            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" name="DateOfBirth" id="dob">
                </div>
                <div class="form-group">
                    <label for="ssn">Social Security Number (Last 4 digits)</label>
                    <input type="text" name="SSN" id="ssn" placeholder="XXXX" maxlength="4" pattern="[0-9]{4}">
                </div>
            </div>
            <div class="form-row">
                <!-- Program ID -->
                <div class="form-group">
                    <label for="program_id">Program ID</label>
                    <div class="input-with-tooltip">
                        <input type="text" name="ProgramID" id="program_id" placeholder="Program ID (if applicable)">

                        <!-- Tooltip Icon -->
                        <span class="custom-tooltip">
                            ℹ️
                            <span class="custom-tooltip-text">
                                Enter any known approved county, state, or federal programs you are currently receiving
                                support (SNAP, VA Benefits Programs, etc.)
                            </span>
                        </span>
                    </div>
                </div>

                <!-- Reference Charity Box -->
                <div class="form-group">
                    <label for="reference_charity">Reference Charity Box</label>
                    <div class="input-with-tooltip">
                        <select name="ReferenceCharity" id="reference_charity">
                            <option value="">Select a charity (optional)</option>
                            <option value="Red Cross">Red Cross</option>
                            <option value="Salvation Army">Salvation Army</option>
                            <option value="United Way">United Way</option>
                            <option value="Veterans Affairs">Veterans Affairs</option>
                            <option value="Local Community Center">Local Community Center</option>
                            <option value="Other">Other</option>
                        </select>

                        <!-- Tooltip Icon -->
                        <span class="custom-tooltip">
                            ℹ️
                            <span class="custom-tooltip-text">
                                Enter any charities that recommended you to submit for the Cell Phones For Soldiers Veteran
                                Mobile Program (Ex: Purple Heart Foundation)
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="sponsor_type">Sponsor Type</label>

            <div class="input-with-tooltip">
                <input type="text" name="Sponsor" id="sponsor_type" placeholder="Sponsor Type">

                <!-- Tooltip Icon -->
                <span class="custom-tooltip">
                    ℹ️
                    <span class="custom-tooltip-text">
                        Enter any official community or government organization Point of Contact Information that can
                        justify your requirement (VSO, VA Officers, Church Officials, Other Charity Organizations, etc.).
                    </span>
                </span>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="years_branch">Years Served and Branch*</label>
                <input type="text" name="years_served_branch" id="years_branch" placeholder="Years and Branch">
            </div>

            <div class="form-group">
                <label for="income">Self Declared Income*</label>
                <input type="text" name="self_declared_income" id="income" placeholder="Self Declared Income">
            </div>
        </div>

        <div class="form-group">
            <label for="low_income_programs">Any Low Income Programs? (optional)</label>
            <textarea name="income_program" id="low_income_programs" placeholder="Any Low Income Program" rows="3"></textarea>
        </div>

        <div class="row">
            <div class="form-group">
                <label for="dd214-upload">Upload file (DD214)*</label>
                <div style="display:flex; align-items: center; gap: 20px;">
                    <div class="upload-wrapper">
                        <button type="button" class="upload-btn" id="uploadTrigger">📎 Upload File</button>
                        <input type="file" name="dd214" id="dd214-upload" accept=".pdf,.jpg,.jpeg,.png,.gif" style="display:none;">
                    </div>
                    <div class="file-info">Allowed types: PDF, JPG, PNG, GIF, Max size: 5MB</div>
                </div>
            </div>

            <div class="form-group">
                <label for="discharge_type">Type of Discharge*</label>
                <input type="text" name="type_of_discharge" id="discharge_type" placeholder="Type Of Discharge">
            </div>
        </div>

        <div class="form-group">
            <label for="discharge_explain">Explanation if not Honorable (optional)</label>
            <textarea placeholder="Explanation if DD214 shows anything other than honorable (optional)" name="dd214_explanation" id="discharge_explain" rows="1"></textarea>
        </div>

        <p style="font-size: 14px; background-color: #f9f9f9; padding: 10px; border: 1px solid #eee; border-radius: 5px; margin: 0 0 20px 0;">
            <b>Notes:</b><br>
            All Veterans
            who submit a Cell Phones For Soldier (CPFS) veteran application for the Mobile Program
            automatically grants approval for CPFS and partners to search for available statewide and federal lifeline
            programs (California LifeLine, etc.) across the country that can potentially satisfy this requirement. If
            the veteran qualifies for a state or federal lifeline program, CPFS will work with the program to provide
            the veteran with a Cell Phones with 12-month services through the state program. If a veteran doesn't
            qualify for a state or federal lifeline program, Cell Phones For Soldiers will review the application for
            the CPFS Mobile Program. State and Federal lifeline program decisions have no impact on receiving approval
            from the Cell Phones For Soldiers Veteran Mobile Program.
        </p>

        <button type="submit" name="my_plugin_submit" class="submit-btn">Submit</button>
    </div>

    <!-- Calling Card Request Step 2 -->
    <div class="form-step step-2 step-calling">

        <!-- Card Quantity -->
        <div class="form-row">
            <div class="form-group">
                <label for="card_quantity" style="font-weight:800;">Number of Phone Cards Requested*</label>
                <input type="number" name="card_quantity" id="card_quantity" min="1" max="10" placeholder="Number Of phone Cards Requested">
            </div>

        </div>

        <!-- Address Type (Radio Buttons) -->
        <div class="form-group">
            <label style="font-weight:800;">Address Type*</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="address_type" value="APO">
                    APO – Army Post Office
                </label>
                <label>
                    <input type="radio" name="address_type" value="FPO">
                    FPO – Fleet Post Office
                </label>
                <label>
                    <input type="radio" name="address_type" value="DPO">
                    DPO – Diplomatic Post Office
                </label>
            </div>
        </div>

        <button type="submit" name="my_plugin_submit" class="submit-btn">Submit</button>
    </div>


    <!-- Helping Hero Request Step 2 -->
    <div class="form-step step-2 step-helping">

        <!-- Card Quantity -->
        <div class="form-row">
            <div class="form-group">
                <label for="help_card_quantity">Total Cost / Funding Request</label>
                <input type="number" name="help_card_quantity" id="help_card_quantity" min="1" max="" placeholder="$">
            </div>

        </div>


        <div class="form-group">
            <label for="help_description">Description / Any thing we should know</label>
            <textarea name="help_description" id="help_description" rows="4"
                placeholder="Add details here"></textarea>
        </div>

        <button type="submit" name="my_plugin_submit" class="submit-btn">Submit</button>
    </div>

    <!-- Status popup overlay -->
    <div id="status-popup-overlay" class="status-popup-overlay" style="display: none;">
        <div class="status-popup">
            <p id="status-popup-message" class="status-popup-message"></p>
            <button id="status-popup-ok" class="status-popup-button">OK</button>
        </div>
    </div>
</form>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const step1 = document.querySelector(".step-1");
        const step2s = document.querySelectorAll(".step-2");
        const serviceRadios = document.querySelectorAll('input[name="service_type"]');
        const serviceError = document.getElementById("service-error");
        const phoneRequestFields = document.getElementById("phoneRequestFields");

        // Add event listeners for service type radio buttons
        serviceRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'Phone Request') {
                    phoneRequestFields.classList.add('show');
                } else {
                    phoneRequestFields.classList.remove('show');
                }

                showStep2(this.value);

            });
        });
        // Function to show the appropriate step 2
        function showStep2(serviceType) {
            // Hide all step 2s first
            step2s.forEach(step => {
                step.classList.remove("show");
                // Add a small delay before removing display block to allow transition
                setTimeout(() => {
                    step.style.display = "none";
                }, 500);
            });

            // Show the selected step 2
            const serviceStepMap = {
                "Phone Request": "step-phone",
                "Calling Card Request": "step-calling",
                "Helping Hero Request": "step-helping"
            };

            const selectedStep = document.querySelector(`.${serviceStepMap[serviceType]}`);
            selectedStep.style.display = "block";

            // Trigger the animation after a small delay
            setTimeout(() => {
                selectedStep.classList.add("show");

                // Scroll to the step 2 section
                selectedStep.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 10);
        }
        // File upload triggers
        document.getElementById("uploadTrigger").addEventListener("click", function() {
            document.getElementById("dd214-upload").click();
        });

        // File input change handlers
        document.getElementById("dd214-upload").addEventListener("change", function(e) {
            const button = document.getElementById("uploadTrigger");
            button.textContent = e.target.files.length ? `📎 ${e.target.files[0].name}` : "📎 Upload File";
        });

        // Format SSN input to only allow numbers
        document.getElementById('ssn').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>