<?php
/**
 * Plugin Name: Icebaker Custom Widget
 * Description: Custom Icebaker Widget for grid view.
 * Version:           1.0.1
 * Author:            Leadmakers
 * Author URI:        https://leadmakers.dk/
 * Text Domain:       icebaker-widget
 * * Requires at least: 5.8
 * Requires PHP:      7.4
 * Elementor tested up to: 3.20.0
 * * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function register_custom_grid_widget( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/grid-widget.php' );
    $widgets_manager->register( new \Elementor_Icebaker_Custom_widget() );
}
add_action( 'elementor/widgets/register', 'register_custom_grid_widget' );

function custom_grid_widget_assets() {
    wp_register_style( 'grid-widget-style', plugins_url( '/assets/css/style.css', __FILE__ ) );
    wp_register_script( 'grid-widget-script', plugins_url( '/assets/js/script.js', __FILE__ ), array('jquery'), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'custom_grid_widget_assets' );