<?php
namespace Majwala_Addons;

class Admin {
    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    public function enqueue_styles() {
        wp_enqueue_style(
            $this->plugin_name . '-admin',
            plugin_dir_url(__FILE__) . 'css/admin.css',
            array(),
            $this->version,
            'all'
        );
    }

    public function enqueue_scripts() {
        wp_enqueue_script(
            $this->plugin_name . '-admin',
            plugin_dir_url(__FILE__) . 'js/admin.js',
            array('jquery'),
            $this->version,
            false
        );
    }
    
    public function add_1778576966477_page() {
        add_menu_page(
            __('Majwala Addons', 'majwala-addons'),
            __('Majwala Addons', 'majwala-addons'),
            'manage_options',
            'majwala-addons-1778576966477',
            array($this, 'majwala_addons_plugin'),
            'dashicons-superhero',
            null
        );
    }
    
    public function majwala_addons_plugin() {
        include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/Dashboard.php';
    }
}