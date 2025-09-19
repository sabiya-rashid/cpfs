<?php
if (!defined('ABSPATH'))
    exit;

// Register actions for logged-in and logged-out users
add_action('wp_ajax_shipengine_create_shipment', 'shipengine_create_shipment');
add_action('wp_ajax_nopriv_shipengine_create_shipment', 'shipengine_create_shipment');

add_action('wp_ajax_shipengine_create_label', 'shipengine_create_label');
add_action('wp_ajax_nopriv_shipengine_create_label', 'shipengine_create_label');

add_action('wp_ajax_shipengine_schedule_pickup', 'shipengine_schedule_pickup');
add_action('wp_ajax_nopriv_shipengine_schedule_pickup', 'shipengine_schedule_pickup');

add_action('wp_ajax_shipengine_get_rates', 'shipengine_get_rates');
add_action('wp_ajax_nopriv_shipengine_get_rates', 'shipengine_get_rates');

add_action('wp_ajax_shipengine_track_package', 'shipengine_track_package');
add_action('wp_ajax_nopriv_shipengine_track_package', 'shipengine_track_package');

add_action('wp_ajax_shipengine_get_shipments', 'shipengine_get_shipments');
add_action('wp_ajax_nopriv_shipengine_get_shipments', 'shipengine_get_shipments');



// New action for combined shipment and label creation
add_action('wp_ajax_shipengine_create_shipment_and_label', 'shipengine_create_shipment_and_label');
add_action('wp_ajax_nopriv_shipengine_create_shipment_and_label', 'shipengine_create_shipment_and_label');




add_action('wp_ajax_shipengine_create_and_pickup', 'shipengine_create_and_pickup');
add_action('wp_ajax_nopriv_shipengine_create_and_pickup', 'shipengine_create_and_pickup');


// Helper: verify nonce and return JSON error instead of WP dying with 403
function shipengine_verify_nonce_or_json_die()
{
    $nonce = isset($_REQUEST['_wpnonce']) ? $_REQUEST['_wpnonce'] : '';
    if (!wp_verify_nonce($nonce, 'shipengine_nonce')) {
        wp_send_json_error('Invalid or missing nonce. Please refresh the page and try again.', 403);
    }
}




function shipengine_create_and_pickup()
{
    shipengine_verify_nonce_or_json_die();
    $api = new ShipEngine_API();

    // Step 1: Create Shipment
    $shipment_payload = array(
        'shipments' => array(
            array(
                // "service_code" => 'usps_priority_mail',
                "service_code" => 'ups_ground',
                'ship_from' => array(
                    'name' => sanitize_text_field($_POST['ship_from_name']),
                    'address_line1' => sanitize_text_field($_POST['ship_from_address1']),
                    'city_locality' => sanitize_text_field($_POST['ship_from_city']),
                    'state_province' => sanitize_text_field($_POST['ship_from_state']),
                    'postal_code' => sanitize_text_field($_POST['ship_from_zip']),
                    'country_code' => sanitize_text_field($_POST['ship_from_country']),
                    'phone' => sanitize_text_field($_POST['ship_from_phone']),
                ),
                'ship_to' => array(
                    "name" => "Cell Phones For Soldiers",
                    "address_line1" => "4120 Commercial Center Drive",
                    "address_line2" => "Suite 250",
                    "city_locality" => "Austin",
                    "state_province" => "TX",
                    "postal_code" => "78744",
                    "country_code" => "US"
                ),
                'packages' => array(
                    array(
                        'weight' => array(
                            'value' => floatval($_POST['weight_value']),
                            'unit' => sanitize_text_field($_POST['weight_unit']),
                        ),
                        'dimensions' => array(
                            'unit' => sanitize_text_field($_POST['dimension_unit']),
                            'length' => floatval($_POST['length']),
                            'width' => floatval($_POST['width']),
                            'height' => floatval($_POST['height']),
                        ),
                    )
                )
            )
        )
    );

    $shipment_result = $api->create_shipment($shipment_payload);

    if (empty($shipment_result['success'])) {
        wp_send_json_error('Shipment creation failed: ' . $shipment_result['data']);
    }

    $shipment_id = $shipment_result['data']['shipments'][0]['shipment_id'];

    // Step 2: Create Label
    $label_payload = array(
        // 'label_format' => sanitize_text_field($_POST['label_format']),
        // 'label_layout' => sanitize_text_field($_POST['label_layout']),
        'label_format' => 'pdf',
        'label_layout' => 'letter',
    );

    $label_result = $api->create_label($shipment_id, $label_payload);

    if (empty($label_result['success'])) {
        wp_send_json_error('Label creation failed: ' . $label_result['data']);
    }

    $label_id = $label_result['data']['label_id'];
    $label_url = $label_result['data']['label_download']['href'];

    $pickup_start = gmdate('c', strtotime($_POST['pickup_start_time']));
    $pickup_end = gmdate('c', strtotime($_POST['pickup_end_time']));

    $pickup_payload = array(
        "label_ids" => array($label_id),
        "contact_details" => array(
            "name" => !empty($_POST['ship_from_name']) ? sanitize_text_field($_POST['ship_from_name']) : 'test',
            "email" => !empty($_POST['pickup_email']) ? sanitize_text_field($_POST['pickup_email']) : 'test@test.com',
            "phone" => !empty($_POST['pickup_phone']) ? sanitize_text_field($_POST['pickup_phone']) : '123-456-7890',
        ),
        "pickup_notes" => !empty($_POST['pickup_notes']) ? sanitize_text_field($_POST['pickup_notes']) : '',
        "pickup_window" => array(
            "start_at" => $pickup_start,
            "end_at" => $pickup_end,
        )
    );


    error_log(print_r($pickup_payload, true));

    $pickup_result = $api->schedule_pickup($pickup_payload);

    if (!empty($pickup_result['success'])) {
        wp_send_json_success(array_merge(
            $shipment_result['data'],
            $label_result['data'],
            $pickup_result['data']
        ));
    } else {
        wp_send_json_error('Pickup scheduling failed: ' . $pickup_result['data']);
    }
}



