<?php
/**
 * Plugin Name: My First Plugin
 * Plugin URI: https://github.com/yourusername/my-first-plugin
 * Description: A simple example plugin that adds a shortcode [mfp_hello] to display a hello message.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://github.com/yourusername
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: my-first-plugin
 * Domain Path: /languages
 */

// Security check: Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Simple shortcode function
function mfp_hello_world() {
    return "Hello, this is my first plugin!";
}
add_shortcode('mfp_hello', 'mfp_hello_world');
