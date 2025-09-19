<?php
if (!defined('ABSPATH')) exit;

class DB_Model
{
    private static $instance;
    private $table_name;
    private $charset_collate;

    public static function get_instance($table)
    {
        if (!isset(self::$instance)) {
            self::$instance = new self($table);
        }
        return self::$instance;
    }

    public function __construct($table)
    {
        global $wpdb;
        $this->table_name = $wpdb->prefix . $table;
        $this->charset_collate = $wpdb->get_charset_collate();
    }

    protected function run_query($sql)
    {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public function insert($data)
    {
        global $wpdb;
        return $wpdb->insert($this->table_name, $data);
    }

    public function get($id)
    {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $id)
        );
    }

    public function update($id, $data)
    {
        global $wpdb;
        return $wpdb->update($this->table_name, $data, ['id' => $id]);
    }

    public function get_all()
    {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY id DESC");
    }
    public function get_all_submissions()
    {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY created DESC");
    }
}
