<?php
if (!defined('ABSPATH')) {
    exit;
}

class Donors_Dashboard
{
    private $table;

    public function __construct()
    {
        global $wpdb;
        $this->table = $wpdb->prefix . 'phone_donations';

        add_action('init', [$this, 'register_donation_details_page']);
        add_filter('template_include', [$this, 'display_donation_details_page']);

        add_action('wp_ajax_update_donation_status', [$this, 'update_donation_status']);
        add_action('wp_ajax_delete_donation', [$this, 'delete_donation']);
        add_action('wp_ajax_export_donations', [$this, 'export_donations']);
        add_action('wp_ajax_get_donation_details', [$this, 'get_donation_details']);

        add_action('wp_ajax_nopriv_update_donation_status', [$this, 'check_permissions']);
        add_action('wp_ajax_nopriv_delete_donation', [$this, 'check_permissions']);
        add_action('wp_ajax_nopriv_export_donations', [$this, 'check_permissions']);
        add_action('wp_ajax_nopriv_get_donation_details', [$this, 'check_permissions']);
    }

    public function check_permissions()
    {
        wp_send_json_error('Unauthorized access', 403);
    }


    /** ==================== DATA ==================== */
    private function get_donations($type = null, $limit = 100)
    {
        global $wpdb;
        $sql = "SELECT * FROM {$this->table}";
        if ($type) {
            $sql .= $wpdb->prepare(" WHERE donation_type = %s", $type);
        }
        $sql .= " ORDER BY submission_date DESC LIMIT %d";
        return $wpdb->get_results($wpdb->prepare($sql, $limit));
    }

