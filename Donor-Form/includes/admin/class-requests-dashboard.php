<?php
if (!defined('ABSPATH')) exit;

class Requests_Dashboard
{
    public function __construct()
    {
        add_action('admin_post_my_plugin_edit_submission', [$this, 'handle_beneficiary_edit']);
        add_action('admin_post_nopriv_my_plugin_edit_submission', [$this, 'handle_beneficiary_edit']);
        error_log('✅ action hooks registered');
    }

    /*Dynamic data for Requests Dashboard*/
    public static function get_dashboard_data()
    {
        $db = DB_Model::get_instance('my_plugin_submissions');
        $submissions = $db->get_all_submissions();
        //echo '<script>console.log(' . json_encode($submissions) . ');</script>';
        $phone_requests = [];
        $calling_card_requests = [];
        $helping_hero_requests = [];

        foreach ($submissions as $sub) {
            $user_data = json_decode($sub->user_data, true);
            $service_type = isset($user_data['service_type']) ? strtolower(trim($user_data['service_type'])) : 'unknown';

            $sub->edit_link = wp_nonce_url(
                add_query_arg(
                    [
                        'submission_id' => $sub->id,
                        'action'        => 'edit_submission',
                    ],
                    get_permalink()
                ),
                'edit_submission_' . $sub->id,
                '_wpnonce'
            );
            // echo "<script>console.log('$sub->edit_link')</script>";


            switch ($service_type) {
                case 'phone request':
                    $phone_requests[] = $sub;
                    break;
                case 'calling card request':
                    $calling_card_requests[] = $sub;
                    break;
                case 'helping hero request':
                    $helping_hero_requests[] = $sub;
                    break;
            }
        }

        $phone_counts = self::get_status_counts($phone_requests);
        $card_counts  = self::get_status_counts($calling_card_requests);
        $hero_counts  = self::get_status_counts($helping_hero_requests);

        return compact(
            'phone_requests',
            'calling_card_requests',
            'helping_hero_requests',
            'phone_counts',
            'card_counts',
            'hero_counts'
        );
    }

    private static function get_status_counts($list)
    {
        $counts = ['all' => count($list), 'approved' => 0, 'pending' => 0, 'rejected' => 0];
        foreach ($list as $item) {
            $status = strtolower($item->status);
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
        }
        return $counts;
    }
    public static function render_frontend()
    {
        // 🔹 Check if we are in edit mode
        if (isset($_GET['action'], $_GET['submission_id']) && $_GET['action'] === 'edit_submission') {
            $submission_id = intval($_GET['submission_id']);
            $nonce = $_GET['_wpnonce'] ?? '';

            if (!wp_verify_nonce($nonce, 'edit_submission_' . $submission_id)) {
                return '<p>Invalid or expired request.</p>';
            }

            return (new self())->render_edit_form($submission_id);
        }

        // 🔹 Otherwise: show dashboard data
        $data = self::get_dashboard_data();
        ob_start();
        extract($data);
        include MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/admin/requests-dashboard.php';
        return ob_get_clean();
    }

    private function render_edit_form($submission_id)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'my_plugin_submissions';
        $submission = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $submission_id));

        if (!$submission) {
            echo '<div class="wrap"><p>Submission not found.</p></div>';
            return;
        }
        // Decode user data
        $user_data = json_decode($submission->user_data, true) ?: [];
        $service_type = strtolower($user_data['service_type'] ?? '');

        // Decode additional fields, or set defaults
        $additional_fields = json_decode($submission->additional_fields ?? '[]', true);
        if (empty($additional_fields)) {
            $additional_fields = $this->get_default_additional_fields($service_type);
        }

        $data = [
            'is_edit' => true,
            'submission' => $submission,
            'user_data' => $user_data,
            'additional_fields' => $additional_fields,
            'service_type' => $service_type,
            'statuses' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'],
            'priorities' => ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'],
        ];

        ob_start();
        echo "<script>console.log('edit function clicked');</script>";
        extract($data);
        include MY_CUSTOM_FORM_PLUGIN_DIR . 'templates/beneficiary/request-form.php';
        return ob_get_clean();
    }

    private function get_default_additional_fields($service_type)
    {
        switch ($service_type) {
            case 'phone request':
                return [
                    'IEME Code' => '',
                    'New Phone Numbers' => '',
                    'Batch' => '',
                    'Start Date' => '',
                    'Stop Date' => '',
                    'Program' => '',
                    'Phone Service' => '',
                    'Phone Carrier' => '',
                    'Voice' => '',
                    'Texts' => '',
                    'Data' => '',
                    'OEM' => '',
                    'Memory' => '',
                    'Color' => ''
                ];
            case 'calling card request':
            case 'helping hero request':
                return [
                    'Test-1' => '',
                    'Test-2' => '',
                    'Test-3' => '',
                    'Test-4' => '',
                    'Test-5' => '',
                    'Test-6' => '',
                    'Test-7' => '',
                    'Test-8' => ''
                ];
            default:
                return [
                    'Service Details' => '',
                    'Start Date' => '',
                    'End Date' => '',
                    'Notes' => ''
                ];
        }
    }

    /**
     * Handle editing submissions (Admin)
     */
    public function handle_beneficiary_edit()
    {
        echo "<script>console.log('handle edit function clicked');</script>";
        error_log('handle_beneficiary_edit triggered: ' . print_r($_POST, true));
        error_log('✅ handle_beneficiary_edit CALLED');


        if (
            !isset($_POST['my_plugin_edit_submission_nonce']) ||
            !wp_verify_nonce($_POST['my_plugin_edit_submission_nonce'], 'my_plugin_edit_submission')
        ) {
            wp_die('Nonce verification failed');
        }

        $submission_id = intval($_POST['id']);
        $action = sanitize_text_field($_POST['action_type'] ?? 'save');

        // User data
        $user_data = [];
        if (!empty($_POST['user_data']) && is_array($_POST['user_data'])) {
            $user_data = array_map('sanitize_text_field', $_POST['user_data']);
        }

        // Additional fields
        $additional_fields = [];
        if (!empty($_POST['additional_fields']) && is_array($_POST['additional_fields'])) {
            $additional_fields = array_map('sanitize_text_field', $_POST['additional_fields']);
        }

        // Prepare update data
        $update_data = [
            'user_data' => wp_json_encode($user_data),
        ];

        if (!empty($additional_fields)) {
            $update_data['additional_fields'] = wp_json_encode($additional_fields);
        }

        // Handle status changes
        if (in_array($action, ['approve', 'reject'], true)) {
            $update_data['status'] = $action === 'approve' ? 'approved' : 'rejected';
        }

        // Update database
        global $wpdb;
        $table = $wpdb->prefix . 'my_plugin_submissions';
        $formats = array_fill(0, count($update_data), '%s');

        $result = $wpdb->update(
            $table,
            $update_data,
            ['id' => $submission_id],
            $formats,
            ['%d']
        );

        if (false === $result) {
            wp_die('Error updating submission: ' . $wpdb->last_error);
        }

        $redirect_url = isset($_POST['_wp_http_referer'])
            ? esc_url_raw($_POST['_wp_http_referer'])
            : home_url();

        wp_safe_redirect($redirect_url);
        exit;
    }
}
