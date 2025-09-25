<?php
/**
 * Plugin Name: Image Mockup Maker
 * Plugin URI: https://github.com/michaelignacio/image-mockup-maker
 * Description: A powerful WordPress plugin for generating customizable image placeholders locally. Features REST API, shortcodes, and professional architecture.
 * Version: 1.0.0
 * Author: Michael Ignacio
 * Author URI: https://github.com/michaelignacio
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: image-mockup-maker
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.8
 * Requires PHP: 7.4
 * Tags: placeholder, mockup, images, development, api
 */

if (!defined('ABSPATH')) {
    exit;
}

define('IMGMKP_VERSION', '1.0.0');
define('IMGMKP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('IMGMKP_PLUGIN_PATH', plugin_dir_path(__FILE__));

require_once IMGMKP_PLUGIN_PATH . 'includes/class-image-mockup-maker.php';

function imgmkp_init_plugin() {
    IMGMKP_Main_Plugin::get_instance();
}

register_activation_hook(__FILE__, array('IMGMKP_Main_Plugin', 'activate'));
register_deactivation_hook(__FILE__, array('IMGMKP_Main_Plugin', 'deactivate'));

add_action('plugins_loaded', 'imgmkp_init_plugin');