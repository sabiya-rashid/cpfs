<?php

/**
 * Main Form Plugin Class
 */

if (!defined('ABSPATH')) {
    exit;
}
class Donor_Form_Plugin
{

    private static $instance = null;

    /**
     * Get the singleton instance
     */
    public static function get_instance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct()
    {
        $this->init_hooks();
    }

    /**
     * Initialize all hooks
     */
    private function init_hooks()
    {
        // Assets
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('init', ['Donor_Form_Handler', 'init']);
    }

    /**
     * Enqueue CSS & JS
     */
    public function enqueue_assets()
    {
        // CSS
        wp_enqueue_style(
            'my-plugin-style',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/form-style.css',
            [],
            MY_CUSTOM_FORM_PLUGIN_VERSION
        );
        wp_enqueue_style(
            'ben-request-style',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/beneficiary-request-dashboard.css',
            [],
            MY_CUSTOM_FORM_PLUGIN_VERSION
        );
        wp_enqueue_style(
            'phone-don-style',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/aseef-form.css',
            [],
            MY_CUSTOM_FORM_PLUGIN_VERSION
        );
        wp_enqueue_style(
            'styles',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/phone-donation-form.css',
            [],
            MY_CUSTOM_FORM_PLUGIN_VERSION
        );

        // Enqueue JS
        wp_enqueue_script(
            'donation-form',
            MY_CUSTOM_FORM_PLUGIN_URL . 'assets/js/donationForm.js',
            ['jquery'],
            MY_CUSTOM_FORM_PLUGIN_VERSION,
            true
        );
    }
}
