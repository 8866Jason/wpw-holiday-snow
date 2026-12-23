<?php
/**
 * Plugin Name: WPW Holiday Snow
 * Plugin URI: https://github.com/8866Jason/wpw-holiday-snow
 * Description: 復刻經典 Jetpack Holiday Snow 節慶飄雪特效，於「設定 → 一般」提供開關，每年 12 月 1 日至隔年 1 月 4 日自動飄雪；採純 Canvas 輕量渲染、跨更新率統一緩慢飄落速度、支援滑鼠微風跟隨與快取過期自動停用。
 * Version: 1.0.1
 * Author: WPW Design (WPW 網頁設計工作室)
 * Author URI: https://wpw.design/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpw-holiday-snow
 * Requires at least: 5.3
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WPW_Holiday_Snow' ) ) {

	final class WPW_Holiday_Snow {

		const VERSION       = '1.0.1';
		const OPTION_NAME   = 'jetpack_holiday_snow_enabled';
		const OPTION_VALUE  = 'letitsnow';
		const SCRIPT_HANDLE = 'wpw-holiday-snow';
		const START_MD      = 1201; // 12 月 1 日
		const END_MD        = 104;  // 隔年 1 月 4 日

		/**
		 * Singleton instance.
		 *
		 * @var WPW_Holiday_Snow|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @return WPW_Holiday_Snow
		 */
		public static function instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Register WordPress hooks.
		 */
		private function __construct() {
			add_action( 'admin_init', array( $this, 'register_settings' ) );
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 99 );
			add_filter(
				'plugin_action_links_' . plugin_basename( __FILE__ ),
				array( $this, 'add_settings_link' )
			);

			$option_name = $this->get_option_name();
			add_action( 'update_option_' . $option_name, array( $this, 'purge_page_cache' ), 10, 0 );
			add_action( 'add_option_' . $option_name, array( $this, 'purge_page_cache' ), 10, 0 );
		}

		/**
		 * Get option name (compatible with Jetpack Holiday Snow filter).
		 *
		 * @return string
		 */
		public function get_option_name() {
			return (string) apply_filters( 'jetpack_holiday_snow_option_name', self::OPTION_NAME );
		}

		/**
		 * Check whether today is within holiday snow season (Dec 1 - Jan 4 in site timezone).
		 *
		 * @return bool
		 */
		public function is_snow_season() {
			$md        = (int) wp_date( 'md' );
			$in_season = ( $md >= self::START_MD || $md <= self::END_MD );

			/**
			 * Filter whether holiday snow season is active.
			 * Compatible with legacy Jetpack filter name.
			 *
			 * @param bool $in_season True when date is between Dec 1 and Jan 4.
			 */
			return (bool) apply_filters( 'jetpack_is_holiday_snow_season', $in_season );
		}

		/**
		 * Check whether holiday snow option is enabled.
		 *
		 * @return bool
		 */
		public function is_snow_enabled() {
			$value = get_option( $this->get_option_name(), '' );
			return ( self::OPTION_VALUE === $value || '1' === (string) $value || true === $value );
		}

		/**
		 * Register checkbox in Settings -> General (matching Jetpack Holiday Snow UX).
		 */
		public function register_settings() {
			$option_name = $this->get_option_name();

			register_setting(
				'general',
				$option_name,
				array(
					'type'              => 'string',
					'sanitize_callback' => array( $this, 'sanitize_option' ),
					'default'           => '',
				)
			);

			add_settings_field(
				$option_name,
				esc_html__( '飄雪特效 (Holiday Snow)', 'wpw-holiday-snow' ),
				array( $this, 'render_setting_field' ),
				'general',
				'default',
				array( 'label_for' => $option_name )
			);
		}

		/**
		 * Sanitize setting value to match Jetpack's "letitsnow" convention.
		 *
		 * @param mixed $value Submitted option value.
		 * @return string
		 */
		public function sanitize_option( $value ) {
			return ! empty( $value ) ? self::OPTION_VALUE : '';
		}

		/**
		 * Render checkbox in Settings -> General.
		 */
		public function render_setting_field() {
			$option_name = $this->get_option_name();
			$enabled     = $this->is_snow_enabled();
			$in_season   = $this->is_snow_season();

			$status_text = $in_season
				? __( '目前正值節慶期間（12/1–1/4），勾選並儲存後前台會立即飄雪。', 'wpw-holiday-snow' )
				: __( '目前非節慶期間（每年 12/1 至隔年 1/4 自動顯示），屆時將依此設定自動啟用。', 'wpw-holiday-snow' );

			printf(
				'<label for="%1$s"><input type="checkbox" name="%1$s" id="%1$s" value="%2$s" %3$s /> %4$s</label><p class="description">%5$s</p>',
				esc_attr( $option_name ),
				esc_attr( self::OPTION_VALUE ),
				checked( true, $enabled, false ),
				esc_html__( '在我的網站上顯示飄雪效果，直到 1 月 4 日。', 'wpw-holiday-snow' ),
				esc_html( $status_text )
			);
		}

		/**
		 * Add Settings quick link on Plugins screen.
		 *
		 * @param array $links Existing action links.
		 * @return array
		 */
		public function add_settings_link( $links ) {
			$url  = admin_url( 'options-general.php#' . rawurlencode( $this->get_option_name() ) );
			$link = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $url ),
				esc_html__( '設定', 'wpw-holiday-snow' )
			);
			array_unshift( $links, $link );
			return $links;
		}

		/**
		 * Purge LiteSpeed page cache when snow setting changes.
		 */
		public function purge_page_cache() {
			if ( has_action( 'litespeed_purge_all' ) ) {
				do_action( 'litespeed_purge_all' );
			}
		}

		/**
		 * Enqueue lightweight Canvas snow script on frontend during season.
		 */
		public function enqueue_scripts() {
			if ( is_admin() || wp_doing_ajax() || is_feed() ) {
				return;
			}

			if ( function_exists( 'is_amp_endpoint' ) && is_amp_endpoint() ) {
				return;
			}

			if ( ! $this->is_snow_enabled() || ! $this->is_snow_season() ) {
				return;
			}

			$config = apply_filters(
				'wpw_holiday_snow_config',
				array(
					'startMd'      => self::START_MD,
					'endMd'        => self::END_MD,
					'forceSeason'  => false,
					'desktopCount' => 75,
					'mobileCount'  => 35,
					'speedScale'   => 1.0,
					'followMouse'  => true,
					'coreColor'    => '255, 255, 255',
					'haloColor'    => '153, 204, 255',
					'zIndex'       => 9999,
				)
			);

			wp_enqueue_script(
				self::SCRIPT_HANDLE,
				plugins_url( 'assets/js/holiday-snow.js', __FILE__ ),
				array(),
				self::VERSION,
				true
			);

			wp_add_inline_script(
				self::SCRIPT_HANDLE,
				'window.wpwHolidaySnowConfig = ' . wp_json_encode( $config ) . ';',
				'before'
			);
		}
	}

	WPW_Holiday_Snow::instance();
}