    public function get_donation_stats()
    {
        global $wpdb;
        return [
            'total' => $wpdb->get_var("SELECT COUNT(*) FROM {$this->table}"),
            'drop_off_location' => $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$this->table} WHERE donation_type=%s", 'drop_off_location')),
            'phone' => $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$this->table} WHERE donation_type=%s", 'phone')),
            'money' => $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$this->table} WHERE donation_type=%s", 'money')),
            'welcome_kit' => $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$this->table} WHERE donation_type=%s", 'welcome_kit')),
        ];
    }

    /** ==================== AJAX (same as your code) ==================== */
    public function update_donation_status()
    {
        check_ajax_referer('phone_donations_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized', 403);
        }

        $donation_id = intval($_POST['donation_id']);
        $new_status = sanitize_text_field($_POST['status']);

        global $wpdb;
        $result = $wpdb->update(
            $this->table,
            array('status' => $new_status),
            array('id' => $donation_id),
            array('%s'),
            array('%d')
        );

        if ($result !== false) {
            wp_send_json_success('Status updated successfully');
        } else {
            wp_send_json_error('Failed to update status');
        }
    }
    public function delete_donation()
    {
        check_ajax_referer('phone_donations_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized', 403);
        }

        $donation_id = intval($_POST['donation_id']);

        global $wpdb;
        $result = $wpdb->delete($this->table, array('id' => $donation_id), array('%d'));

        if ($result !== false) {
            wp_send_json_success('Donation deleted successfully');
        } else {
            wp_send_json_error('Failed to delete donation');
        }
    }
    public function export_donations()
    {
        // Check for nonce
        if (defined('DOING_AJAX') && DOING_AJAX) {
            check_ajax_referer('phone_donations_nonce', 'nonce');
        } else {
            if (!isset($_GET['nonce']) || !wp_verify_nonce($_GET['nonce'], 'phone_donations_nonce')) {
                wp_die('Invalid nonce');
            }
        }

        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        // Get donation type
        $donation_type = isset($_REQUEST['donation_type']) && $_REQUEST['donation_type'] !== 'all'
            ? sanitize_text_field($_REQUEST['donation_type'])
            : null;

        $donations = $this->get_donations($donation_type, 10000); // High limit for export

        if (!is_array($donations) || empty($donations)) {
            wp_die('No donation records found to export.');
        }

        $filename = 'phone_donations_' . ($donation_type ?: 'all') . '_' . date('Y-m-d') . '.csv';

        // CRITICAL: Clean all output buffering and prevent any output
        while (ob_get_level()) {
            ob_end_clean();
        }

        // Prevent WordPress from sending any headers or content
        if (!headers_sent()) {
            // Remove any actions that might output content
            remove_all_actions('wp_head');
            remove_all_actions('wp_footer');
            remove_all_actions('admin_head');
            remove_all_actions('admin_footer');

            // Set CSV headers
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header('Expires: 0');

            // Prevent caching
            nocache_headers();
        }

        // Create output handle
        $output = fopen('php://output', 'w');

        // Add BOM for proper UTF-8 encoding in Excel
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $headers = array(
            'ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Street Address',
            'State',
            'City',
            'Postal Code',
            'Donation Type',
        );


        // Add type-specific headers
        switch ($donation_type) {
            case 'drop_off_location':
                $headers = array_merge($headers, array('Location Name', 'Location Phone', 'Boxes Requested', 'Business Hours'));
                break;
            case 'phone':
                $headers = array_merge($headers, array('Device Type', 'Device Brand', 'Device Model', 'Quantity', 'Manufacture Year'));
                break;
            case 'money':
                $headers = array_merge($headers, array('Amount', 'Monthly Donation', 'Payment Method'));
                break;
            case 'welcome_kit':
                $headers = array_merge($headers, array(
                    'Welcome Kit Location',
                    'Welcome Kit Address Type',
                    'Welcome Kit Quantity',
                    'Welcome Kit Hours',
                    'Welcome Kit Instructions',
                ));
                break;
            case null:
                // For "all", include all possible headers
                $headers = array_merge($headers, array(
                    'Location Name',
                    'Location Phone',
                    'Boxes Requested',
                    'Business Hours',
                    'Device Type',
                    'Device Brand',
                    'Device Model',
                    'Quantity',
                    'Manufacture Year',
                    'Amount',
                    'Monthly Donation',
                    'Payment Method',
                    'Kit Type',
                    'Kit Size',
                    'Items Included'
                ));
                break;
        }

        $headers[] = 'Additional Notes';
        fputcsv($output, $headers);

        // Filter out any empty or invalid donation records
        $donations = array_filter($donations, function ($d) {
            return (is_object($d) || is_array($d)) && !empty($d);
        });

        foreach ($donations as $donation) {
            // Normalize to object
            $donation = is_array($donation) ? (object) $donation : $donation;

            // Skip empty records
            if (empty($donation->id)) {
                continue;
            }

            $row = array(
                $donation->id ?? '',
                $donation->first_name ?? '',
                $donation->last_name ?? '',
                $donation->email ?? '',
                $donation->phone ?? '',
                $donation->street_address ?? '',
                $donation->state ?? '',
                $donation->city ?? '',
                $donation->postal_code ?? '',
                $donation->donation_type ?? '',
            );

            switch ($donation_type) {
                case 'drop_off_location':
                    $row = array_merge($row, array(
                        $donation->location_name ?? '',
                        $donation->location_phone ?? '',
                        $donation->boxes_requested ?? '',
                        $donation->business_hours ?? ''
                    ));
                    break;
                case 'phone':
                    $row = array_merge($row, array(
                        $donation->device_type ?? '',
                        $donation->device_brand ?? '',
                        $donation->device_model ?? '',
                        $donation->device_quantity ?? '',
                        $donation->manufacture_year ?? ''
                    ));
                    break;
                case 'money':
                    $amount = $donation->selected_amount ?? $donation->custom_amount ?? '';
                    $row = array_merge($row, array(
                        $amount,
                        ($donation->monthly_donation ?? false) ? 'Yes' : 'No',
                        $donation->payment_method ?? ''
                    ));
                    break;
                case 'welcome_kit':
                    $row = array_merge($row, array(
                        $donation->welcome_kit_location ?? '',
                        $donation->welcome_kit_address_type ?? '',
                        $donation->welcome_kit_quantity ?? '',
                        $donation->welcome_kit_hours ?? '',
                        $donation->welcome_kit_instructions ?? '',
                    ));
                    break;
                case null:
                    // All donation types — include all fields
                    $amount = $donation->selected_amount ?? $donation->custom_amount ?? '';
                    $row = array_merge($row, array(
                        $donation->location_name ?? '',
                        $donation->location_phone ?? '',
                        $donation->boxes_requested ?? '',
                        $donation->business_hours ?? '',

                        $donation->device_type ?? '',
                        $donation->device_brand ?? '',
                        $donation->device_model ?? '',
                        $donation->device_quantity ?? '',
                        $donation->manufacture_year ?? '',

                        $amount,
                        ($donation->monthly_donation ?? false) ? 'Yes' : 'No',
                        $donation->payment_method ?? '',

                        $donation->welcome_kit_location ?? '',
                        $donation->welcome_kit_address_type ?? '',
                        $donation->welcome_kit_quantity ?? '',
                        $donation->welcome_kit_hours ?? '',
                        $donation->welcome_kit_instructions ?? '',
                    ));
                    break;
            }

            $row[] = $donation->additional_notes ?? '';
            fputcsv($output, $row);
        }

        fclose($output);

        // Ensure we exit cleanly without any additional output
        wp_die('', '', array('response' => 200));
    }
    public function get_donation_details()
    {
        check_ajax_referer('phone_donations_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized', 403);
        }

        $donation_id = intval($_POST['donation_id']);

        global $wpdb;
        $donation = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table} WHERE id = %d", $donation_id));

        if ($donation) {
            wp_send_json_success($donation);
        } else {
            wp_send_json_error('Donation not found');
        }
    }

    /** ==================== REWRITE RULES ==================== */
    public function register_donation_details_page()
    {
        add_rewrite_rule(
            'donation-details/([0-9]+)/?$',
            'index.php?pagename=donation-details&donation_id=$matches[1]',
            'top'
        );
        add_rewrite_tag('%donation_id%', '([0-9]+)');

        // Flush rules only once
        if (!get_option('phone_donations_flushed_rewrite_rules')) {
            flush_rewrite_rules();
            update_option('phone_donations_flushed_rewrite_rules', true);
        }
    }

    public function display_donation_details_page($template)
    {
        if (get_query_var('pagename') === 'donation-details') {
            global $wpdb;
            $donation_id = get_query_var('donation_id');
            $donation = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE id = %d",
                $donation_id
            ));

            if (!$donation) return $template;

            ob_start();
            include MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/admin/donation-details-view.php';
            echo ob_get_clean();
            exit;
        }
        return $template;
    }



    public function render_all_donations_tab()
    {
        $donations = $this->get_donations();
        $this->render_donations_table($donations);
    }

    public function render_dropoff_tab()
    {
        $donations = $this->get_donations('drop_off_location');
        $this->render_donations_table($donations, 'drop_off_location');
    }

    public function render_phone_tab()
    {
        $donations = $this->get_donations('phone');
        $this->render_donations_table($donations, 'phone');
    }

    public function render_money_tab()
    {
        $donations = $this->get_donations('money');
        $this->render_donations_table($donations, 'money');
    }

    public function render_welcome_kit_tab()
    {
        $donations = $this->get_donations('welcome_kit');
        $this->render_donations_table($donations, 'welcome');
    }
    /** ==================== TABLE RENDERING ==================== */
    private function render_donations_table($donations, $type = 'all')
    {
        if (empty($donations)) {
            echo '<p>No donations found.</p>';
            return;
        }
        echo '<table class="phone-donations-table">';
        echo '<thead><tr>';
        echo '<th>ID</th><th>Name</th><th>Email</th><th>Type</th><th>Date</th><th>Actions</th>';
        echo '</tr></thead><tbody>';

        foreach ($donations as $donation) {
            $details_url = home_url('/donation-details/' . $donation->id . '/');
            echo '<tr>';
            echo '<td>' . esc_html($donation->id) . '</td>';
            echo '<td>' . esc_html($donation->first_name . ' ' . $donation->last_name) . '</td>';
            echo '<td>' . esc_html($donation->email) . '</td>';
            echo '<td>' . esc_html($donation->donation_type) . '</td>';
            echo '<td>' . esc_html($donation->submission_date) . '</td>';
            echo '<td>';
            echo '<a href="' . esc_url($details_url) . '" class="phone-donations-button phone-donations-button-small">View</a>';
            echo '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }
}
new Donors_Dashboard();
