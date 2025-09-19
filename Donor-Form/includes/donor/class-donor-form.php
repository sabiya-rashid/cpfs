<?php
if (!defined('ABSPATH')) exit;

class Donor_Form
{
    private static $instance;

    public static function get_instance()
    {
        if (!self::$instance) {
            self::$instance = new self();
            self::$instance->init_hooks();
        }
        return self::$instance;
    }

    private function init_hooks()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
    }

    public static function activate()
    {
        Donor_DB::create_tables();
    }

    public static function deactivate() {}

    public function enqueue_frontend_assets()
    {
        wp_enqueue_style('donor-form-styles', MY_CUSTOM_FORM_PLUGIN_URL . 'assets/css/form.css', [], MY_CUSTOM_FORM_PLUGIN_VERSION);
    }
}
