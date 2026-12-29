<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package wp-accessibility-day
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function wp_accessibility_day_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	return $classes;
}
add_filter( 'body_class', 'wp_accessibility_day_body_classes' );

/**
 * Add a pingback url auto-discovery header for singularly identifiable articles.
 */
function wp_accessibility_day_pingback_header() {
	if ( is_singular() && pings_open() ) {
		echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
	}
}
add_action( 'wp_head', 'wp_accessibility_day_pingback_header' );

/**
 * Show a registration button or an optional alternative while sign-up is closed.
 *
 * @param array $atts Shortcode attributes for the button labels and closed link.
 * @return string
 */
function wpad_registration_link( $atts ) {
	$atts = shortcode_atts(
		array(
			'open_text'   => __( 'Register now', 'wp-accessibility-day' ),
			'closed_text' => '',
			'closed_link' => '',
		),
		$atts,
		'wpad_registration'
	);

	// Match the checkbox value used by the Conference Schedule banner.
	$open  = 'true' === get_option( 'wpcs_registration_open' );
	$label = trim( wp_strip_all_tags( $open ? $atts['open_text'] : $atts['closed_text'] ) );
	$url   = trim( $open ? get_option( 'wpcs_field_registration', '' ) : $atts['closed_link'] );

	if ( '' === $label || '' === $url ) {
		return '';
	}

	// Resolve a local path on this year's event site, including its subdirectory.
	if ( str_starts_with( $url, '/' ) && ! str_starts_with( $url, '//' ) ) {
		$url = home_url( $url );
	}

	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
		return '';
	}

	return sprintf( '<a class="button" href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
}
add_shortcode( 'wpad_registration', 'wpad_registration_link' );
