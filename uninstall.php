<?php
// If uninstall not called from WordPress, then exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up plugin data
function majwala_addons_cleanup() {
    global $wpdb;
    
    // Delete options
    delete_option('majwala-addons_version');
    
    // Delete custom tables
    // $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}majwala-addons_example");
}

majwala_addons_cleanup();