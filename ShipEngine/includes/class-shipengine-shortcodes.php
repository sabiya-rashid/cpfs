<?php

/**
 * ShipEngine Shortcodes
 * File: includes/class-shipengine-shortcodes.php
 */

if (!defined('ABSPATH')) {
    exit;
}

class ShipEngine_Shortcodes
{

    public function __construct()
    {
        add_shortcode('shipengine_form', array($this, 'shipment_form_shortcode'));
        add_shortcode('shipengine_label_form', array($this, 'label_form_shortcode'));
        add_shortcode('shipengine_pickup_form', array($this, 'pickup_form_shortcode'));
        add_shortcode('shipengine_rates', array($this, 'rates_shortcode'));
        add_shortcode('shipengine_tracking', array($this, 'tracking_shortcode'));
        add_shortcode('shipengine_dashboard', array($this, 'shipment_dashboard_shortcode'));
        add_shortcode('shipengine_shipment_and_label_form', array($this, 'shipment_and_label_form_shortcode'));
        add_shortcode('shipengine_full_service_form', array($this, 'full_service_form_shortcode'));
    }

    public function full_service_form_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Create Shipment, Label & Schedule Pickup',
            'submit_text' => 'Create & Schedule'
        ), $atts);

        ob_start();
?>
        <div class="shipengine-form-container">
            <!-- <h3><?php echo esc_html($atts['title']); ?></h3> -->
            <form id="shipengine-combined-form" class="shipengine-form">
                <!-- <form id="shipengine-full-service-form" class="shipengine-form"> -->
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section" id="shipFromSection">
                    <h4>Ship From</h4>
                    <div class="form-row">
                        <div style="margin-bottom: 20px;">
                            <label for="">Name</label>
                            <input type="text" name="ship_from_name" placeholder="Name" required>
                            <!-- <input type="text" name="ship_from_company" placeholder="Company"> -->
                        </div>
                    </div>
                    <div>
                        <label for="">Address</label>
                        <input type="text" name="ship_from_address1" placeholder="Address Line 1" required>
                    </div>
                    <!-- <input type="text" name="ship_from_address2" placeholder="Address Line 2"> -->
                    <div class="form-row">
                        <div>
                            <label for="">City</label>
                            <input type="text" name="ship_from_city" placeholder="City" required>
                        </div>
                        <div>
                            <label for="">State</label>
                            <input type="text" name="ship_from_state" placeholder="State" required>
                        </div>
                        <div>
                            <label for="">ZIP Code</label>
                            <input type="text" name="ship_from_zip" placeholder="ZIP Code" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div>
                            <label for="">Country</label>
                            <select name="ship_from_country" required>
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="GB">United Kingdom</option>
                            </select>
                        </div>
                        <div>
                            <label for="">Phone</label>
                            <input type="tel" name="ship_from_phone" placeholder="Phone">
                        </div>
                    </div>
                </div>



                <div class="form-section">
                    <h4>Package Details</h4>
                    <div class="form-row">
                        <div>
                            <label for="">Weight</label>
                            <input type="number" name="weight_value" placeholder="Weight" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Weight Unit</label>
                            <select class="select" name="weight_unit" required>
                                <option value="pound">Pounds</option>
                                <option value="ounce">Ounces</option>
                                <option value="kilogram">Kilograms</option>
                                <option value="gram">Grams</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div>
                            <label for="">Length</label>
                            <input type="number" name="length" placeholder="Length" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Width</label>
                            <input type="number" name="width" placeholder="Width" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Height</label>
                            <input type="number" name="height" placeholder="Height" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Dimension Unit</label>
                            <select class="select" name="dimension_unit" required>
                                <option value="inch">Inches</option>
                                <option value="centimeter">Centimeters</option>
                            </select>
                        </div>
                    </div>
                </div>


                <div class="form-section">
                    <h4>Pickup Details</h4>
                    <div class="form-row">
                        <div>
                            <label for="">Email</label>
                            <input type="text" name="pickup_email" placeholder="Email" required>
                        </div>
                        <div>
                            <label for="">Phone</label>
                            <input type="text" name="pickup_phone" placeholder="Phone" required>
                        </div>
                    </div>
                    <div>
                        <label for="">Pickup Notes</label>
                        <textarea name="pickup_notes" placeholder="Pickup Notes" rows="3"></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Pickup Window</h4>
                    <div class="form-row">
                        <label>Start Time:</label>
                        <input type="datetime-local" id="pickup_start_time" name="pickup_start_time" required>
                    </div>
                    <div class="form-row">
                        <label>End Time:</label>
                        <input type="datetime-local" id="pickup_end_time" name="pickup_end_time" required>
                    </div>
                </div>
                <!-- <button type="submit" class="shipengine-submit-btn"><?php echo esc_html($atts['submit_text']); ?></button> -->
            </form>

            <div id="shipengine-full-service-result" class="shipengine-result" style="display:none;"></div>
        </div>

    <?php
        return ob_get_clean();
    }

    public function shipment_and_label_form_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Create Shipment',
            'submit_text' => 'Create Shipment'
        ), $atts);

        ob_start();
    ?>
        <div class="shipengine-form-container">
            <!-- <h3><?php echo esc_html($atts['title']); ?></h3> -->
            <!-- The new combined form with a unique ID -->
            <form id="shipengine-combined-form" class="shipengine-form">
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section">
                    <h4>Ship From</h4>
                    <div class="form-row">
                        <div style="margin-bottom: 20px;">
                            <label for="">Name</label>
                            <input type="text" name="ship_from_name" placeholder="Name" required>
                            <!-- <input type="text" name="ship_from_company" placeholder="Company"> -->
                        </div>
                    </div>
                    <div style="margin: 0 0 20px 0;">
                        <label for="">Address</label>
                        <input type="text" name="ship_from_address1" placeholder="Address Line 1" required>
                    </div>
                    <!-- <input type="text" name="ship_from_address2" placeholder="Address Line 2"> -->
                    <div class="form-row" style="margin: 15px 0 0 0;">
                        <div>
                            <label for="">City</label>
                            <input type="text" name="ship_from_city" placeholder="City" required>
                        </div>
                        <div>
                            <label for="ship_from_state">State</label>
                            <select name="ship_from_state" id="ship_from_state" required>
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
                        <div>
                            <label for="">ZIP Code</label>
                            <input type="text" name="ship_from_zip" placeholder="ZIP Code" required>
                        </div>
                    </div>
                    <div class="form-row" style="margin: 10px 0 0 0;">
                        <div>
                            <label for="">Country</label>
                            <select name="ship_from_country" required>
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="GB">United Kingdom</option>
                            </select>
                        </div>
                        <div>
                            <label for="">Phone</label>
                            <input type="tel" name="ship_from_phone" placeholder="Phone">
                        </div>
                    </div>
                </div>



                <div class="form-section">
                    <h4>Package Details</h4>
                    <div class="form-row">
                        <div>
                            <label for="">Weight</label>
                            <input type="number" name="weight_value" value='2' placeholder="Weight" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Weight Unit</label>
                            <select class="select" name="weight_unit" required>
                                <option value="pound">Pounds</option>
                                <option value="ounce">Ounces</option>
                                <option value="kilogram">Kilograms</option>
                                <option value="gram">Grams</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div>
                            <label for="">Length</label>
                            <input type="number" name="length" value='2' placeholder="Length" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Width</label>
                            <input type="number" name="width" value='2' placeholder="Width" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Height</label>
                            <input type="number" name="height" value='2' placeholder="Height" step="0.01" required>
                        </div>
                        <div>
                            <label for="">Dimension Unit</label>
                            <select class="select" name="dimension_unit" required>
                                <option value="inch">Inches</option>
                                <option value="centimeter">Centimeters</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- <div class="form-section">
                    <h4>Service & Label Options</h4>
                    <div class="form-row">
                        <input type="text" name="service_code" placeholder="Service Code (e.g., usps_priority_mail)" required>
                        <select class="select" name="label_format">
                            <option value="pdf">PDF</option>
                            <option value="png">PNG</option>
                            <option value="zpl">ZPL</option>
                        </select>
                    </div>
                    <select class="select" name="label_layout">
                        <option value="4x6">4x6</option>
                        <option value="letter">Letter</option>
                    </select>
                </div> -->

                <button type="submit" class="shipengine-submit-btn"><?php echo esc_html($atts['submit_text']); ?></button>
            </form>

            <div id="shipengine-combined-result" class="shipengine-result" style="display:none;"></div>
        </div>
    <?php
        return ob_get_clean();
    }
    /**
     * Shipment creation form shortcode
     */
    public function shipment_form_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Create Shipment',
            'submit_text' => 'Create Shipment'
        ), $atts);

        ob_start();
    ?>
        <div class="shipengine-form-container">
            <h3><?php echo esc_html($atts['title']); ?></h3>
            <form id="shipengine-shipment-form" class="shipengine-form">
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section">
                    <h4>Ship From</h4>
                    <div class="form-row">
                        <input type="text" name="ship_from_name" placeholder="Name" required>
                        <!-- <input type="text" name="ship_from_company" placeholder="Company"> -->
                    </div>
                    <input type="text" name="ship_from_address1" placeholder="Address Line 1" required>
                    <!-- <input type="text" name="ship_from_address2" placeholder="Address Line 2"> -->
                    <div class="form-row">
                        <input type="text" name="ship_from_city" placeholder="City" required>
                        <input type="text" name="ship_from_state" placeholder="State" required>
                        <input type="text" name="ship_from_zip" placeholder="ZIP Code" required>
                    </div>
                    <div class="form-row">
                        <select name="ship_from_country" required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                        <input type="tel" name="ship_from_phone" placeholder="Phone">
                    </div>
                </div>

                <!-- <div class="form-section">
                    <h4>Ship To</h4>
                    <div class="form-row">
                        <input type="text" name="ship_to_name" placeholder="Name" required>
                        <input type="text" name="ship_to_company" placeholder="Company">
                    </div>
                    <input type="text" name="ship_to_address1" placeholder="Address Line 1" required>
                    <input type="text" name="ship_to_address2" placeholder="Address Line 2">
                    <div class="form-row">
                        <input type="text" name="ship_to_city" placeholder="City" required>
                        <input type="text" name="ship_to_state" placeholder="State" required>
                        <input type="text" name="ship_to_zip" placeholder="ZIP Code" required>
                    </div>
                    <div class="form-row">
                        <select name="ship_to_country" required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                        <input type="tel" name="ship_to_phone" placeholder="Phone">
                    </div>
                </div> -->

                <div class="form-section">
                    <h4>Package Details</h4>
                    <div class="form-row">
                        <input type="number" name="weight_value" placeholder="Weight" step="0.01" required>
                        <select name="weight_unit" required>
                            <option value="pound">Pounds</option>
                            <option value="ounce">Ounces</option>
                            <option value="kilogram">Kilograms</option>
                            <option value="gram">Grams</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <input type="number" name="length" placeholder="Length" step="0.01" required>
                        <input type="number" name="width" placeholder="Width" step="0.01" required>
                        <input type="number" name="height" placeholder="Height" step="0.01" required>
                        <select name="dimension_unit" required>
                            <option value="inch">Inches</option>
                            <option value="centimeter">Centimeters</option>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Service</h4>
                    <input type="text" name="service_code" placeholder="Service Code (e.g., usps_priority_mail)" required>
                </div>

                <button type="submit" class="shipengine-submit-btn"><?php echo esc_html($atts['submit_text']); ?></button>
            </form>

            <div id="shipengine-result" class="shipengine-result" style="display:none;"></div>
        </div>
    <?php
        return ob_get_clean();
    }

    /**
     * Label creation form shortcode
     */
    public function label_form_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Create Shipping Label',
            'submit_text' => 'Create Label'
        ), $atts);

        ob_start();
    ?>
        <div class="shipengine-form-container">
            <h3><?php echo esc_html($atts['title']); ?></h3>
            <form id="shipengine-label-form" class="shipengine-form">
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section">
                    <h4>Ship From</h4>
                    <div class="form-row">
                        <input type="text" name="ship_from_name" placeholder="Name" required>
                        <!-- <input type="text" name="ship_from_company" placeholder="Company"> -->
                    </div>
                    <input type="text" name="ship_from_address1" placeholder="Address Line 1" required>
                    <!-- <input type="text" name="ship_from_address2" placeholder="Address Line 2"> -->
                    <div class="form-row">
                        <input type="text" name="ship_from_city" placeholder="City" required>
                        <input type="text" name="ship_from_state" placeholder="State" required>
                        <input type="text" name="ship_from_zip" placeholder="ZIP Code" required>
                    </div>
                    <div class="form-row">
                        <select name="ship_from_country" required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                        <input type="tel" name="ship_from_phone" placeholder="Phone">
                    </div>
                </div>

                <!-- <div class="form-section">
                    <h4>Ship To</h4>
                    <div class="form-row">
                        <input type="text" name="ship_to_name" placeholder="Name" required>
                        <input type="text" name="ship_to_company" placeholder="Company">
                    </div>
                    <input type="text" name="ship_to_address1" placeholder="Address Line 1" required>
                    <input type="text" name="ship_to_address2" placeholder="Address Line 2">
                    <div class="form-row">
                        <input type="text" name="ship_to_city" placeholder="City" required>
                        <input type="text" name="ship_to_state" placeholder="State" required>
                        <input type="text" name="ship_to_zip" placeholder="ZIP Code" required>
                    </div>
                    <div class="form-row">
                        <select name="ship_to_country" required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                        <input type="tel" name="ship_to_phone" placeholder="Phone">
                    </div>
                </div> -->

                <div class="form-section">
                    <h4>Package Details</h4>
                    <div class="form-row">
                        <input type="number" name="weight_value" placeholder="Weight" step="0.01" required>
                        <select name="weight_unit" required>
                            <option value="pound">Pounds</option>
                            <option value="ounce">Ounces</option>
                            <option value="kilogram">Kilograms</option>
                            <option value="gram">Grams</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <input type="number" name="length" placeholder="Length" step="0.01" required>
                        <input type="number" name="width" placeholder="Width" step="0.01" required>
                        <input type="number" name="height" placeholder="Height" step="0.01" required>
                        <select name="dimension_unit" required>
                            <option value="inch">Inches</option>
                            <option value="centimeter">Centimeters</option>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Label Options</h4>
                    <div class="form-row">
                        <input type="text" name="service_code" placeholder="Service Code (e.g., usps_priority_mail)" required>
                        <select name="label_format">
                            <option value="pdf">PDF</option>
                            <option value="png">PNG</option>
                            <option value="zpl">ZPL</option>
                        </select>
                    </div>
                    <select name="label_layout">
                        <option value="4x6">4x6</option>
                        <option value="letter">Letter</option>
                    </select>
                </div>

                <button type="submit" class="shipengine-submit-btn"><?php echo esc_html($atts['submit_text']); ?></button>
            </form>

            <div id="shipengine-label-result" class="shipengine-result" style="display:none;"></div>
        </div>

    <?php
        return ob_get_clean();
    }

    /**
     * Pickup scheduling form shortcode
     */
    public function pickup_form_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Schedule Pickup',
            'submit_text' => 'Schedule Pickup'
        ), $atts);

        ob_start();
    ?>
        <div class="shipengine-form-container">
            <!-- <h3><?php echo esc_html($atts['title']); ?></h3> -->
            <form id="shipengine-pickup-form" class="shipengine-form">
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section">
                    <h4>Pickup Details</h4>
                    <div class="form-row">
                        <div>
                            <label for="">Label Id</label>
                            <input type="text" name="label_id" placeholder="Label ID" required>
                        </div>
                        <div>
                            <label for="">Email</label>
                            <input type="text" name="pickup_email" placeholder="Email" required>
                        </div>
                        <div>
                            <label for="">Phone</label>
                            <input type="text" name="pickup_phone" placeholder="Phone" required>
                        </div>
                    </div>
                    <div>
                        <label for="">Pickup Notes</label>
                        <textarea name="pickup_notes" placeholder="Pickup Notes" rows="3"></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Pickup Window</h4>
                    <div class="form-row">
                        <label>Start Time:</label>
                        <input type="datetime-local" name="pickup_start_time" required>
                    </div>
                    <div class="form-row">
                        <label>End Time:</label>
                        <input type="datetime-local" name="pickup_end_time" required>
                    </div>
                </div>

                <!-- <button type="submit" class="shipengine-submit-btn"><?php echo esc_html($atts['submit_text']); ?></button> -->
            </form>

            <div id="shipengine-pickup-result" class="shipengine-result" style="display:none;"></div>
        </div>

    <?php
        return ob_get_clean();
    }

    /**
     * Rates comparison shortcode
     */
    public function rates_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Get Shipping Rates'
        ), $atts);

        ob_start();
    ?>
        <div class="shipengine-form-container">
            <h3><?php echo esc_html($atts['title']); ?></h3>
            <form id="shipengine-rates-form" class="shipengine-form">
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section">
                    <h4>Ship From</h4>
                    <div class="form-row">
                        <input type="text" name="ship_from_name" placeholder="Name" required>
                        <input type="text" name="ship_from_company" placeholder="Company (optional)">
                    </div>
                    <input type="text" name="ship_from_address1" placeholder="Address Line 1" required>
                    <input type="text" name="ship_from_address2" placeholder="Address Line 2">
                    <div class="form-row">
                        <input type="text" name="ship_from_city" placeholder="City" required>
                        <input type="text" name="ship_from_state" placeholder="State (e.g., TX)" required maxlength="2">
                        <input type="text" name="ship_from_zip" placeholder="ZIP Code" required>
                    </div>
                    <div class="form-row">
                        <select name="ship_from_country" required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                        <input type="tel" name="ship_from_phone" placeholder="Phone" required>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Ship To</h4>
                    <div class="form-row">
                        <input type="text" name="ship_to_name" placeholder="Name" required>
                        <input type="text" name="ship_to_company" placeholder="Company (optional)">
                    </div>
                    <input type="text" name="ship_to_address1" placeholder="Address Line 1" required>
                    <input type="text" name="ship_to_address2" placeholder="Address Line 2">
                    <div class="form-row">
                        <input type="text" name="ship_to_city" placeholder="City" required>
                        <input type="text" name="ship_to_state" placeholder="State (e.g., CA)" required maxlength="2">
                        <input type="text" name="ship_to_zip" placeholder="ZIP Code" required>
                    </div>
                    <div class="form-row">
                        <select name="ship_to_country" required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                        <input type="tel" name="ship_to_phone" placeholder="Phone" required>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Package Details</h4>
                    <div class="form-row">
                        <input type="number" name="weight_value" placeholder="Weight" step="0.01" required>
                        <select name="weight_unit" required>
                            <option value="pound">Pounds</option>
                            <option value="kilogram">Kilograms</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <input type="number" name="length" placeholder="Length" step="0.01" required>
                        <input type="number" name="width" placeholder="Width" step="0.01" required>
                        <input type="number" name="height" placeholder="Height" step="0.01" required>
                        <select name="dimension_unit" required>
                            <option value="inch">Inches</option>
                            <option value="centimeter">Centimeters</option>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Carriers</h4>
                    <p>Select carriers to get rates from:</p>
                    <input type="checkbox" name="carrier_ids[]" value="se-2967005" checked="checked"> Stamps.com
                    <input type="checkbox" name="carrier_ids[]" value="se-56789"> FedEx
                    <input type="checkbox" name="carrier_ids[]" value="se-xyz12"> UPS
                </div>

                <button type="submit" class="shipengine-submit-btn">Get Rates</button>
            </form>

            <div id="shipengine-rates-result" class="shipengine-result" style="display:none;"></div>
        </div>

    <?php
        return ob_get_clean();
    }

    /**
     * Package tracking shortcode
     */
    public function tracking_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'title' => 'Track Package'
        ), $atts);

        ob_start();
    ?>
        <div class="shipengine-form-container">
            <h3><?php echo esc_html($atts['title']); ?></h3>
            <form id="shipengine-tracking-form" class="shipengine-form">
                <?php wp_nonce_field('shipengine_nonce', 'shipengine_nonce'); ?>

                <div class="form-section">
                    <div class="form-row">
                        <input type="text" name="tracking_number" placeholder="Tracking Number" required>
                        <select name="carrier_code" required>
                            <option value="">Select Carrier</option>
                            <option value="usps">USPS</option>
                            <option value="ups">UPS</option>
                            <option value="fedex">Fedex</option>
                            <option value="dhl_express">DHL Express</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="shipengine-submit-btn">Track Package</button>
            </form>

            <div id="shipengine-tracking-result" class="shipengine-result" style="display:none;"></div>
        </div>

    <?php
        return ob_get_clean();
    }

    // Dashboard shortcode
    public function shipment_dashboard_shortcode($atts)
    {
        ob_start();
    ?>
        <div class="shipengine-dashboard">
            <h3>Shipments Dashboard</h3>
            <table class="shipengine-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                        <th>Label</th>
                    </tr>
                </thead>
                <tbody id="shipengine-dashboard-body">
                    <tr>
                        <td colspan="6">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
<?php
        return ob_get_clean();
    }
}
