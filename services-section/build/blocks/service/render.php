<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$services_section_id         = wp_unique_id('ssbService-');
$services_section_attributes = $attributes;

// Sanitize the link attribute to prevent XSS via dangerous protocols
if ( isset( $services_section_attributes['link'] ) ) {
	$services_section_attributes['link'] = esc_url( $services_section_attributes['link'], wp_allowed_protocols() );
}

// Versions up to 1.4.8 saved the default hover image as a remote URL. The image now
// ships with the plugin; it is recognised by its unique file name and the view
// script resolves this token to the bundled file.
if ( isset( $services_section_attributes['hoverBG']['image']['url'] ) && is_string( $services_section_attributes['hoverBG']['image']['url'] ) && '/i6qCSdM.png' === substr( $services_section_attributes['hoverBG']['image']['url'], -12 ) ) {
	$services_section_attributes['hoverBG']['image']['url'] = 'ssb-default-hover-bg';
}
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?> id='<?php echo esc_attr($services_section_id); ?>' data-attributes='<?php echo esc_attr(wp_json_encode($services_section_attributes)); ?>'></div>
