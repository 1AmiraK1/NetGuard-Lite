<?php
/**
 * Plugin Name: NetGuard
 * Description: A lightweight plugin to block specific outbound HTTP requests using wildcard patterns.
 * Version: 1.0.0
 * Author: Amir Kermani
 * Text Domain: netguard
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NETGUARD_PATH', plugin_dir_path( __FILE__ ) );
define( 'NETGUARD_URL', plugin_dir_url( __FILE__ ) );

// Core modules
require_once NETGUARD_PATH . 'core/blocker.php';

// Admin UI
if ( is_admin() ) {
    require_once NETGUARD_PATH . 'admin/settings-page.php';
}