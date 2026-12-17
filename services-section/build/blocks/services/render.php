<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$services_section_prefix  = 'ssbServices';
$services_section_id      = wp_unique_id( "$services_section_prefix-" );

// Only the 9 known layouts; anything else falls back to the default layout.
$services_section_layout = $attributes['layout'] ?? 'default';
if ( ! in_array( $services_section_layout, [ 'default', 'layout1', 'layout2', 'layout3', 'layout4', 'layout5', 'layout6', 'layout7', 'layout8' ], true ) ) {
	$services_section_layout = 'default';
}

// Column counts are whole numbers (a malformed saved value falls back to the default for that device).
$services_section_column_defaults = [ 'desktop' => 3, 'tablet' => 2, 'mobile' => 1 ];
$services_section_columns         = wp_parse_args( $attributes['columns'] ?? [], $services_section_column_defaults );
foreach ( $services_section_column_defaults as $services_section_device => $services_section_default ) {
	$services_section_columns[ $services_section_device ] = is_scalar( $services_section_columns[ $services_section_device ] ) ? absint( $services_section_columns[ $services_section_device ] ) : $services_section_default;
}
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?> id='<?php echo esc_attr( $services_section_id ); ?>' data-attributes='<?php echo esc_attr( wp_json_encode( $attributes ) ); ?>'>
	<div class='<?php echo esc_attr( $services_section_prefix ); ?>Style'></div>

	<div class='<?php echo esc_attr( $services_section_prefix ); ?> <?php echo esc_attr( $services_section_layout ); ?> columns-<?php echo esc_attr( $services_section_columns['desktop'] ); ?> columns-tablet-<?php echo esc_attr( $services_section_columns['tablet'] ); ?> columns-mobile-<?php echo esc_attr( $services_section_columns['mobile'] ); ?>'>
		<?php echo wp_kses_post( $content ); ?>
	</div>
</div>