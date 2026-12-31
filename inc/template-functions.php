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
 * Send visitors to the network translation page when an event site has none.
 */
function wpad_redirect_missing_translate_page() {
	global $wp;

	if ( ! is_multisite() || is_main_site() || ! is_404() || 'translate' !== $wp->request ) {
		return;
	}

	if ( ! in_array( $_SERVER['REQUEST_METHOD'], array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	// Avoid the admin fallback on sites mapped to a different host.
	$destination = wp_validate_redirect( network_home_url( '/translate/' ) );
	if ( $destination && wp_safe_redirect( $destination ) ) {
		exit;
	}
}
add_action( 'template_redirect', 'wpad_redirect_missing_translate_page', 9 );
