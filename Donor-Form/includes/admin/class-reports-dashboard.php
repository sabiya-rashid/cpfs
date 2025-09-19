<?php
if (!defined('ABSPATH')) exit;

class Reports_Dashboard
{

    /**
     * Get all submissions grouped and summarized.
     */
    public static function get_dashboard_data()
    {
        $model   = DB_Model::get_instance('my_plugin_submissions');
        $records = $model->get_all_submissions();

        // Categorize by service type
        $phone_requests       = [];
        $calling_card_requests = [];
        $helping_hero_requests = [];

        foreach ($records as $rec) {
            $user_data = json_decode($rec->user_data, true);
            $service_type = isset($user_data['service_type']) ? strtolower(trim($user_data['service_type'])) : 'unknown';

            switch ($service_type) {
                case 'phone request':
                    $phone_requests[] = $rec;
                    break;
                case 'calling card request':
                    $calling_card_requests[] = $rec;
                    break;
                case 'helping hero request':
                    $helping_hero_requests[] = $rec;
                    break;
            }
        }

        // Helper function
        $get_status_counts = function ($list) {
            $counts = ['all' => count($list), 'approved' => 0, 'pending' => 0, 'rejected' => 0];
            foreach ($list as $item) {
                $status = strtolower($item->status);
                if (isset($counts[$status])) {
                    $counts[$status]++;
                }
            }
            return $counts;
        };

        // Count statuses
        $phone_counts = $get_status_counts($phone_requests);
        $card_counts  = $get_status_counts($calling_card_requests);
        $hero_counts  = $get_status_counts($helping_hero_requests);

        return compact('records', 'phone_requests', 'calling_card_requests', 'helping_hero_requests', 'phone_counts', 'card_counts', 'hero_counts');
    }
}
