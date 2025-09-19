<?php
if (!defined('ABSPATH')) exit;

class Donor_DB
{
    private static $donor_table = 'phone_donations';
    private static $device_table = 'donated_device_details';
    private static $beneficiary_table = 'my_plugin_submissions';

    /**
     * Create main tables
     */
    public static function create_tables()
    {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        $main_table = $wpdb->prefix . self::$donor_table;
        $device_table = $wpdb->prefix . self::$device_table;
        $beneficiary_table = $wpdb->prefix . self::$beneficiary_table;

        // Main donations table
        $wpdb->query("
            CREATE TABLE IF NOT EXISTS $main_table (
                id INT(11) NOT NULL AUTO_INCREMENT,
                first_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                email VARCHAR(200) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                street_address VARCHAR(255) NOT NULL,
                street_address_2 VARCHAR(255) DEFAULT NULL,
                state VARCHAR(100) NOT NULL,
                city VARCHAR(100) NOT NULL,
                postal_code VARCHAR(20) NOT NULL,
                donation_type VARCHAR(50) NOT NULL,
 
                location_name VARCHAR(255) DEFAULT NULL,
                location_phone VARCHAR(20) DEFAULT NULL,
                address_type VARCHAR(10) DEFAULT '',
                boxes_requested VARCHAR(50) DEFAULT NULL,
                business_hours VARCHAR(50) DEFAULT NULL,
 
                device_quantity VARCHAR(50) DEFAULT NULL,
                pay_shipping VARCHAR(10) DEFAULT NULL,
                cpfs_shipping VARCHAR(10) DEFAULT NULL,
                pickup_address TEXT DEFAULT NULL,
 
                selected_amount DECIMAL(10,2) DEFAULT NULL,
                custom_amount DECIMAL(10,2) DEFAULT NULL,
                cover_fees TINYINT(1) DEFAULT 0,
                monthly_donation TINYINT(1) DEFAULT 0,
                payment_method VARCHAR(50) DEFAULT NULL,
 
                welcome_kit_location VARCHAR(255) DEFAULT NULL,
                welcome_kit_address_type VARCHAR(10) DEFAULT '',
                welcome_kit_quantity INT(11) DEFAULT 1,
                welcome_kit_hours TEXT DEFAULT NULL,
                welcome_kit_instructions TEXT DEFAULT NULL,
 
                ip_address VARCHAR(45) DEFAULT NULL,
                user_agent TEXT DEFAULT NULL,
                submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
                status VARCHAR(20) DEFAULT 'pending',
 
                PRIMARY KEY (id),
                KEY email (email),
                KEY donation_type (donation_type),
                KEY submission_date (submission_date)
            ) $charset;
        ");

        // Device details table
        $wpdb->query("
            CREATE TABLE IF NOT EXISTS $device_table (
                id INT(11) NOT NULL AUTO_INCREMENT,
                donation_id INT(11) NOT NULL,
                device_type VARCHAR(100) DEFAULT NULL,
                device_brand VARCHAR(100) DEFAULT NULL,
                device_model VARCHAR(100) DEFAULT NULL,
                manufacture_year VARCHAR(10) DEFAULT NULL,
                quantity INT(11) DEFAULT 1,
                created_date DATETIME DEFAULT CURRENT_TIMESTAMP,
 
                PRIMARY KEY (id),
                KEY donation_id (donation_id),
                FOREIGN KEY (donation_id) REFERENCES $main_table(id) ON DELETE CASCADE
            ) $charset;
        ");


        // Device details table
        $wpdb->query("
            CREATE TABLE IF NOT EXISTS $beneficiary_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_data longtext NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            additional_fields longtext NULL,
            created datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
            ) $charset;
        ");
    }

    /**
     * Insert submission into main table
     */
    public static function insert($data)
    {
        global $wpdb;

        $inserted = $wpdb->insert($wpdb->prefix . self::$donor_table, [
            'first_name' => sanitize_text_field($data['first_name'] ?? ''),
            'last_name'  => sanitize_text_field($data['last_name'] ?? ''),
            'email'      => sanitize_email($data['email'] ?? ''),
            'phone'      => sanitize_text_field($data['phone'] ?? ''),
            'street_address' => sanitize_text_field($data['street_address'] ?? ''),
            'street_address_2' => sanitize_text_field($data['street_address_2'] ?? ''),
            'state'      => sanitize_text_field($data['state'] ?? ''),
            'city'       => sanitize_text_field($data['city'] ?? ''),
            'postal_code' => sanitize_text_field($data['postal_code'] ?? ''),
            'donation_type' => sanitize_text_field($data['donation_type'] ?? ''),

            'location_name' => sanitize_text_field($data['location_name'] ?? null),
            'location_phone' => sanitize_text_field($data['location_phone'] ?? null),
            'address_type'  => sanitize_text_field($data['address_type'] ?? ''),
            'boxes_requested' => sanitize_text_field($data['boxes_requested'] ?? null),
            //'business_hours' => sanitize_text_field($data['business_hours'] ?? null),
            'business_hours' => !empty($data['business_hours']) ? sanitize_text_field(implode(', ', (array) $data['business_hours']))
                : null,


            'device_quantity' => sanitize_text_field($data['device_quantity'] ?? null),
            'pay_shipping'    => sanitize_text_field($data['pay_shipping'] ?? null),
            'cpfs_shipping'   => sanitize_text_field($data['cpfs_shipping'] ?? null),
            'pickup_address'  => sanitize_textarea_field($data['pickup_address'] ?? null),

            'selected_amount' => isset($data['selected_amount']) ? floatval($data['selected_amount']) : null,
            'custom_amount'   => isset($data['custom_amount']) ? floatval($data['custom_amount']) : null,
            'cover_fees'      => !empty($data['cover_fees']) ? 1 : 0,
            'monthly_donation' => !empty($data['monthly_donation']) ? 1 : 0,
            'payment_method'  => sanitize_text_field($data['payment_method'] ?? null),

            'welcome_kit_location'     => sanitize_text_field($data['welcome_kit_location'] ?? null),
            'welcome_kit_address_type' => sanitize_text_field($data['welcome_kit_address_type'] ?? ''),
            'welcome_kit_quantity'     => intval($data['welcome_kit_quantity'] ?? 1),
            'welcome_kit_hours'        => sanitize_textarea_field($data['welcome_kit_hours'] ?? null),
            'welcome_kit_instructions' => sanitize_textarea_field($data['welcome_kit_instructions'] ?? null),

            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'status'    => 'pending',
        ]);
        if (!$inserted) {
            return false;
        }

        $donation_id = $wpdb->insert_id;

        // ✅ Insert device details if provided
        if (!empty($data['device_type']) && is_array($data['device_type'])) {
            $device_table = $wpdb->prefix . self::$device_table;

            foreach ($data['device_type'] as $index => $type) {
                $wpdb->insert(
                    $device_table,
                    [
                        'donation_id'      => $donation_id,
                        'device_type'      => sanitize_text_field($type),
                        'device_brand'     => sanitize_text_field($data['device_brand'][$index] ?? ''),
                        'device_model'     => sanitize_text_field($data['device_model'][$index] ?? ''),
                        'manufacture_year' => sanitize_text_field($data['manufacture_year'][$index] ?? ''),
                        'quantity'         => intval($data['device_count'][$index] ?? 1),
                    ]
                );
            }
        }

        return $donation_id;
    }
}
