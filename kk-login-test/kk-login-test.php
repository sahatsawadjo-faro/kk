<?php
/**
 * Plugin Name: KK Login Test
 * Description: Landing page หน้า Login สำหรับ WordPress (shortcode [kk_login_test]) — สร้างหน้า "KK Login Test" ให้อัตโนมัติเมื่อเปิดใช้งาน
 * Version:     1.0.0
 * Author:      KK
 * Text Domain: kk-login-test
 * License:     GPLv2 or later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KKLT_VERSION', '1.0.0' );
define( 'KKLT_URL', plugin_dir_url( __FILE__ ) );
define( 'KKLT_PAGE_TITLE', 'KK Login Test' );
define( 'KKLT_PAGE_SLUG', 'kk-login-test' );
define( 'KKLT_OPTION_PAGE_ID', 'kklt_page_id' );

/**
 * สร้างหน้า "KK Login Test" เมื่อเปิดใช้งาน plugin
 */
function kklt_activate() {
	$page_id = (int) get_option( KKLT_OPTION_PAGE_ID );
	if ( $page_id && get_post_status( $page_id ) ) {
		return;
	}

	$existing = get_page_by_path( KKLT_PAGE_SLUG );
	if ( $existing ) {
		update_option( KKLT_OPTION_PAGE_ID, $existing->ID );
		return;
	}

	$new_id = wp_insert_post(
		array(
			'post_title'   => KKLT_PAGE_TITLE,
			'post_name'    => KKLT_PAGE_SLUG,
			'post_content' => '[kk_login_test]',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);

	if ( $new_id && ! is_wp_error( $new_id ) ) {
		update_option( KKLT_OPTION_PAGE_ID, $new_id );
	}
}
register_activation_hook( __FILE__, 'kklt_activate' );

/**
 * หน้านี้เป็นหน้า KK Login Test หรือไม่
 */
function kklt_is_landing_page() {
	$page_id = (int) get_option( KKLT_OPTION_PAGE_ID );
	return $page_id && is_page( $page_id );
}

/**
 * ใช้ template แบบเต็มหน้าจอ (ไม่มี header/footer ของ theme)
 */
function kklt_template( $template ) {
	if ( kklt_is_landing_page() ) {
		return plugin_dir_path( __FILE__ ) . 'templates/landing.php';
	}
	return $template;
}
add_filter( 'template_include', 'kklt_template', 99 );

/**
 * โหลด CSS เฉพาะเมื่อมี shortcode หรือเป็นหน้า landing
 */
function kklt_assets() {
	global $post;
	$has_shortcode = $post instanceof WP_Post && has_shortcode( $post->post_content, 'kk_login_test' );

	if ( kklt_is_landing_page() || $has_shortcode ) {
		wp_enqueue_style( 'kklt', KKLT_URL . 'assets/kk-login-test.css', array(), KKLT_VERSION );
		wp_enqueue_script( 'kklt', KKLT_URL . 'assets/kk-login-test.js', array(), KKLT_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'kklt_assets' );

/**
 * Shortcode: [kk_login_test redirect="/dashboard"]
 */
function kklt_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'redirect' => home_url( '/' ),
		),
		$atts,
		'kk_login_test'
	);

	ob_start();
	include plugin_dir_path( __FILE__ ) . 'templates/login-card.php';
	return ob_get_clean();
}
add_shortcode( 'kk_login_test', 'kklt_shortcode' );

/**
 * ถ้า login ไม่ผ่าน ให้กลับมาที่หน้า landing พร้อม error แทนที่จะไป wp-login.php
 */
function kklt_login_failed( $username ) {
	$referrer = wp_get_referer();
	if ( ! $referrer || false !== strpos( $referrer, 'wp-login' ) || false !== strpos( $referrer, 'wp-admin' ) ) {
		return;
	}

	if ( empty( $_POST['kklt_form'] ) ) {
		return;
	}

	wp_safe_redirect( add_query_arg( 'kklt_error', '1', remove_query_arg( 'kklt_error', $referrer ) ) );
	exit;
}
add_action( 'wp_login_failed', 'kklt_login_failed' );

/**
 * ช่อง username/password ว่าง -> authenticate ไม่เรียก wp_login_failed จึงดักแยก
 */
function kklt_empty_login( $user, $username, $password ) {
	if ( ! empty( $_POST['kklt_form'] ) && ( '' === $username || '' === $password ) ) {
		$referrer = wp_get_referer();
		if ( $referrer ) {
			wp_safe_redirect( add_query_arg( 'kklt_error', '2', remove_query_arg( 'kklt_error', $referrer ) ) );
			exit;
		}
	}
	return $user;
}
add_filter( 'authenticate', 'kklt_empty_login', 30, 3 );
