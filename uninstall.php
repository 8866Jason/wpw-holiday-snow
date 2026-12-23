<?php
/**
 * Uninstall handler for WPW Holiday Snow.
 *
 * @package WPW_Holiday_Snow
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$option_name = (string) apply_filters( 'jetpack_holiday_snow_option_name', 'jetpack_holiday_snow_enabled' );
delete_option( $option_name );
