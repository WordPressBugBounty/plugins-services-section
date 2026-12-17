<?php
namespace ServicesSection;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shortcode {
    private $post_type = 'services_section';

    function __construct() {
        add_action( 'init', [ $this, 'onInit' ] );
        add_shortcode( 'services_section', [ $this, 'renderShortcode' ] );

        add_filter( 'use_block_editor_for_post', [ $this, 'useBlockEditorForPost' ], 999, 2 );
    }

    /**
     * The shortcode post type.
     *
     * Every argument below is preserved from the original registration in the Init class so
     * existing posts, menu position and the menu slug
     * (`edit.php?post_type=services_section`) keep working untouched. New posts start
     * with the Services Section block (the template applies to NEW posts only).
     * The former `template_lock => 'all'` was removed for the WordPress.org review (2026-12), and so were
     * `item_published` / `item_updated`, which sat outside `labels` and were never read by WordPress.
     */
    function onInit() {
        register_post_type( $this->post_type, [
            'label'  => __( 'Services Section', 'services-section' ),
            'labels' => [
                'add_new'      => __( 'Add New', 'services-section' ),
                'add_new_item' => __( 'Add New Service', 'services-section' ),
                'edit_item'    => __( 'Edit Service', 'services-section' ),
                'not_found'    => __( 'There was no Service please add one', 'services-section' ),
            ],
            'show_in_rest'       => true,
            'public'             => true,
            'publicly_queryable' => false,
            // The posts have no front-end page (they are shown through the shortcode), so keep them out of site search.
            'exclude_from_search' => true,
            'menu_icon'          => 'dashicons-portfolio',
            // New posts start with the Services Section block. No template lock: other
            // blocks can be added too, and displayContent() renders all of them.
            'template'           => [ [ 'services-section/services' ] ],
        ] );
    }

    /**
     * [services_section id="123"]
     */
    function renderShortcode( $atts ) {
        $atts = shortcode_atts( [
            'id' => 0,
        ], $atts, 'services_section' );

        $post_id = intval( $atts['id'] );
        if ( ! $post_id ) {
            return '';
        }

        $post = get_post( $post_id );

        if ( ! $post ) {
            return '';
        }

        if ( post_password_required( $post ) ) {
            return get_the_password_form( $post );
        }

        switch ( $post->post_status ) {
            case 'publish':
                return $this->displayContent( $post );

            case 'private':
                if ( current_user_can( 'read_post', $post_id ) ) {
                    return $this->displayContent( $post );
                }
                return '';

            case 'draft':
            case 'pending':
            case 'future':
                if ( current_user_can( 'edit_post', $post_id ) ) {
                    return $this->displayContent( $post );
                }
                return '';

            default:
                return '';
        }
    }

    /**
     * What the shortcode shows:
     * - a Services Section post (this plugin's post type): all of its top-level blocks.
     *   Posts saved while the post type was locked hold exactly one block, so their
     *   output is the same as before.
     * - any other post: its first block, only when that block is a Services Section
     *   block. Other content is not shown through this shortcode.
     */
    function displayContent( $post ) {
        $blocks = parse_blocks( $post->post_content );

        if ( empty( $blocks ) || ! isset( $blocks[0] ) ) {
            return '';
        }

        if ( $this->post_type === $post->post_type ) {
            $output = '';
            foreach ( $blocks as $block ) {
                // Skip the empty whitespace "blocks" parse_blocks() returns between blocks.
                if ( empty( $block['blockName'] ) && '' === trim( $block['innerHTML'] ) ) {
                    continue;
                }
                $output .= render_block( $block );
            }
            return $output;
        }

        if ( isset( $blocks[0]['blockName'] ) && 'services-section/services' === $blocks[0]['blockName'] ) {
            return render_block( $blocks[0] );
        }

        return '';
    }

    function useBlockEditorForPost( $use, $post ) {
        if ( is_object( $post ) && isset( $post->post_type ) && $this->post_type === $post->post_type ) {
            return true;
        }

        return $use;
    }
}
