<div class="phone-donation-form">
    <h2 style="text-align: center; margin-bottom: 30px; font-size: 28px; color: #333;">Donation Form</h2>



    <form id="phoneDonationForm" method="POST">
        <!-- Step 1: Basic Information -->
        <div class="form-step active" id="step1">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First name<span class="required">*</span></label>
                    <input type="text" id="first_name" name="first_name" placeholder="First name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name<span class="required">*</span></label>
                    <input type="text" id="last_name" name="last_name" placeholder="Last Name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address<span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number<span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="street_address">Street Address<span class="required">*</span></label>
                    <input type="text" id="street_address" name="street_address" placeholder="Street Address" required>
                </div>
                <div class="form-group">
                    <label for="street_address_2">Address Line 2<span class="required">*</span></label>
                    <input type="text" id="street_address_2" name="street_address_2" placeholder="Address line 2"
                        required>
                </div>
                <div class="form-group">
                    <label for="state">State<span class="required">*</span></label>
                    <select id="state" name="state" required style="padding: 0 0 0 8px;">
                        <option value="">Select a state</option>
                        <option value="AL">Alabama (AL)</option>
                        <option value="AK">Alaska (AK)</option>
                        <option value="AZ">Arizona (AZ)</option>
                        <option value="AR">Arkansas (AR)</option>
                        <option value="CA">California (CA)</option>
                        <option value="CO">Colorado (CO)</option>
                        <option value="CT">Connecticut (CT)</option>
                        <option value="DE">Delaware (DE)</option>
                        <option value="FL">Florida (FL)</option>
                        <option value="GA">Georgia (GA)</option>
                        <option value="HI">Hawaii (HI)</option>
                        <option value="ID">Idaho (ID)</option>
                        <option value="IL">Illinois (IL)</option>
                        <option value="IN">Indiana (IN)</option>
                        <option value="IA">Iowa (IA)</option>
                        <option value="KS">Kansas (KS)</option>
                        <option value="KY">Kentucky (KY)</option>
                        <option value="LA">Louisiana (LA)</option>
                        <option value="ME">Maine (ME)</option>
                        <option value="MD">Maryland (MD)</option>
                        <option value="MA">Massachusetts (MA)</option>
                        <option value="MI">Michigan (MI)</option>
                        <option value="MN">Minnesota (MN)</option>
                        <option value="MS">Mississippi (MS)</option>
                        <option value="MO">Missouri (MO)</option>
                        <option value="MT">Montana (MT)</option>
                        <option value="NE">Nebraska (NE)</option>
                        <option value="NV">Nevada (NV)</option>
                        <option value="NH">New Hampshire (NH)</option>
                        <option value="NJ">New Jersey (NJ)</option>
                        <option value="NM">New Mexico (NM)</option>
                        <option value="NY">New York (NY)</option>
                        <option value="NC">North Carolina (NC)</option>
                        <option value="ND">North Dakota (ND)</option>
                        <option value="OH">Ohio (OH)</option>
                        <option value="OK">Oklahoma (OK)</option>
                        <option value="OR">Oregon (OR)</option>
                        <option value="PA">Pennsylvania (PA)</option>
                        <option value="RI">Rhode Island (RI)</option>
                        <option value="SC">South Carolina (SC)</option>
                        <option value="SD">South Dakota (SD)</option>
                        <option value="TN">Tennessee (TN)</option>
                        <option value="TX">Texas (TX)</option>
                        <option value="UT">Utah (UT)</option>
                        <option value="VT">Vermont (VT)</option>
                        <option value="VA">Virginia (VA)</option>
                        <option value="WA">Washington (WA)</option>
                        <option value="WV">West Virginia (WV)</option>
                        <option value="WI">Wisconsin (WI)</option>
                        <option value="WY">Wyoming (WY)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="city">City<span class="required">*</span></label>
                    <input type="text" id="city" name="city" placeholder="City" required>
                </div>
                <div class="form-group">
                    <label for="postal_code">Postal Code<span class="required">*</span></label>
                    <input type="text" id="postal_code" name="postal_code" placeholder="Postal Code" required>
                </div>
            </div>

            <div class="donation-options">
                <h3>How would you like to donate?</h3>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="donate_money" name="donation_type" onchange="showStepByType(this.value)"
                            value="money">
                        <label for="donate_money">Donate Money</label>
                    </div>
                    <!-- <div class="radio-option">
                        <label>
                            <input type="radio" name="donation_type" onclick="window.open('https://www.paypal.com/donate/?hosted_button_id=ZRK4M9XGGQZ6G','_blank')">
                            Donate Money
                        </label>
                    </div> -->
                    <div class="radio-option">
                        <input type="radio" id="donate_phone" name="donation_type" onchange="showStepByType(this.value)"
                            value="phone">
                        <label for="donate_phone">Donate Phone</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="welcome_kit" name="donation_type" onchange="showStepByType(this.value)"
                            value="welcome_kit">
                        <label for="welcome_kit">Request Welcome Kit</label>
                    </div>
                    <div class="radio-option highlight-option">
                        <input type="radio" id="drop_off_location" name="donation_type"
                            onchange="showStepByType(this.value)" value="drop_off_location">
                        <label for="drop_off_location">Become An Drop-Off Location</label>
                    </div>
                </div>
            </div>

        </div>
        <div class="form-step" id="step2_money">
            <div class="donation-header">
                <div class="donation-icon">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iOCIgZmlsbD0iIzAwNjZDQyIvPgo8dGV4dCB4PSIyMCIgeT0iMjQiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0id2hpdGUiPkNQRlM8L3RleHQ+Cjwvc3ZnPg=="
                        alt="CPFS" style="width: 40px; height: 40px;">
                </div>
                <div class="donation-text">
                    <h3>Donate Money to Cell Phone For Soldiers</h3>
                    <p>Provide a one time donation or donate monthly to help military members stay connected!</p>
                </div>
            </div>

            <!-- <div class="amount-selection">
                <div class="amount-options">
                    <button type="button" class="amount-btn" data-amount="25">
                        $25<br><span class="amount-currency">USD</span>
                    </button>
                    <button type="button" class="amount-btn" data-amount="50">
                        $50<br><span class="amount-currency">USD</span>
                    </button>
                    <button type="button" class="amount-btn" data-amount="100">
                        $100<br><span class="amount-currency">USD</span>
                    </button>
                    <button type="button" class="amount-btn other-amount" data-amount="other">
                        Other
                    </button>
                </div>
                <input type="hidden" id="selected_amount" name="selected_amount" value="">
                <input type="number" id="custom_amount" name="custom_amount" placeholder="Enter custom amount"
                    style="display: none; margin-top: 15px; width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div> -->

            <!-- <div class="donation-options" style="margin-top: 25px;">
                <div class="checkbox-group">
                    <input type="checkbox" id="cover_fees" name="cover_fees" value="1">
                    <label for="cover_fees">Add $0.00 USD to help cover the fees.</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="monthly_donation" name="monthly_donation" value="1">
                    <label for="monthly_donation">Make this a monthly donation</label>
                </div>
            </div> -->

            <!-- <a type="button" class="payment-btn paypal-btn" href="https://www.paypal.com/donate/?hosted_button_id=ZRK4M9XGGQZ6G">
                    Donate
            </a> -->

            <!-- <div class="payment-methods" style="margin-top: 30px;">
                <button type="button" class="payment-btn paypal-btn">
                    🅿️ Donate with PayPal
                </button>
                <button type="button" class="payment-btn card-btn">
                    Donate with Debit or Credit Card
                </button>
            </div> -->
            <div class="form-group mt-3" style="max-width: 250px;">
                <label for="custom_amount">Donation Amount</label>
                <input type="text" id="custom_amount" name="custom_amount" placeholder="Amount" value="">
            </div>
            <div style="display: flex; justify-content: end; gap: 12px; margin-top: 20px;">
                <button type="submit" class="btn">Continue</button>
                <button type="button" class="btn btn-full-width btn-secondary" onclick="goBack()">Back</button>
            </div>
        </div>

        <!-- Step 2: Drop-Off Location Details -->
        <div class="form-step" id="step2">
            <div class="drop-off-fields">
                <div class="form-group">
                    <label for="location_name">Is this a new location or an update?</label>
                    <select id="location_name" name="location_name" style="padding: 0 0 0 8px;">
                        <option value="">Select your option</option>
                        <option value="new_location">This is a new location</option>
                        <option value="update_location">This is an update to an existing location</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="location_phone">Remarks</label>
                    <textarea id="location_phone" name="location_phone" rows="4"
                        placeholder="Enter your remarks..."></textarea>
                </div>

                <div class="form-group">
                    <label for="boxes_requested">Number of Drop-Off Boxes Requested</label>
                    <input type="text" id="boxes_requested" name="boxes_requested" placeholder="Custom" value="">
                    <div class="quantity-buttons">
                        <button type="button" class="quantity-btn" onclick="setQuantity(50)">50</button>
                        <button type="button" class="quantity-btn" onclick="setQuantity(100)">100</button>
                        <button type="button" class="quantity-btn" onclick="setQuantity(200)">200</button>
                        <button type="button" class="quantity-btn" onclick="setQuantity(500)">500</button>
                        <button type="button" class="quantity-btn" onclick="setQuantity(1000)">1000</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Drop-Off location business hours</label>
                    <div class="time-options">
                        <div class="time-option">
                            <input type="checkbox" id="morning" name="business_hours[]" value="8-12 Morning">
                            <label for="morning">8-12 Morning</label>
                        </div>
                        <div class="time-option highlight-time">
                            <input type="checkbox" id="noon" name="business_hours[]" value="1-4 Noon">
                            <label for="noon">1-4 Noon</label>
                        </div>
                        <div class="time-option">
                            <input type="checkbox" id="evening" name="business_hours[]" value="4-7 Evening">
                            <label for="evening">4-7 Evening</label>
                        </div>
                        <div class="time-option">
                            <input type="checkbox" id="full_day" name="business_hours[]" value="Available 24 Hours">
                            <label for="full_day">Available 24 Hours</label>
                        </div>
                    </div>
                </div>

                <div style="display: flex ; justify-content: end ; gap: 12px;">
                    <button type="submit" class="btn btn-full-width">Submit</button>
                    <button type="button" class="btn btn-full-width btn-secondary" onclick="goBack()"
                        style="margin-top: 15px;">Back</button>

                </div>
            </div>
        </div>


        <!-- Step 2: Welcome Kit -->
        <div class="form-step" id="step2_welcome_kit">
            <div class="form-group">
                <label for="welcome_kit_location">Location Name</label>
                <input type="text" id="welcome_kit_location" name="welcome_kit_location"
                    placeholder="Your location name">
            </div>


            <div class="form-group">
                <label for="welcome_kit_quantity">Number of Welcome Kits Requested</label>
                <input type="number" id="welcome_kit_quantity" name="welcome_kit_quantity" min="1" value="">
            </div>



            <div class="form-group">
                <label for="welcome_kit_instructions">Remarks</label>
                <textarea id="welcome_kit_instructions" name="welcome_kit_instructions" rows="4"
                    placeholder="Enter your remarks..."></textarea>
            </div>

            <div style="display: flex; justify-content: end; gap: 12px;">
                <button type="submit" class="btn">Submit Request</button>
                <button type="button" class="btn btn-secondary" onclick="goBack()">Back</button>
            </div>
        </div>

        <!-- Step 2: Donate Phone -->
        <div class="form-step" id="step2_phone">
            <div class="form-group">
                <label style="padding: 0 0 7px 0;">How many devices are being donated?</label>

                <div>
                    <input type="number" class="form-control" id="device_quantity" name="device_quantity" min="1"
                        placeholder="Enter quantity">
                </div>
            </div>

            <div id="ShipstationMessage" style="font-size: 14px;">For More than 10 devices CPFS manage prepaid shipping
                for you through our
                partner Shipstation.</div>



            <div style="margin: 25px 0;">
                <label id="deviceDetailsHeader" style="margin: 10px 0 ; display:none;">Device Details
                    (optional):</label>
                <table id="deviceTable" class="tabledevice"
                    style="width:100%; border-collapse: collapse; display:none;">
                    <thead>
                        <tr>
                            <th>Device Type</th>
                            <th>Device Brand</th>
                            <th>Device Model</th>
                            <th>Year of Manufacture</th>
                            <th>Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Rows will be inserted dynamically -->
                    </tbody>
                </table>
                <button type="button" id="addRowBtn" class="btn btn-second" style="display:none; margin-top:10px;">+ Add
                    Another
                    Device</button>
            </div>




            <!-- ------------------------------------------------------- -->
            <div id="createOrderContent" style="display:none; margin-top: 24px;">
            </div>


            <div style="display: flex ; justify-content: end ; gap: 12px;">
                <button id="hideSubmitBtn" type="submit" class="btn">Submit</button>
                <!-- <button type="button" class="btn btn-full-width btn-secondary" onclick="goBack()"
                            style="margin-top: 15px;">Back</button> -->
            </div>
        </div>
    </form>




    <!-- Success Screens (hidden by default) -->
    <!-- Money Donation Success -->
    <div class="form-step" id="step3_money">
        <div class="success-screen">
            <h2 style="text-align: center; font-size: 32px; margin-bottom: 20px;">You just made a real impact.</h2>
            <p style="text-align: center; font-size: 18px;">Your support helps us provide essential resources to our
                troops and veterans. A conformation has beed sent to your email.</p>
            <p style="text-align: center; font-size: 16px;"><a id="successEmailLink_money" href="mailto:"></a></p>
            <button class="btn" onclick="location.reload()" style="margin: 30px auto 0; display: block;">Return to
                Form</button>
        </div>
    </div>

    <!-- Phone Donation Success -->
    <div class="form-step" id="step3_phone">
        <div class="success-screen">
            <h2 style="text-align: center; font-size: 32px; margin-bottom: 30px;">Thank you for your kindness</h2>
            <p style="text-align: center; font-size: 18px; margin-bottom: 30px; font-weight: 600;">We have sent all of
                the details to <a id="successEmailLink_phone" href="mailto:"></a></p>
            <p style="text-align: center; font-size: 16px; font-weight: 600; margin-bottom: 30px;">On behalf of Cell
                Phones For Soldiers and the troops and veterans that benefit from your generous donation, thank you!
                Each donated device allows Cell Phones For Soldiers to fulfill the mission of serving troops and
                veterans with free communication services and emergency funding. <br> Please follow the packing and
                shipping instructions below to avoid damage to the devices during shipping.
            </p>
            <!--e-label box html-->
            <div
                style="background-color: #f1f1f1; padding: 40px; border-radius: 10px; max-width: 1000px; margin: auto; font-family: Arial, sans-serif;">
                <ul style="padding-left: 20px; margin-bottom: 30px; color: #333; font-size: 16px; line-height: 1.6;">
                    <h4 style="margin: 20px 0;">1. Print your prepaid shipping label:</h4>
                    <li>Please print out the UPS Ground labels and make sure that all the addresses are readable and
                        accurate. </li>
                    <li>You can print out the label created by the Ship Station process with CPFS paying for 10+ phones.
                    </li>
                    <li>Less than 10 phones, you can print out the following shipping label to put on the package as you
                        deliver it to the local post office.</li>
                    <li>Count the number of donated phones for your records.</li>
                    <h4 style="margin: 20px 0;">2. Packing your boxes:</h4>
                    <li>
                        Please use reasonably sized boxes to avoid heavy handling. Place the phones flat across the
                        bottom of the box and layer them with newspaper or bubble wrap.
                    </li>
                    <li>Keep batteries attached to phones. If there is no battery, please tape over terminal ends.
                    </li>
                    <li>Due to federal regulations, you must print two "Lithium Ion or Lithium Polymer Rechargeable
                        Batteries Inside" labels for each package, both of which can be found here . Place the 8 ½ x 11
                        label inside of the box and save the 5.5 inch label to affix to the outside.</li>
                    <h4 style="margin: 20px 0;">3. Labeling your boxes:</h4>
                    <li>Attach your prepaid UPS Ground shipping label(s) to the box(es). Make note of the reference
                        numbers from the labels, tracking number and the number of phones shipped.</li>
                    <li> Affix the remaining battery label to the outside of the box.</li>
                    <h4 style="margin: 20px 0;">4. Shipping your boxes:</h4>
                    <li>Deliver your boxes to a UPS driver or to a local UPS Store or drop-off location. <a
                            href="http://www.ups.com/dropoff?loc=en_US&WT.svl=PriNav">(find a
                            location here)</a></li>
                    <li>
                        You will not receive an emailed confirmation once the package arrives. Head <a
                            href="https://www.cellphonesforsoldiers.com/wp-content/uploads/2024/07/Tax_Donation_Form.pdf">
                            here</a> to print your
                        donation receipt.</li>
                </ul>
                <p>If you have any questions please contact info@cellphonesforsoldiers.com or call 1-800-982-0972.

                    Again, we want to express our gratitude for your contribution. The success and growth of these
                    programs is directly impacted by your considerate support. <br>

                    Many Thanks, <br>

                    Cell Phones For Soldiers</p>
                <div style="display: flex; justify-content: space-between;">
                    <button id="PhoneDonateLabelDownload"
                        style="background-color: #444; color: white; border: none; padding: 12px 24px; font-size: 16px; border-radius: 6px; cursor: pointer;">
                        Download E-Label
                    </button>
                    <div id="hideThisOne"><a
                            href="https://www.cellphonesforsoldiers.com/wp-content/uploads/2025/07/Stonehallow-Shipping-Label.pdf"
                            target="_blank"><button id=""
                                style="background-color: #444; color: white; border: none; padding: 12px 24px; font-size: 16px; border-radius: 6px; cursor: pointer;">
                                Download E-Label
                            </button></a>
                    </div>
                    <a href="https://www.cellphonesforsoldiers.com/wp-content/uploads/2024/07/Battery_Label.png"
                        target="_blank"><button id=""
                            style="background-color: #444; color: white; border: none; padding: 12px 24px; font-size: 16px; border-radius: 6px; cursor: pointer;">
                            Download battery Declaration
                        </button></a>
                </div>
            </div>

            <?php
            echo '<button class="btn" onclick="window.location.href=\'' . esc_url(home_url()) . '\'" style="margin: 40px auto 0; display: block;">Return to Home</button>';
            ?>
        </div>
    </div>

    <!-- Welcome Kit Success -->
    <div class="form-step" id="step3_welcome_kit">
        <div class="success-screen">
            <h2 style="text-align: center; font-size: 32px; margin-bottom: 20px;">Thank you for requesting a Welcome
                Kit!</h2>
            <p style="text-align: center; font-size: 18px;">Your welcome kit will be shipped to the address you
                provided. A confirmation has been sent to your email.</p>
            <p style="text-align: center; font-size: 16px;"><a id="successEmailLink_welcome_kit" href="mailto:"></a></p>
            <?php
            echo '<button class="btn" onclick="window.location.href=\'' . esc_url(home_url()) . '\'" style="margin: 40px auto 0; display: block;">Return to Home</button>';
            ?>
        </div>
    </div>

    <!-- Drop-Off Location Success -->
    <div class="form-step" id="step3_dropoff">
        <div class="success-screen">
            <h2 style="text-align: center; font-size: 32px; margin-bottom: 40px;">You’re making a difference <br> Thank
                you for offering your location as a drop-off point!</h2>
            <p style="text-align: center; font-size: 18px; margin-bottom: 40px; font-weight: 700;">We have sent all of
                the details to<a id="successEmailLink_dropoff" href="mailto:"></a></p>
            <p style="text-align: center; font-size: 16px; margin: auto; width: 50%; font-weight: 600;">We’ve received
                your details and truly appreciate your generous support. Our team will review the information and get in
                touch shortly to confirm the next steps.</p>
            <?php
            echo '<button class="btn" onclick="window.location.href=\'' . esc_url(home_url()) . '\'" style="margin: 40px auto 0; display: block;">Return to Home</button>';
            ?>
        </div>
    </div>
