<?php
/**
 * Plugin Name:  Honeypot for Elementor Forms
 * Plugin URI:   https://coresolstudio.com
 * Description:  Lightweight honeypot anti-spam protection for Elementor Pro forms. No captchas, no API keys — just invisible trap fields that catch bots.
 * Version:      1.0.0
 * Author:       Hassan Ali | Coresol Studio
 * Author URI:   https://coresolstudio.com
 * License:      GNU General Public License v2
 * License URI:  https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:  honeypot-for-elementor
 * Domain Path:  /languages
 * Requires PHP: 7.4
 * Requires at least: 5.8
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HFE_VERSION', '1.0.0' );
define( 'HFE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'HFE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

final class Honeypot_For_Elementor {

	private static ?self $instance = null;

	private string $field_name;
	private string $error_message;

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->field_name    = (string) get_option( 'hfe_field_name', '' );
		$this->error_message = (string) get_option( 'hfe_error_message', __( 'Spam detected. Please try again.', 'honeypot-for-elementor' ) );

		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_action( 'elementor_pro/forms/validation', [ $this, 'validate_form' ], 10, 2 );
		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
	}

	private function __clone() {}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'honeypot-for-elementor', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
	}

	public function enqueue_assets(): void {
		if ( empty( $this->field_name ) ) {
			return;
		}

		wp_enqueue_style(
			'hfe-honeypot',
			HFE_PLUGIN_URL . 'assets/css/honeypot.css',
			[],
			HFE_VERSION
		);

		wp_enqueue_script(
			'hfe-honeypot',
			HFE_PLUGIN_URL . 'assets/js/honeypot.js',
			[],
			HFE_VERSION,
			true
		);

		wp_add_inline_script( 'hfe-honeypot', 'var hfeConfig=' . wp_json_encode( [
			'fieldName'  => $this->field_name,
			'fieldValue' => wp_rand( 1111, 999999 ),
		] ) . ';', 'before' );
	}

	/**
	 * Validate the honeypot fields on Elementor Pro form submission.
	 *
	 * @param \ElementorPro\Modules\Forms\Classes\Form_Record  $record
	 * @param \ElementorPro\Modules\Forms\Classes\Ajax_Handler $ajax_handler
	 */
	public function validate_form( $record, $ajax_handler ): void {
		if ( $this->is_spam() ) {
			$all_fields = $record->get( 'fields' );
			$first_key  = array_key_first( $all_fields );

			if ( null !== $first_key ) {
				$ajax_handler->add_error(
					$all_fields[ $first_key ]['id'],
					esc_html( $this->error_message )
				);
			}
		}
	}

	/**
	 * Check if the current POST request looks like spam.
	 *
	 * Not spam only when:
	 * 1. The dynamic hidden field is present (JS executed and injected it).
	 * 2. The trap field `hfe_alt` exists AND is empty (bots fill every field).
	 */
	private function is_spam(): bool {
		$post_data = $_POST; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Elementor handles nonce

		if (
			isset( $post_data[ $this->field_name ] ) &&
			isset( $post_data['hfe_alt'] ) &&
			empty( $post_data['hfe_alt'] )
		) {
			return false;
		}

		return true;
	}

	/**
	 * Generate a random field name (letters + digits).
	 */
	public static function generate_field_name(): string {
		$chars = 'abcdefghijklmnopqrstuvwxyz';
		return substr( str_shuffle( $chars ), 0, 6 ) . wp_rand( 100, 9999 );
	}

	public static function activate(): void {
		add_option( 'hfe_field_name', self::generate_field_name() );
		add_option( 'hfe_error_message', __( 'Spam detected. Please try again.', 'honeypot-for-elementor' ) );
	}
}

register_activation_hook( __FILE__, [ 'Honeypot_For_Elementor', 'activate' ] );

Honeypot_For_Elementor::get_instance();
