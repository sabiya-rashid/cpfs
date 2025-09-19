<?php
if (!defined('ABSPATH')) exit;

class Donor_Form_Handler
{
    public static function init()
    {
        add_action('wp_ajax_submit_donor_form', [__CLASS__, 'handle_submission']);
        add_action('wp_ajax_nopriv_submit_donor_form', [__CLASS__, 'handle_submission']);
    }

    public static function handle_submission()
    {
        // ✅ Accept either `nonce` or `_wpnonce`
        $nonce = $_POST['nonce'] ?? ($_POST['_wpnonce'] ?? '');

        if (!$nonce || !wp_verify_nonce($nonce, 'donor_form_nonce')) {
            wp_send_json_error(['message' => 'Security check failed']);
        }

        $required = ['first_name', 'last_name', 'email'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                wp_send_json_error(['message' => "Missing field: $field"]);
            }
        }

        $donation_id = Donor_DB::insert($_POST);

        if ($donation_id) {
            Donor_Email::send($_POST);

            $donation_type = sanitize_text_field($_POST['donation_type'] ?? '');
            $email = sanitize_email($_POST['email'] ?? '');

            wp_send_json_success([
                'message'       => 'Thank you for your donation!',
                'donation_type' => $donation_type,
                'email'         => $email,
            ]);
        } else {
            wp_send_json_error(['message' => 'Database error']);
        }
    }
}