</div>
<!-- Hidden templates -->
<div id="shipengineFormsTemplate" style="display:none;">
    <p>Is your pickup address same as shipping address?</p>
    <div style="display:flex; gap:10px;">
        <div class="radio-option">
            <input type="radio" id="pickup_yes" name="pickup_same_as_shipping" value="yes" checked>
            <label for="pickup_yes">Yes</label>
        </div>
        <div class="radio-option">
            <input type="radio" id="pickup_no" name="pickup_same_as_shipping" value="no">
            <label for="pickup_no">No</label>
        </div>
    </div>
    <?php //echo do_shortcode('[shipengine_shipment_and_label_form]'); 
    ?>
    <?php echo do_shortcode('[shipengine_full_service_form]'); ?>




    <script>
        function showStepByType(donationType) {
            const stepMap = {
                'drop_off_location': 'step2',
                'phone': 'step2_phone',
                'money': 'step2_money',
                'welcome_kit': 'step2_welcome_kit'
            };
            // remove active class from all
            document.querySelectorAll('.form-step').forEach((form, index) => {
                if (index !== 0) {
                    form.classList.remove('active');
                }
            });

            // add active to the selected one
            const stepId = stepMap[donationType];
            if (stepId) {
                document.getElementById(stepId).classList.add('active');
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            const pickupRadios = document.querySelectorAll("input[name='pickup_same_as_shipping']");
            const shipFromSection = document.getElementById("shipFromSection");

            if (pickupRadios.length > 0 && shipFromSection) {
                pickupRadios.forEach(radio => {
                    radio.addEventListener("change", function() {
                        if (this.value === "yes") {
                            // hide Ship From section
                            shipFromSection.style.display = "none";
                        } else {
                            // show Ship From section
                            shipFromSection.style.display = "block";
                        }
                    });
                });

                // run once on load to respect default selection
                const checked = document.querySelector("input[name='pickup_same_as_shipping']:checked");
                if (checked && checked.value === "no") {
                    shipFromSection.style.display = "block";
                } else {
                    shipFromSection.style.display = "none";
                }
            }
        });
    </script>
</div>
</div>