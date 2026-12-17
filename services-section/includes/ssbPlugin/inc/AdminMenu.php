<?php

namespace ServicesSection;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class AdminMenu  {
    function __construct() {
        add_action('admin_menu', [ $this, 'addDemoSubmenu' ]);
        add_action( 'admin_menu', [ $this, 'redirectLegacyDemoPage' ], PHP_INT_MAX );
    }

    function addDemoSubmenu() {
        add_submenu_page(
            'edit.php?post_type=services_section',
            __( 'Help & Demos', 'services-section' ),
            __( 'Help & Demos', 'services-section' ),
            'manage_options',
            'services_section_demo_page',
            [ $this, 'renderDemoPage' ]
        );
    }

    /**
     * Up to 1.5.0 the Help & Demos page was `ssb_demo_page`. Send old bookmarks and links to the
     * new page (the browser keeps a `#/…` tab fragment). Runs before WordPress denies unknown pages.
     */
    function redirectLegacyDemoPage() {
        global $plugin_page;

        if ( 'ssb_demo_page' === $plugin_page ) {
            wp_safe_redirect( admin_url( 'edit.php?post_type=services_section&page=services_section_demo_page' ) );
            exit;
        }
    }

    function renderDemoPage() {
        ?>
            <div
                id='ssbCurrentBplDashboard'
                data-info='<?php echo esc_attr( wp_json_encode( [
                    'version' => SERVICES_SECTION_VERSION,
                    'adminUrl' => admin_url(),
                    'pluginUrl' => SERVICES_SECTION_DIR_URL
                ] ) ); ?>'
            ></div>
        <?php
    }

}