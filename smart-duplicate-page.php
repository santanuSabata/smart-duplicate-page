<?php 
/*
Plugin Name: Smart Duplicate Page
Plugin URI: https://github.com/santanuSabata/smart-duplicate-page
Description: Duplicate posts, pages and custom post types with one click.
Version: 1.0.0
Requires at least: 5.8
Tested up to: 6.9
Requires PHP: 7.4
Author: Santanu Sabata
Author URI: https://github.com/santanuSabata
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: smart-duplicate-page
Domain Path: /languages
*/


if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SDP_VERSION', '1.0.0' );
define( 'SDP_PATH', plugin_dir_path( __FILE__ ) );
define( 'SDP_URL', plugin_dir_url( __FILE__ ) );

require_once SDP_PATH . 'includes/class-sdp-duplicator.php';

function sdp_init_plugin() {
    new SDP_Duplicator();
}
add_action( 'plugins_loaded', 'sdp_init_plugin' );