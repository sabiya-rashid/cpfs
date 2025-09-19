<?php
if (!defined('ABSPATH')) exit;

class ShipEngine_API {
    private $api_key;
    private $environment;

    public function __construct() {
        $this->api_key = get_option('shipengine_api_key', '');
        $this->environment = get_option('shipengine_environment', 'sandbox');
    }

    /**
     * Helper method to make requests to the ShipEngine API.
     *
     * @param string $endpoint The API endpoint.
     * @param string $method The HTTP method (GET, POST, etc.).
     * @param array $data The data payload for the request.
     * @return array The API response.
     */
    private function make_request($endpoint, $method = 'POST', $data = []) {
        $url = 'https://' . ($this->environment === 'sandbox' ? 'api.shipengine.com' : 'api.shipengine.com') . '/v1/' . $endpoint;

        $args = array(
            'method' => $method,
            'headers' => array(
                'Content-Type' => 'application/json',
                'api-key' => $this->api_key,
            ),
            'timeout' => 60,
        );

        if (!empty($data) && $method !== 'GET') {
            $args['body'] = json_encode($data);
        }

        // Debug logging
        error_log("ShipEngine -> Request: {$method} {$url} : " . print_r($args, true));

        $response = wp_remote_request($url, $args);

        if (is_wp_error($response)) {
            error_log("ShipEngine -> WP Error: " . $response->get_error_message());
            return array('success' => false, 'data' => 'Network error: ' . $response->get_error_message());
        }

        $status = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        error_log("ShipEngine -> Response ({$status}): " . $body);

        $json = json_decode($body, true);
        
        $ok = $status >= 200 && $status < 300 && (!isset($json['errors']) || empty($json['errors']));

        if (!$ok) {
            // Check for API-specific errors
            if (isset($json['errors']) && !empty($json['errors'])) {
                $error_messages = array_map(function($e) {
                    return $e['message'] ?? 'An unknown API error occurred.';
                }, $json['errors']);
                $error_message = implode(' | ', $error_messages);
                return array('success' => false, 'data' => $error_message);
            }
            // General HTTP error
            return array('success' => false, 'data' => 'HTTP error: ' . wp_remote_retrieve_response_message($response));
        }

        return array('success' => true, 'data' => $json);
    }

    public function create_shipment($shipment_data) {
        return $this->make_request('shipments', 'POST', $shipment_data);
    }

    /**
     * Creates a label from an existing shipment.
     * The API requires the shipment ID in the URL path.
     *
     * @param string $shipment_id The ID of the existing shipment.
     * @param array $label_options The payload with label-specific options.
     * @return array The API response.
     */
    public function create_label($shipment_id, $label_options) {
        // First, check if the shipment ID is valid before making the request.
        if (empty($shipment_id)) {
            return array('success' => false, 'data' => 'Error: A valid shipment ID is required to create a label.');
        }

        $endpoint = 'labels/shipment/' . $shipment_id;
        return $this->make_request($endpoint, 'POST', $label_options);
    }

    public function schedule_pickup($data) {
        return $this->make_request('pickups', 'POST', $data);
    }

    public function get_rates($data) {
        return $this->make_request('rates', 'POST', $data);
    }


    public function track_package($data) {
        // ShipEngine tracking API uses a GET request with query parameters.
        $endpoint = 'tracking';
        // Check if the endpoint needs parameters appended.
        if (!empty($data)) {
            $endpoint .= '?' . http_build_query($data);
        }

        // The request method is now 'GET', and no data payload is passed.
        return $this->make_request($endpoint, 'GET');
    }

    public function get_shipments() {
        return $this->make_request('shipments', 'GET');
    }
}
