<?php
/**
 * Plugin Name: Services Section - Block
 * Plugin URI:  https://bplugins.com/products/services-section/
 * Description: Use Services Section Block to provide services of your business to clients with customizable settings.
 * Version: 1.5.1
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: services-section
 */

if ( !defined( 'ABSPATH' ) ) { exit; }

define( 'SERVICES_SECTION_VERSION', '1.5.1' );
define( 'SERVICES_SECTION_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'SERVICES_SECTION_DIR_PATH', plugin_dir_path( __FILE__ ) );

require_once SERVICES_SECTION_DIR_PATH . 'includes/ssbPlugin/plugin.php';

/**
 * Links in this plugin's row on the Plugins screen: "Help & Demos" and "Upgrade to Pro".
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function services_section_plugin_action_links( $links ) {
	$links[] = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'edit.php?post_type=services_section&page=services_section_demo_page' ) ),
		esc_html__( 'Help & Demos', 'services-section' )
	);

	$links['services-section-go-pro'] = sprintf(
		'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
		esc_url( 'https://bplugins.com/products/services-section/pricing/?utm_source=admin&utm_medium=plugins' ),
		esc_html__( 'Upgrade to Pro', 'services-section' )
	);

	return $links;
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'services_section_plugin_action_links' );




