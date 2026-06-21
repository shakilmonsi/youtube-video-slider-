<?php
/**
 * Plugin Name: YouTube Video Slider for Elementor
 * Description: A lightweight YouTube video card slider widget for Elementor Free. Add YouTube links, get auto thumbnails, ratings, and a beautiful slide carousel with arrow navigation.
 * Version: 1.0.0
 * Author: Custom Build
 * Text Domain: yt-video-slider
 * Elementor tested up to: 3.25
 * Elementor Pro tested up to: 3.25
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'YTVS_VERSION', '1.0.0' );
define( 'YTVS_PLUGIN_FILE', __FILE__ );
define( 'YTVS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'YTVS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin class
 */
final class YTVS_Plugin {

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	public function init() {

		// Check if Elementor is installed and activated.
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return;
		}

		// Register widget scripts/styles.
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_styles' ) );

		// Register widget category.
		add_action( 'elementor/elements/categories_registered', array( $this, 'add_widget_category' ) );

		// Register the widget.
		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
	}

	public function admin_notice_missing_elementor() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'yt-video-slider' ),
			'<strong>' . esc_html__( 'YouTube Video Slider for Elementor', 'yt-video-slider' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'yt-video-slider' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function add_widget_category( $elements_manager ) {
		$elements_manager->add_category(
			'ytvs-category',
			array(
				'title' => esc_html__( 'YouTube Video Slider', 'yt-video-slider' ),
				'icon'  => 'fa fa-youtube-play',
			)
		);
	}

	public function register_scripts() {
		wp_register_script(
			'ytvs-swiper',
			YTVS_PLUGIN_URL . 'assets/lib/swiper-bundle.min.js',
			array(),
			'11.0.5',
			true
		);

		wp_register_script(
			'ytvs-frontend',
			YTVS_PLUGIN_URL . 'assets/js/frontend.js',
			array( 'jquery', 'ytvs-swiper' ),
			YTVS_VERSION,
			true
		);
	}

	public function register_styles() {
		wp_register_style(
			'ytvs-swiper',
			YTVS_PLUGIN_URL . 'assets/lib/swiper-bundle.min.css',
			array(),
			'11.0.5'
		);

		wp_register_style(
			'ytvs-frontend',
			YTVS_PLUGIN_URL . 'assets/css/frontend.css',
			array( 'ytvs-swiper' ),
			YTVS_VERSION
		);
	}

	public function register_widget( $widgets_manager ) {
		require_once YTVS_PLUGIN_DIR . 'includes/class-ytvs-widget.php';
		$widgets_manager->register( new \YTVS_Video_Slider_Widget() );
	}
}

YTVS_Plugin::instance();
