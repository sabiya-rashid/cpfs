<?php
/**
 * ShipEngine Admin Settings
 * File: includes/class-shipengine-admin.php
 */

if (!defined('ABSPATH')) {
    exit;
}

class ShipEngine_Admin {
    
    // Add a constructor to register the settings
    public function __construct() {
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_menu', array($this, 'add_shipments_page')); // Add shipments page hook
    }

    /**
     * Register settings fields
     */
    public function register_settings() {
        // Register a new setting group
        register_setting('shipengine-settings', 'shipengine_api_key');
        register_setting('shipengine-settings', 'shipengine_environment');

        // Add a new section to the settings page
        add_settings_section(
            'shipengine_api_section',
            'API Configuration',
            array($this, 'api_section_callback'),
            'shipengine-settings'
        );

        // Add the API Key field
        add_settings_field(
            'shipengine_api_key',
            'API Key',
            array($this, 'api_key_callback'),
            'shipengine-settings',
            'shipengine_api_section'
        );

        // Add the Environment field
        add_settings_field(
            'shipengine_environment',
            'Environment',
            array($this, 'environment_callback'),
            'shipengine-settings',
            'shipengine_api_section'
        );
    }
    
    /**
     * API Section callback (intro text)
     */
    public function api_section_callback() {
        echo '<p>Enter your ShipEngine API key and select the environment.</p>';
    }

    /**
     * API Key field callback
     */
    public function api_key_callback() {
        $api_key = get_option('shipengine_api_key', '');
        echo '<input type="password" name="shipengine_api_key" value="' . esc_attr($api_key) . '" class="regular-text" placeholder="Your ShipEngine API Key" />';
    }

    /**
     * Environment field callback
     */
    public function environment_callback() {
        $environment = get_option('shipengine_environment', 'sandbox');
        ?>
        <select name="shipengine_environment">
            <option value="sandbox" <?php selected($environment, 'sandbox'); ?>>Sandbox (Test)</option>
            <option value="production" <?php selected($environment, 'production'); ?>>Production (Live)</option>
        </select>
        <?php
    }

    /**
     * Display the main settings page
     */
    public function display_settings_page() {
        ?>
        <div class="wrap">
            <h1>ShipEngine Settings</h1>
            
            <?php settings_errors(); ?>
            
            <div class="shipengine-admin-container">
                <div class="shipengine-settings-card">
                    <form method="post" action="options.php">
                        <?php 
                        settings_fields('shipengine-settings');
                        do_settings_sections('shipengine-settings');
                        submit_button();
                        ?>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Add the Shipments sub-menu page
     */
    public function add_shipments_page() {
        add_submenu_page(
            'shipengine-settings',
            'ShipEngine Shipments',
            'Shipments',
            'manage_options',
            'shipengine-shipments',
            array($this, 'display_shipments_page')
        );
    }

    /**
     * Display the Shipments table
     */
    public function display_shipments_page() {
        ?>
        <div class="wrap">
            <h1>Shipments</h1>
            <?php $this->display_shipments_table(); ?>
        </div>
        <?php
    }

    /**
     * Display the Shipments table from the DB
     */
    public function display_shipments_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'shipengine_shipments';
        $shipments = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
        
        if (empty($shipments)) {
            echo '<p>No shipments found.</p>';
            return;
        }
        
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>Shipment ID</th>';
        echo '<th>Tracking Number</th>';
        echo '<th>Status</th>';
        echo '<th>Created</th>';
        echo '<th>Actions</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        
        foreach ($shipments as $shipment) {
            echo '<tr>';
            echo '<td>' . esc_html($shipment->shipment_id) . '</td>';
            echo '<td>' . esc_html($shipment->tracking_number) . '</td>';
            echo '<td>' . esc_html($shipment->status) . '</td>';
            echo '<td>' . esc_html($shipment->created_at) . '</td>';
            echo '<td>';
            if (!empty($shipment->label_url)) {
                echo '<a href="' . esc_url($shipment->label_url) . '" target="_blank" class="button button-small">View Label</a>';
            }
            echo '</td>';
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
    }
}