///////////////////////
function shipengine_create_shipment_and_label()
{
    shipengine_verify_nonce_or_json_die();
    $api = new ShipEngine_API();

    // Prepare shipment payload
    // The API expects a top-level 'shipments' key containing an array of shipments.
    // Even for a single shipment, it must be nested in a single-element array.
    $shipment_payload = array(
        'shipments' => array(
            array(
                "service_code" => "usps_priority_mail",
                'ship_from' => array(
                    'name' => sanitize_text_field($_POST['ship_from_name']),
                    'address_line1' => sanitize_text_field($_POST['ship_from_address1']),
                    'city_locality' => sanitize_text_field($_POST['ship_from_city']),
                    'state_province' => sanitize_text_field($_POST['ship_from_state']),
                    'postal_code' => sanitize_text_field($_POST['ship_from_zip']),
                    'country_code' => sanitize_text_field($_POST['ship_from_country']),
                    'phone' => sanitize_text_field($_POST['ship_from_phone']),
                ),
                'ship_to' => array(
                    "name" => "Cell Phones For Soldiers",
                    "address_line1" => "4120 Commercial Center Drive",
                    "address_line2" => "Suite 250",
                    "city_locality" => "Austin",
                    "state_province" => "TX",
                    "postal_code" => "78744",
                    "country_code" => "US"
                ),
                'packages' => array(
                    array(
                        'weight' => array(
                            'value' => floatval($_POST['weight_value']),
                            'unit' => sanitize_text_field($_POST['weight_unit']),
                        ),
                        'dimensions' => array(
                            'unit' => sanitize_text_field($_POST['dimension_unit']),
                            'length' => floatval($_POST['length']),
                            'width' => floatval($_POST['width']),
                            'height' => floatval($_POST['height']),
                        ),
                    )
                )
            )
        )
    );

    // Make the first API call to create the shipment
    $shipment_result = $api->create_shipment($shipment_payload);

    if (!empty($shipment_result['success'])) {
        // Correctly access the shipment ID from the first item in the 'shipments' array
        $shipment_id = $shipment_result['data']['shipments'][0]['shipment_id'];

        // If shipment creation is successful, prepare and make the second API call to create the label
        $label_payload = array(
            'label_format' => 'pdf',
            'label_layout' => 'letter',
            // 'label_format' => sanitize_text_field($_POST['label_format']),
            // 'label_layout' => sanitize_text_field($_POST['label_layout']),
        );

        // We now pass the shipment ID and the payload to the API class.
        $label_result = $api->create_label($shipment_id, $label_payload);

        if (!empty($label_result['success'])) {
            wp_send_json_success(array_merge($shipment_result['data'], $label_result['data']));
        } else {
            // Handle error from label creation
            wp_send_json_error('Label creation failed: ' . $label_result['data']);
        }
    } else {
        // Handle error from shipment creation with the specific error message from the API.
        wp_send_json_error('Shipment creation failed: ' . $shipment_result['data']);
    }
}





