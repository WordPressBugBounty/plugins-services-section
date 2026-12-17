<?php

namespace ServicesSection;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class CustomColumn {
    function __construct() {
        add_filter('manage_services_section_posts_columns', [ $this, 'manageColumns' ], 10);
        add_action('manage_services_section_posts_custom_column', [ $this, 'manageCustomColumns' ], 10, 2);  
    }

    function manageColumns( $defaults ) {
        unset($defaults['date']);
        $defaults['shortcode'] = __( 'ShortCode', 'services-section' );
        $defaults['date'] = __( 'Date', 'services-section' );
        return $defaults;
    }

    function manageCustomColumns( $column_name, $post_ID ) {
        if ($column_name == 'shortcode') {
            echo '<div class="bPlAdminShortcode" id="services-section-shortcode-' . esc_attr($post_ID) . '">
                    <input value="[services_section id=' . esc_attr($post_ID) . ']" data-ssb-shortcode-id="' . esc_attr($post_ID) . '" readonly>
                    <span class="tooltip">' . esc_html__( 'Copy To Clipboard', 'services-section' ) . '</span>
                  </div>';
        }
    }

}