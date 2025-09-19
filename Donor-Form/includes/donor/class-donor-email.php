<?php
if (!defined('ABSPATH')) exit;

class Donor_Email
{
    /**
     * Send email notification on form submission
     */
    public static function send($donation_data)
    {
        // ✅ Admin email
        $admin_email = 'info@cellphonesforsoldiers.com';
        $subject = 'New Donation Submission: ' . ucfirst($donation_data['donation_type']);

        // Build email message
        $message = '<h3>New Donation Received</h3>';
        $message .= '<p><strong>Name:</strong> ' . esc_html($donation_data['first_name'] . ' ' . $donation_data['last_name']) . '</p>';
        $message .= '<p><strong>Email:</strong> ' . esc_html($donation_data['email']) . '</p>';
        $message .= '<p><strong>Phone:</strong> ' . esc_html($donation_data['phone']) . '</p>';
        $message .= '<p><strong>Address:</strong> ' . esc_html($donation_data['street_address'] . ' ' . $donation_data['street_address_2']) . '</p>';
        $message .= '<p><strong>City:</strong> ' . esc_html($donation_data['city']) . '</p>';
        $message .= '<p><strong>State:</strong> ' . esc_html($donation_data['state']) . '</p>';
        $message .= '<p><strong>Postal Code:</strong> ' . esc_html($donation_data['postal_code']) . '</p>';
        $message .= '<p><strong>Donation Type:</strong> ' . esc_html($donation_data['donation_type']) . '</p>';

        // Donation type specific details
        switch ($donation_data['donation_type']) {
            case 'money':
                $amount = !empty($donation_data['custom_amount']) ? $donation_data['custom_amount'] : $donation_data['selected_amount'];
                $message .= '<p><strong>Amount:</strong> $' . number_format(floatval($amount), 2) . '</p>';
                $message .= '<p><strong>Cover Fees:</strong> ' . (!empty($donation_data['cover_fees']) ? 'Yes' : 'No') . '</p>';
                $message .= '<p><strong>Monthly Donation:</strong> ' . (!empty($donation_data['monthly_donation']) ? 'Yes' : 'No') . '</p>';
                break;

            case 'phone':
                $message .= '<p><strong>Number of Devices:</strong> ' . esc_html($donation_data['device_quantity']) . '</p>';
                break;

            case 'welcome_kit':
                $message .= '<p><strong>Location Name:</strong> ' . esc_html($donation_data['welcome_kit_location']) . '</p>';
                $message .= '<p><strong>Quantity Requested:</strong> ' . esc_html($donation_data['welcome_kit_quantity']) . '</p>';
                $message .= '<p><strong>Remarks:</strong> ' . esc_html($donation_data['welcome_kit_instructions']) . '</p>';
                break;

            case 'drop_off_location':
                $message .= '<p><strong>Location Type:</strong> ' . esc_html($donation_data['location_name']) . '</p>';
                $message .= '<p><strong>Remarks:</strong> ' . esc_html($donation_data['location_phone']) . '</p>';
                $message .= '<p><strong>Boxes Requested:</strong> ' . esc_html($donation_data['boxes_requested']) . '</p>';
                if (!empty($donation_data['business_hours']) && is_array($donation_data['business_hours'])) {
                    $message .= '<p><strong>Business Hours:</strong> ' . implode(', ', array_map('esc_html', $donation_data['business_hours'])) . '</p>';
                }
                break;
        }

        // Email headers
        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <no-reply@' . $_SERVER['HTTP_HOST'] . '>',
        ];

        // ✅ Send email to Admin
        wp_mail($admin_email, $subject, $message, $headers);

        // ✅ Send email to Donor/User as well
        if (!empty($donation_data['email']) && is_email($donation_data['email'])) {
            $user_subject = 'Thank you for your donation!';
            $user_message = '<h3>Thank you for your donation</h3>';
            $user_message .= '<p>Dear ' . esc_html($donation_data['first_name']) . ',</p>';
            $user_message .= '<p>We have received your donation details as follows:</p>';
            $user_message .= $message; // reuse same message
            $user_message .= '<p><em>This is a confirmation email. We truly appreciate your support!</em></p>';

            wp_mail($donation_data['email'], $user_subject, $user_message, $headers);
        }
    }
}