function shipengine_create_shipment()
{
    shipengine_verify_nonce_or_json_die();

    $api = new ShipEngine_API();
    // Use the hardcoded payload as requested.
    $payload = array(
        "shipments" => array(
            array(
                "service_code" => "usps_priority_mail",
                "ship_from" => array(
                    // "name" => "John Doe",
                    // "company_name" => "Example Corp.",
                    // "address_line1" => "4009 Marathon Blvd",
                    // "city_locality" => "Austin",
                    // "state_province" => "TX",
                    // "postal_code" => "78756",
                    // "country_code" => "US",
                    // "phone" => "512-555-5555"
                    "name" => sanitize_text_field($_POST['ship_from_name']),
                    "company_name" => sanitize_text_field($_POST['ship_from_company']),
                    "address_line1" => sanitize_text_field($_POST['ship_from_address1']),
                    "address_line2" => sanitize_text_field($_POST['ship_from_address2']),
                    "city_locality" => sanitize_text_field($_POST['ship_from_city']),
                    "state_province" => sanitize_text_field($_POST['ship_from_state']),
                    "postal_code" => sanitize_text_field($_POST['ship_from_zip']),
                    "country_code" => sanitize_text_field($_POST['ship_from_country']),
                    "phone" => sanitize_text_field($_POST['ship_from_phone']),
                ),
                "ship_to" => array(
                    "name" => "Cell Phones For Soldiers",
                    "address_line1" => "4120 Commercial Center Drive",
                    "address_line2" => "Suite 250",
                    "city_locality" => "Austin",
                    "state_province" => "TX",
                    "postal_code" => "78744",
                    "country_code" => "US"
                    // "name"          => sanitize_text_field($_POST['ship_to_name']),
                    // "company_name"  => sanitize_text_field($_POST['ship_to_company']),
                    // "address_line1" => sanitize_text_field($_POST['ship_to_address1']),
                    // "address_line2" => sanitize_text_field($_POST['ship_to_address2']),
                    // "city_locality" => sanitize_text_field($_POST['ship_to_city']),
                    // "state_province"=> sanitize_text_field($_POST['ship_to_state']),
                    // "postal_code"   => sanitize_text_field($_POST['ship_to_zip']),
                    // "country_code"  => sanitize_text_field($_POST['ship_to_country']),
                    // "phone"         => sanitize_text_field($_POST['ship_to_phone']),
                ),
                "packages" => array(
                    array(
                        "weight" => array(
                            // "value" => 17,
                            // "unit" => "pound"
                            "value" => floatval($_POST['weight_value']),
                            "unit" => sanitize_text_field($_POST['weight_unit'])
                        ),
                        "dimensions" => array(
                            // "length" => 12,
                            // "width" => 12,
                            // "height" => 6,
                            // "unit" => "inch"
                            "length" => floatval($_POST['length']),
                            "width" => floatval($_POST['width']),
                            "height" => floatval($_POST['height']),
                            "unit" => sanitize_text_field($_POST['dimension_unit'])
                        )
                    )
                )
            )
        )
    );

    $result = $api->make_request ? $api->create_shipment($payload) : $api->create_shipment($payload);

    if (!empty($result['success'])) {
        wp_send_json_success($result['data']);
    } else {
        wp_send_json_error($result['data']);
    }
}



