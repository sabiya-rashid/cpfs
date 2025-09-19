<?php
if (!defined('ABSPATH')) exit;

class Form_Shortcodes
{
    // Initialize shortcodes
    public static function init()
    {
        add_shortcode('donor-form', [__CLASS__, 'render_donor_form']);
        add_shortcode('beneficiary-form', [__CLASS__, 'render_beneficiary_form']);
        add_shortcode('beneficiary-request-dashboard', [__CLASS__, 'render_requests']);
        add_shortcode('beneficiary-reports-dashboard', [__CLASS__, 'render_reports']);
        add_shortcode('donor-dashboard', [__CLASS__, 'render_donors_dashboard']);
    }

    // Render Donor Form
    public static function render_donor_form()
    {
        wp_localize_script('donation-form', 'phoneDonationAjax', [
            'ajaxurl'   => admin_url('admin-ajax.php'),
            'nonce'  => wp_create_nonce('shipengine_nonce'),
            // 'shipengine_nonce' => wp_create_nonce('shipengine_nonce'),
            'donation_nonce'  => wp_create_nonce('donor_form_nonce'),

        ]);

        ob_start();
        $template = MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/donor/form.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo "Template not found: $template";
        }
        return ob_get_clean();
    }

    // Render Beneficiary Form
    public static function render_beneficiary_form()
    {
        ob_start();
        $template = MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/beneficiary/form.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo "Template not found: $template";
        }
        return ob_get_clean();
    }

    public static function render_reports()
    {
        $data = Reports_Dashboard::get_dashboard_data();

        // Enqueue beneficiary-reports.css
        wp_enqueue_style(
            'beneficiary-reports',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/beneficiary-reports.css',
            [],
            MY_CUSTOM_FORM_PLUGIN_VERSION
        );
        ob_start();
        extract($data);
        include MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/admin/reports-dashboard.php';
        return ob_get_clean();
    }
    public static function render_requests()
    {
        if (!is_user_logged_in()) {
            return '<p>You must be logged in to view submissions.</p>';
        }

        $user = wp_get_current_user();
        $allowed_roles = ['submission_manager', 'administrator'];
        if (!array_intersect($allowed_roles, (array) $user->roles)) {
            return '<p>You do not have permission to view this content.</p>';
        }

        // Delegate to Requests_Dashboard
        return Requests_Dashboard::render_frontend();
    }

    // Render Donor Dashboard
    public static function render_donors_dashboard()
    {
        // CSS
        wp_enqueue_style(
            'donor-dashboard-css',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/donor-dashboard.css',
            array(),
            MY_CUSTOM_FORM_PLUGIN_VERSION
        );
        // JS
        wp_enqueue_script(
            'donor-dashboard-js',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/js/donor-dashboard.js',
            array('jquery'),
            MY_CUSTOM_FORM_PLUGIN_VERSION,
            true
        );
        // Localize script for AJAX
        wp_localize_script('donor-dashboard-js', 'phone_donations_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('phone_donations_nonce'),
        ]);
        ob_start();
        $template = MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/admin/donor-dashboard.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo "Dashboard template not found: $template";
        }
        return ob_get_clean();
    }
}
