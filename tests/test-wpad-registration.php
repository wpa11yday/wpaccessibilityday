<?php
/**
 * Tests for the registration link shortcode with the event theme active.
 *
 * @package wp-accessibility-day
 */

/**
 * Exercise the shortcode through the WordPress parser.
 */
class Test_Wpad_Registration extends WP_UnitTestCase {

	/**
	 * A saved registration URL alone does not mean registration is open.
	 */
	public function test_switches_with_the_conference_setting() {
		$shortcode = '[wpad_registration open_text="Book a place" closed_text="Join our list" closed_link="/join-our-email-list/"]';
		update_option( 'wpcs_field_registration', 'https://example.org/register/' );
		update_option( 'wpcs_registration_open', 'true' );
		$this->assertSame( '<a class="button" href="https://example.org/register/">Book a place</a>', do_shortcode( $shortcode ) );

		update_option( 'wpcs_registration_open', 'false' );
		$this->assertSame(
			'<a class="button" href="' . esc_url( home_url( '/join-our-email-list/' ) ) . '">Join our list</a>',
			do_shortcode( $shortcode )
		);
	}

	/**
	 * No button or empty link should remain when either fallback attribute is absent.
	 */
	public function test_closed_without_a_complete_fallback() {
		delete_option( 'wpcs_registration_open' );
		$this->assertSame( '', do_shortcode( '[wpad_registration]' ) );
		$this->assertSame( '', do_shortcode( '[wpad_registration closed_text="Notify me"]' ) );
		$this->assertSame( '', do_shortcode( '[wpad_registration closed_link="/updates/"]' ) );
		$this->assertSame( '', do_shortcode( '[wpad_registration closed_text="Subscribe" closed_link="missing host"]' ) );
	}

	/**
	 * An open registration requires a usable destination and label.
	 */
	public function test_open_registration() {
		update_option( 'wpcs_registration_open', 'true' );
		delete_option( 'wpcs_field_registration' );
		$this->assertSame( '', do_shortcode( '[wpad_registration]' ) );

		update_option( 'wpcs_field_registration', 'https://example.org/register/?event=1&from=site' );
		$this->assertSame(
			'<a class="button" href="https://example.org/register/?event=1&#038;from=site">Register now</a>',
			do_shortcode( '[wpad_registration]' )
		);
		$this->assertSame( '', do_shortcode( '[wpad_registration open_text="  "]' ) );
		$this->assertStringContainsString( '>You &amp; me</a>', do_shortcode( '[wpad_registration open_text="You & me"]' ) );
	}

	/**
	 * The homepage should not display a padded, empty panel for a hidden link.
	 */
	public function test_standalone_header_widget() {
		delete_option( 'wpcs_registration_open' );
		$widget   = new WP_Widget_Block();
		$header   = array( 'id' => 'entry-header-cta' );
		$instance = array( 'content' => "<!-- wp:shortcode -->\n[wpad_registration]\n<!-- /wp:shortcode -->" );
		$this->assertFalse( apply_filters( 'widget_display_callback', $instance, $widget, $header ) );
		$this->assertSame( $instance, apply_filters( 'widget_display_callback', $instance, $widget, array( 'id' => 'sidebar' ) ) );

		$instance['content'] .= '<!-- wp:paragraph --><p>Event details</p><!-- /wp:paragraph -->';
		$this->assertSame( $instance, apply_filters( 'widget_display_callback', $instance, $widget, $header ) );
	}
}