function shipengine_create_label()
{
    shipengine_verify_nonce_or_json_die();
    $api = new ShipEngine_API();

    $payload = array(
        "shipment" => array(
            "service_code" => "usps_priority_mail",
            "ship_from" => array(
                // "name" => "John Doe",
                // "company_name" => "Example Corp.",
                // "address_line1" => "4009 Marathon Blvd",
                // "city_locality" => "Austin",
                // "state_province" => "TX",
                // "postal_code" => "78756",
                // "country_code" => "US",
                // "phone" => "512-555-5555"
                "name" => sanitize_text_field($_POST['ship_from_name']),
                "company_name" => sanitize_text_field($_POST['ship_from_company']),
                "address_line1" => sanitize_text_field($_POST['ship_from_address1']),
                "address_line2" => sanitize_text_field($_POST['ship_from_address2']),
                "city_locality" => sanitize_text_field($_POST['ship_from_city']),
                "state_province" => sanitize_text_field($_POST['ship_from_state']),
                "postal_code" => sanitize_text_field($_POST['ship_from_zip']),
                "country_code" => sanitize_text_field($_POST['ship_from_country']),
                "phone" => sanitize_text_field($_POST['ship_from_phone']),
            ),
            "ship_to" => array(
                "name" => "Cell Phones For Soldiers",
                "address_line1" => "4120 Commercial Center Drive",
                "address_line2" => "Suite 250",
                "city_locality" => "Austin",
                "state_province" => "TX",
                "postal_code" => "78744",
                "country_code" => "US"
                // "name" => sanitize_text_field($_POST['ship_to_name']),
                // "company_name" => sanitize_text_field($_POST['ship_to_company']),
                // "address_line1" => sanitize_text_field($_POST['ship_to_address1']),
                // "address_line2" => sanitize_text_field($_POST['ship_to_address2']),
                // "city_locality" => sanitize_text_field($_POST['ship_to_city']),
                // "state_province" => sanitize_text_field($_POST['ship_to_state']),
                // "postal_code" => sanitize_text_field($_POST['ship_to_zip']),
                // "country_code" => sanitize_text_field($_POST['ship_to_country']),
                // "phone" => sanitize_text_field($_POST['ship_to_phone']),
            ),
            "packages" => array(
                array(
                    "weight" => array(
                        // "value" => 17,
                        // "unit" => "pound"
                        "value" => floatval($_POST['weight_value']),
                        "unit" => sanitize_text_field($_POST['weight_unit'])
                    ),
                    "dimensions" => array(
                        // "length" => 12,
                        // "width" => 12,
                        // "height" => 6,
                        // "unit" => "inch"
                        "length" => floatval($_POST['length']),
                        "width" => floatval($_POST['width']),
                        "height" => floatval($_POST['height']),
                        "unit" => sanitize_text_field($_POST['dimension_unit'])
                    )
                )
            )
        ),
        "label_format" => sanitize_text_field($_REQUEST['label_format'] ?? 'pdf'),
        "label_layout" => sanitize_text_field($_REQUEST['label_layout'] ?? '4x6')
    );

    $result = $api->create_label($payload);

    if (!empty($result['success'])) {
        wp_send_json_success($result['data']);
    } else {
        wp_send_json_error($result['data']);
    }
}



function shipengine_schedule_pickup()
{
    shipengine_verify_nonce_or_json_die();
    $api = new ShipEngine_API();

    // Get the label ID from the form submission
    $label_id = sanitize_text_field($_REQUEST['label_id'] ?? '');

    // Check if the label ID is provided
    if (empty($label_id)) {
        wp_send_json_error('Label ID is required for a pickup.');
    }

    // The payload strictly adheres to the ShipEngine documentation for the pickups endpoint.
    // The carrier and service are inferred from the label_ids.
    $payload = array(
        "label_ids" => array($label_id),
        "contact_details" => array(
            "name" => sanitize_text_field($_REQUEST['pickup_name'] ?? ''),
            "email" => sanitize_email($_REQUEST['pickup_email'] ?? ''),
            "phone" => sanitize_text_field($_REQUEST['pickup_phone'] ?? '')
        ),
        "pickup_notes" => sanitize_textarea_field($_REQUEST['pickup_notes'] ?? ''),
        "pickup_window" => array(
            "start_at" => sanitize_text_field($_REQUEST['pickup_start_time'] ?? ''),
            "end_at" => sanitize_text_field($_REQUEST['pickup_end_time'] ?? '')
        )
    );


    $result = $api->schedule_pickup($payload);

    if (!empty($result['success'])) {
        wp_send_json_success($result['data']);
    } else {
        wp_send_json_error($result['data']);
    }
}

