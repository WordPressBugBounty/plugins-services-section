<?php

namespace ServicesSection;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Init {
    function __construct() {
        add_action( 'init', [ $this, 'onInit' ] );
        add_filter( 'block_categories_all', [ $this, 'registerBlockCategory' ], 10, 2 );
    }

    function onInit() {
        $this->registerBlocks();

        wp_set_script_translations( 'services-section-services-editor-script', 'services-section', SERVICES_SECTION_DIR_PATH . 'languages' );
    }

    /**
     * Register the Services Section block and its Service child block.
     */
    function registerBlocks() {
        register_block_type( SERVICES_SECTION_DIR_PATH . 'build/blocks/services' );
        register_block_type( SERVICES_SECTION_DIR_PATH . 'build/blocks/service' );

        // `service` declares the `services` editor bundle as its editorScript so the
        // pair ships in one file; that makes WordPress mint a duplicate handle for the
        // same asset, which we drop here.
        wp_deregister_script( 'services-section-service-editor-script' );
    }

    /**
     * Register block category at the top of the list.
     */
    function registerBlockCategory( $categories, $context ) {
        if ( ! is_array( $categories ) ) {
            $categories = [];
        }

        // Prevent duplicate category
        foreach ( $categories as $category ) {
            if ( isset( $category['slug'] ) && 'services-section' === $category['slug'] ) {
                return $categories;
            }
        }

        // Add category at top
        array_unshift( $categories, [
            'slug'  => 'services-section',
            'title' => __( 'Services Section', 'services-section' ),
            'icon'  => null,
        ] );

        return $categories;
    }
}
