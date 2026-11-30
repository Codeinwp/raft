<?php
/**
 * Support Hub metadata test.
 *
 * @package raft
 */

class Test_Support_Hub extends WP_UnitTestCase {
	/**
	 * The Support Hub opt-in wires raft_support_hub_metadata and returns a
	 * complete payload: is_pro and the Help-form links.
	 */
	public function test_support_hub_metadata_is_registered_and_complete() {
		new \Raft\Admin(); // Registers the filter in its constructor.

		$meta = apply_filters( 'raft_support_hub_metadata', array() );

		$this->assertIsArray( $meta );
		$this->assertFalse( $meta['is_pro'], 'Raft is a free theme with no Pro tier.' );
		$this->assertCount( 2, $meta['links'] );

		foreach ( $meta['links'] as $link ) {
			$this->assertNotEmpty( $link['icon'] );
			$this->assertNotEmpty( $link['text'] );
			$this->assertNotFalse( filter_var( $link['url'], FILTER_VALIDATE_URL ), 'each link has a valid URL' );
		}
	}

	/**
	 * The Help button is dropped on the core Dashboard and Themes screens, where the theme fires
	 * themeisle_internal_page for its survey, and kept on any other screen.
	 */
	public function test_support_hub_launcher_is_hidden_on_core_screens() {
		$admin = new \Raft\Admin();

		$this->assertSame( 1, has_action( 'admin_print_footer_scripts', array( $admin, 'hide_support_hub_launcher' ) ) );

		foreach ( array( 'dashboard' => false, 'themes' => false, 'edit-post' => true ) as $screen => $kept ) {
			set_current_screen( $screen );
			wp_enqueue_script( 'themeisle-sdk-support-hub', 'https://example.org/support-hub.js', array(), '1', true );

			$admin->hide_support_hub_launcher();

			$this->assertSame( $kept, wp_script_is( 'themeisle-sdk-support-hub', 'enqueued' ), $screen );
			wp_dequeue_script( 'themeisle-sdk-support-hub' );
		}
		set_current_screen( 'front' );
	}
}