function shipengine_get_rates()
{
    shipengine_verify_nonce_or_json_die();
    $api = new ShipEngine_API();

    // Correctly handle the carrier_ids array from the form
    $carrier_ids = is_array($_REQUEST['carrier_ids'] ?? []) ? array_map('sanitize_text_field', $_REQUEST['carrier_ids']) : [];

    // Correctly build the payload for get_rates
    $payload = array(
        'rate_options' => array(
            'carrier_ids' => $carrier_ids,
        ),
        'shipment' => array(
            'ship_from' => array(
                'name' => sanitize_text_field($_REQUEST['ship_from_name'] ?? ''),
                'company_name' => sanitize_text_field($_REQUEST['ship_from_company'] ?? ''),
                'phone' => sanitize_text_field($_REQUEST['ship_from_phone'] ?? ''),
                'address_line1' => sanitize_text_field($_REQUEST['ship_from_address1'] ?? ''),
                'address_line2' => sanitize_text_field($_REQUEST['ship_from_address2'] ?? ''),
                'city_locality' => sanitize_text_field($_REQUEST['ship_from_city'] ?? ''),
                'state_province' => sanitize_text_field($_REQUEST['ship_from_state'] ?? ''),
                'postal_code' => sanitize_text_field($_REQUEST['ship_from_zip'] ?? ''),
                'country_code' => sanitize_text_field($_REQUEST['ship_from_country'] ?? ''),
            ),
            'ship_to' => array(
                'name' => sanitize_text_field($_REQUEST['ship_to_name'] ?? ''),
                'company_name' => sanitize_text_field($_REQUEST['ship_to_company'] ?? ''),
                'phone' => sanitize_text_field($_REQUEST['ship_to_phone'] ?? ''),
                'address_line1' => sanitize_text_field($_REQUEST['ship_to_address1'] ?? ''),
                'address_line2' => sanitize_text_field($_REQUEST['ship_to_address2'] ?? ''),
                'city_locality' => sanitize_text_field($_REQUEST['ship_to_city'] ?? ''),
                'state_province' => sanitize_text_field($_REQUEST['ship_to_state'] ?? ''),
                'postal_code' => sanitize_text_field($_REQUEST['ship_to_zip'] ?? ''),
                'country_code' => sanitize_text_field($_REQUEST['ship_to_country'] ?? ''),
            ),
            'packages' => array(
                array(
                    'weight' => array(
                        'value' => floatval($_REQUEST['weight_value'] ?? 0),
                        'unit' => sanitize_text_field($_REQUEST['weight_unit'] ?? 'pound'),
                    ),
                    'dimensions' => array(
                        'unit' => sanitize_text_field($_REQUEST['dimension_unit'] ?? 'inch'),
                        'length' => floatval($_REQUEST['length'] ?? 0),
                        'width' => floatval($_REQUEST['width'] ?? 0),
                        'height' => floatval($_REQUEST['height'] ?? 0),
                    )
                )
            )
        )
    );

    $result = $api->get_rates($payload);

    if (!empty($result['success'])) {
        wp_send_json_success($result['data']);
    } else {
        wp_send_json_error($result['data']);
    }
}


function shipengine_track_package()
{
    shipengine_verify_nonce_or_json_die();
    $api = new ShipEngine_API();

    $tracking_number = sanitize_text_field($_REQUEST['tracking_number'] ?? '');
    $carrier_code = sanitize_text_field($_REQUEST['carrier_code'] ?? '');

    // Validate required fields
    if (empty($tracking_number) || empty($carrier_code)) {
        wp_send_json_error('Tracking number and carrier code are required.');
    }

    $payload = array(
        'tracking_number' => $tracking_number,
        'carrier_code' => $carrier_code,
    );

    // This is the only line that needs to be updated.
    // The API class will now handle building the URL for a GET request.
    $result = $api->track_package($payload);

    if (!empty($result['success'])) {
        wp_send_json_success($result['data']);
    } else {
        wp_send_json_error($result['data']);
    }
}

function shipengine_get_shipments()
{
    global $wpdb;
    $table = $wpdb->prefix . "shipments";
    $rows = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC LIMIT 20", ARRAY_A);

    if ($rows) {
        wp_send_json_success($rows);
    } else {
        wp_send_json_success([]); // empty list
    }
}
