<?php

/**
 * Plugin Name: Services Section - Block
 * Plugin URI:  https://bplugins.com/products/services-section/
 * Description: Use Services Section Block to provide services of your business to clients with customizable settings.
 * Version: 1.4.8
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: services-section
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( function_exists( 'ss_fs' ) ) {
    ss_fs()->set_basename( false, __FILE__ );
} else {
    define( 'SSB_VERSION', ( isset( $_SERVER['HTTP_HOST'] ) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.4.8' ) );
    define( 'SSB_DIR_URL', plugin_dir_url( __FILE__ ) );
    define( 'SSB_DIR_PATH', plugin_dir_path( __FILE__ ) );
    define( 'SSB_HAS_FRMS', file_exists( dirname( __FILE__ ) . '/vendor/freemius/start.php' ) );
    if ( !function_exists( 'ss_fs' ) ) {
        function ss_fs() {
            global $ss_fs;
            if ( !isset( $ss_fs ) ) {
                if ( SSB_HAS_FRMS ) {
                    require_once SSB_DIR_PATH . '/vendor/freemius/start.php';
                } else {
                    require_once SSB_DIR_PATH . '/vendor/freemius-lite/start.php';
                }
                $ssbConfig = [
                    'id'                  => '18628',
                    'slug'                => 'services-section',
                    'premium_slug'        => 'services-section-pro',
                    'type'                => 'plugin',
                    'public_key'          => 'pk_e9793d569da544eb6078cf6a751f1',
                    'is_premium'          => false,
                    'premium_suffix'      => 'Pro',
                    'has_premium_version' => true,
                    'has_addons'          => false,
                    'has_paid_plans'      => true,
                    'trial'               => array(
                        'days'               => 7,
                        'is_require_payment' => true,
                    ),
                    'menu'                => array(
                        'slug'       => 'edit.php?post_type=services_section',
                        'first-path' => 'edit.php?post_type=services_section&page=ssb_demo_page#/welcome',
                        'support'    => false,
                    ),
                ];
                $ss_fs = ( SSB_HAS_FRMS ? fs_dynamic_init( $ssbConfig ) : fs_lite_dynamic_init( $ssbConfig ) );
            }
            return $ss_fs;
        }

        ss_fs();
        do_action( 'ss_fs_loaded' );
    }
    if ( SSB_HAS_FRMS ) {
        require_once SSB_DIR_PATH . 'includes/LicenseActivation.php';
    }
    require_once SSB_DIR_PATH . 'includes/utility/functions.php';
    require_once SSB_DIR_PATH . 'includes/ssbPlugin/plugin.php';
    require_once SSB_DIR_PATH . 'includes/admin/Deal.php';
    require_once SSB_DIR_PATH . 'includes/class-services-section-promo-banner.php';
    add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
        $help_link = '<a href="' . admin_url( 'edit.php?post_type=services_section&page=ssb_demo_page' ) . '" style="color:#FF7A00;font-weight:bold;">Help & Demos</a>';
        $links[] = $help_link;
        return $links;
    } );
    if ( !function_exists( 'ssbPluginActionLinks' ) ) {
        function ssbPluginActionLinks(  $links, $file  ) {
            if ( plugin_basename( __FILE__ ) !== $file ) {
                return $links;
            }
            if ( \SSB\Deal::isActive() ) {
                $links['bfcm-deal'] = sprintf(
                    '<a href="%s" style="%s">%s</a>',
                    esc_url( \SSB\Deal::url() ),
                    'color: #dc2626; font-weight: 700;',
                    sprintf( 
                        /* translators: %s: The discount, e.g. "45%" or "up to 60%". */
                        __( 'Get Pro Now and Save %s in this BFCM!', 'services-section' ),
                        \SSB\Deal::offText()
                     )
                );
            } elseif ( !(class_exists( 'SSB_PromoBanner' ) && SSB_PromoBanner::is_pro_active()) ) {
                $goProLink = 'https://bplugins.com/products/services-section/pricing/?utm_source=admin&utm_medium=plugins&utm_campaign=bfcm2026';
                $links['ssb-go-pro'] = sprintf(
                    '<a href="%s" target="_blank" rel="noopener noreferrer" style="%s">%s</a>',
                    esc_url( $goProLink ),
                    'color:#d63638;font-weight:bold;',
                    esc_html__( 'Upgrade to Pro', 'services-section' )
                );
            }
            return $links;
        }

    }
    add_filter(
        'plugin_action_links_' . plugin_basename( __FILE__ ),
        'ssbPluginActionLinks',
        10,
        2
    );
}