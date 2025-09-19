<?php

// exit if accessed directly
if (!defined('ABSPATH')) exit;

class Beneficiary_Form
{
    public function __construct()
    {
        add_action('admin_post_my_plugin_submit', [$this, 'handle_beneficiary_insert_submission']);
        add_action('admin_post_nopriv_my_plugin_submit', [$this, 'handle_beneficiary_insert_submission']);
    }

    public function handle_beneficiary_insert_submission()
    {
        // Ensure action is correct
        if (!isset($_POST['action']) || $_POST['action'] !== 'my_plugin_submit') {
            wp_die('Invalid action', 'Error', ['response' => 400]);
        }

        // Nonce validation
        if (
            !isset($_POST['my_plugin_nonce']) ||
            !wp_verify_nonce($_POST['my_plugin_nonce'], 'my_plugin_form')
        ) {
            wp_die('Nonce verification failed');
        }

        global $wpdb;
        $table = $wpdb->prefix . 'my_plugin_submissions';

        $email = sanitize_email($_POST['EmailAddress'] ?? '');
        $service_type = sanitize_text_field($_POST['service_type'] ?? '');

        // Check if user already submitted
        $row = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT status FROM {$table} WHERE TRIM(JSON_UNQUOTE(JSON_EXTRACT(user_data, '$.EmailAddress'))) = %s 
                AND TRIM(JSON_UNQUOTE(JSON_EXTRACT(user_data, '$.service_type'))) = %s LIMIT 1",
                $email,
                $service_type
            )
        );

        if ($row) {
            $status = strtolower($row->status);
            if ($status === 'approved') {
                $referer = wp_get_referer();
                $redirect = add_query_arg('submission', 'approved', $referer);
                wp_safe_redirect($redirect);
                exit;
            }

            if ($status === 'pending') {
                $referer = wp_get_referer();
                $redirect = add_query_arg('submission', 'pending', $referer);
                wp_safe_redirect($redirect);
                exit;
            }
        }

        // Collect form data
        $data = [
            'FirstName'            => sanitize_text_field($_POST['FirstName'] ?? ''),
            'LastName'             => sanitize_text_field($_POST['LastName'] ?? ''),
            'EmailAddress'         => sanitize_email($_POST['EmailAddress'] ?? ''),
            'PhoneNumber'          => preg_replace('/[^0-9+]/', '', $_POST['PhoneNumber'] ?? ''),
            'Address1'             => sanitize_text_field($_POST['Address1'] ?? ''),
            'City'                 => sanitize_text_field($_POST['City'] ?? ''),
            'State'                => sanitize_text_field($_POST['State'] ?? ''),
            'ZipCode'              => preg_replace('/[^0-9-]/', '', $_POST['ZipCode'] ?? ''),
            'service_type'         => in_array($_POST['service_type'] ?? '', ['Phone Request', 'Calling Card Request', 'Helping Hero Request'])
                ? $_POST['service_type'] : '',

            // Phone Request Specific Fields
            'Sponsor'              => sanitize_text_field($_POST['Sponsor'] ?? ''),
            'years_served_branch'  => sanitize_text_field($_POST['years_served_branch'] ?? ''),
            'self_declared_income' => sanitize_text_field($_POST['self_declared_income'] ?? ''),
            'income_program'       => sanitize_textarea_field($_POST['income_program'] ?? ''),
            'type_of_discharge'    => sanitize_text_field($_POST['type_of_discharge'] ?? ''),
            'dd214_explanation'    => sanitize_textarea_field($_POST['dd214_explanation'] ?? ''),

            'DateOfBirth'          => sanitize_text_field($_POST['DateOfBirth'] ?? ''),
            'SSN'                  => sanitize_text_field($_POST['SSN'] ?? ''),
            'ProgramID'            => sanitize_text_field($_POST['ProgramID'] ?? ''),
            'ReferenceCharity'     => sanitize_text_field($_POST['ReferenceCharity'] ?? ''),

            // Calling Card Specific Fields
            'recipient_first_name' => sanitize_text_field($_POST['recipient_first_name'] ?? ''),
            'recipient_last_name'  => sanitize_text_field($_POST['recipient_last_name'] ?? ''),
            'card_quantity'        => absint($_POST['card_quantity'] ?? 1),
            'address_type'         => in_array($_POST['address_type'] ?? '', ['APO', 'FPO', 'DPO'])
                ? $_POST['address_type'] : '',

            // Helping Hero Specific Fields
            'help_recipient_first_name' => sanitize_text_field($_POST['help_recipient_first_name'] ?? ''),
            'help_recipient_last_name'  => sanitize_text_field($_POST['help_recipient_last_name'] ?? ''),
            'help_card_quantity'        => absint($_POST['help_card_quantity'] ?? 1),
            'help_address_type'         => in_array($_POST['help_address_type'] ?? '', ['APO', 'FPO', 'DPO'])
                ? $_POST['help_address_type'] : '',
            'help_description'          => sanitize_textarea_field($_POST['help_description'] ?? '')
        ];

        // File upload handling (dd214)
        if (!empty($_FILES['dd214']['name'])) {
            $file = $_FILES['dd214'];
            $allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'];
            if (in_array($file['type'], $allowed, true) && $file['size'] <= 5242880) {
                $upload = wp_handle_upload($file, ['test_form' => false]);
                if (empty($upload['error'])) {
                    $data['dd214'] = esc_url_raw($upload['url']);
                } else {
                    error_log('File upload error: ' . $upload['error']);
                }
            } else {
                error_log('Invalid file type or size for dd214');
            }
        }

        // Insert into DB
        $wpdb->insert(
            $table,
            [
                'user_data' => wp_json_encode($data),
                'status'    => 'pending',
            ],
            ['%s', '%s']
        );

        // ===============================
        // Send email to User (HTML)
        // ===============================
        $user_email = $data['EmailAddress'];
        if (!empty($user_email) && is_email($user_email)) {
            $user_subject = 'Submission Received';
            $user_message = '<h3>Thank you for your submission!</h3>';
            $user_message .= '<p>Dear ' . esc_html($data['FirstName']) . ',</p>';
            $user_message .= '<p>We have received your request. Here are your details:</p><ul>';

            foreach ($data as $key => $value) {
                if (!empty($value)) {
                    $user_message .= '<li><strong>' . esc_html($key) . ':</strong> ' . esc_html($value) . '</li>';
                }
            }

            $user_message .= '</ul><p>We will review your request and get back to you soon.</p>';

            $user_headers = [
                'Content-Type: text/html; charset=UTF-8',
                'From: ' . get_bloginfo('name') . ' <no-reply@' . $_SERVER['HTTP_HOST'] . '>'
            ];

            wp_mail($user_email, $user_subject, $user_message, $user_headers);
        }

        // ===============================
        // Send email to Admin (Plain Text)
        // ===============================
        $admin_email = 'info@cellphonesforsoldiers.com';
        $admin_subject = 'New Submission Received';
        $admin_message = "A new submission has been received:" . PHP_EOL . PHP_EOL;

        foreach ($data as $key => $value) {
            if (!empty($value)) {
                $admin_message .= ucfirst($key) . ': ' . $value . PHP_EOL;
            }
        }

        $admin_headers = [
            'Content-Type: text/plain; charset=UTF-8',
            'From: Website Form <no-reply@' . $_SERVER['HTTP_HOST'] . '>',
            'Reply-To: ' . $user_email
        ];

        wp_mail($admin_email, $admin_subject, $admin_message, $admin_headers);

        // Redirect with success param
        $referer = wp_get_referer();
        $referer = remove_query_arg(['submission', 'email_exists'], $referer);
        wp_safe_redirect(add_query_arg('submission', 'success', $referer));
        exit;
    }
}
