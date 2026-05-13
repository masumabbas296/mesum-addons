<?php
/**
 * Plugin Name: Majwala Addons
 * Plugin URI: 
 * Description: A collection of widgets and tools for wordpress blog.
 * Version: 1.0.1
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: MESUM ABBAS JAFARI
 * Author URI: 
 * License: GPL-2.0+
 * Text Domain: majwala-addons
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

define('MAJWALA_ADDONS_VERSION', '1.0.1');
define('MAJWALA_ADDONS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MAJWALA_ADDONS_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * The code that runs during plugin activation.
 */
function activate_majwala_addons() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-activator.php';
    Majwala_Addons\Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_majwala_addons() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-deactivator.php';
    Majwala_Addons\Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_majwala_addons');
register_deactivation_hook(__FILE__, 'deactivate_majwala_addons');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-plugin.php';

/**
 * Begins execution of the plugin.
 */
function run_majwala_addons() {
    $plugin = new Majwala_Addons\Plugin();
    $plugin->run();
}
run_majwala_addons();