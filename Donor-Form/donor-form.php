<?php

/**
 * Plugin Name: donor-form
 * Description: Handles donor submissions with email notifications and dashboard.
 * Version: 1.0.0
 * Author: Sabiya Rashid
 */

if (!defined('ABSPATH')) exit;

define('MY_CUSTOM_FORM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MY_CUSTOM_FORM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MY_CUSTOM_FORM_PLUGIN_VERSION', '1.0.0');

// Load classes
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/donor/class-donor-db.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/class-db-model.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/donor/class-donor-email.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/donor/class-donor-form.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/donor/class-donor-form-handler.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/class-donor-form-plugin.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/class-shortcodes.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/admin/class-requests-dashboard.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/admin/class-reports-dashboard.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/admin/class-donor-dashboard.php';
require_once MY_CUSTOM_FORM_PLUGIN_DIR . 'includes/beneficiary/class-beneficiary-form.php';


// Activation / deactivation hooks
register_activation_hook(__FILE__, ['Donor_Form', 'activate']);
register_deactivation_hook(__FILE__, ['Donor_Form', 'deactivate']);

// Initialize plugin
add_action('plugins_loaded', function () {
    Donor_Form_Plugin::get_instance();
    new Donor_Form_Handler();
    new Donor_Form();
    Form_Shortcodes::init();
    new Beneficiary_Form();
    new Requests_Dashboard();
});
