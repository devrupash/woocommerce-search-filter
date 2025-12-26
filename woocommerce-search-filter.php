<?php
/**
 * Plugin Name:       WooCommerce Search Filter
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       Handle the basics with this plugin.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Rupash Das
 * Author URI:        https://author.example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://example.com/my-plugin/
 * Text Domain:       woocommerce-search-filter
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
class Woocommerce_Search_Filter{
    public static function instance(){
        return new self();
    }

    private function __construct(){
        
        require_once __DIR__ . "/vendor/autoload.php";
        $this->define_constants();
        $this->load_classes();
        
    }

    private function load_classes(){

        new WS_Filter\Shortcode();
        new WS_Filter\Enqueue();
        new WS_Filter\Ajax();
        new WS_Filter\Cache();

    }

    private function define_constants(){
        define( 'WS_FILTER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
        define( 'WS_FILTER_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
    }

}
Woocommerce_Search_Filter::instance();