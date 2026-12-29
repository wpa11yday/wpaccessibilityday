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

/**
 * Skip the padded header widget if its only content is a hidden registration link.
 *
 * @param array|false $instance Widget settings, or false to hide the widget.
 * @param WP_Widget   $widget   Current widget.
 * @param array       $args     Sidebar display arguments.
 * @return array|false
 */
function wpad_hide_empty_registration_widget( $instance, $widget, $args ) {
	if ( 'entry-header-cta' !== ( $args['id'] ?? '' ) || ! ( $widget instanceof WP_Widget_Block ) || empty( $instance['content'] ) ) {
		return $instance;
	}

	$blocks = parse_blocks( trim( $instance['content'] ) );
	if ( 1 !== count( $blocks ) || 'core/shortcode' !== $blocks[0]['blockName'] ) {
		return $instance;
	}

	// Do not run other shortcodes or hide a block containing additional text.
	$content = trim( $blocks[0]['innerHTML'] );
	$pattern = get_shortcode_regex( array( 'wpad_registration' ) );
	if ( preg_match( '/^' . $pattern . '$/', $content ) && '' === do_shortcode( $content ) ) {
		return false;
	}

	return $instance;
}
add_filter( 'widget_display_callback', 'wpad_hide_empty_registration_widget', 10, 3 );
