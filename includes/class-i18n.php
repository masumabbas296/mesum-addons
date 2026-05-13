<?php
namespace Majwala_Addons;

class I18n {
    public function load_plugin_textdomain() {
        load_plugin_textdomain(
            'majwala-addons',
            false,
            dirname(dirname(plugin_basename(__FILE__))) . '/languages/'
        );
    }
}