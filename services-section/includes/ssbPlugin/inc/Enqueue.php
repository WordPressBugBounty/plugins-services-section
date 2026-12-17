<?php

namespace ServicesSection;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Enqueue {
    function __construct() {
        add_action( 'enqueue_block_assets', [ $this, 'enqueueBlockAssets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'adminEnqueueScripts' ] );
    }

    /**
     * Block assets.
     *
     * `services-section-font-awesome` is registered (never enqueued here) so the `services` block can
     * list the handle in its block.json `style` array — WordPress then loads it only
     * on pages where the block is actually present.
     */
    function enqueueBlockAssets() {
        wp_register_style( 'services-section-font-awesome', SERVICES_SECTION_DIR_URL . 'includes/assets/css/font-awesome.min.css', [], '7.3.1' );
    }

    /**
     * Dependencies and version of a compiled admin script, from its wp-scripts asset file.
     */
    private function asset( $name ) {
        $file  = SERVICES_SECTION_DIR_PATH . "build/$name.asset.php";
        $asset = file_exists( $file ) ? require $file : [];

        return [
            'dependencies' => $asset['dependencies'] ?? [],
            'version'      => $asset['version'] ?? SERVICES_SECTION_VERSION,
        ];
    }

    function adminEnqueueScripts( $screen ) {
        global $typenow;

        if ( 'services_section' === $typenow ) {
            wp_enqueue_style( 'services-section-font-awesome', SERVICES_SECTION_DIR_URL . 'includes/assets/css/font-awesome.min.css', [], '7.3.1' );

            // Block styles reach the editor and its iframe through block.json, so they are not enqueued here.

            $post_asset = $this->asset( 'admin-post' );
            wp_enqueue_script( 'services-section-admin-post', SERVICES_SECTION_DIR_URL . 'build/admin-post.js', $post_asset['dependencies'], $post_asset['version'], true );
            wp_set_script_translations( 'services-section-admin-post', 'services-section', SERVICES_SECTION_DIR_PATH . 'languages' );
            wp_enqueue_style( 'services-section-admin-post', SERVICES_SECTION_DIR_URL . 'build/admin-post.css', [], $post_asset['version'] );

            if ( in_array( $screen, [ 'services_section_page_services_section_demo_page' ], true ) ) {
                $dashboard_asset = $this->asset( 'admin-dashboard' );
                $dashboard_deps  = array_values( array_unique( array_merge( [ 'react', 'react-dom', 'wp-util' ], $dashboard_asset['dependencies'] ) ) );

                wp_enqueue_script( 'services-section-admin-dashboard', SERVICES_SECTION_DIR_URL . 'build/admin-dashboard.js', $dashboard_deps, $dashboard_asset['version'], true );
                wp_set_script_translations( 'services-section-admin-dashboard', 'services-section', SERVICES_SECTION_DIR_PATH . 'languages' );
                wp_enqueue_style( 'services-section-admin-dashboard', SERVICES_SECTION_DIR_URL . 'build/admin-dashboard.css', [], $dashboard_asset['version'] );
            }
        }
    }
}
