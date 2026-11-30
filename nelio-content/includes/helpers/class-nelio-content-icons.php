<?php
/**
 * Registers Nelio Content icons.
 *
 * @package Nelio_Content
 */

defined( 'ABSPATH' ) || exit;

/** Registers the Nelio Content icon collection. */
class Nelio_Content_Icons {

	/**
	 * This instance.
	 *
	 * @var Nelio_Content_Icons|null
	 */
	protected static $instance;

	/**
	 * Returns this instance.
	 *
	 * @return Nelio_Content_Icons
	 */
	public static function instance() {

		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Hooks into WordPress.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'init', array( $this, 'register_icons' ) );
	}

	/**
	 * Registers the Nelio Content icon collection and icons.
	 *
	 * @return void
	 */
	public function register_icons() {
		if ( ! function_exists( 'wp_is_valid_icon_name' ) ) {
			return;
		}

		wp_register_icon_collection(
			'nelio-content',
			array(
				'label' => 'Nelio Content',
			)
		);

		wp_register_icon(
			'nelio-content/logo',
			array(
				'label'     => _x( 'Nelio Content Logo', 'text', 'nelio-content' ),
				'file_path' => nelio_content()->plugin_path . '/assets/dist/images/logo.svg',
			)
		);
	}
}
