<?php
/**
 * Plugin Name: WM Life Dergi
 * Description: Kurumsal dergileri PDF flipbook olarak yükleyip listeleyen eklenti.
 * Version: 1.0.0
 * Author: Ahmer
 * Author URI: https://www.burakcaylak.com/
 * Text Domain: wm-life
 */

if ( ! defined('ABSPATH') ) exit;

define('WM_LIFE_VERSION', '1.0.0');
define('WM_LIFE_PATH', plugin_dir_path(__FILE__));
define('WM_LIFE_URL', plugin_dir_url(__FILE__));
define('WM_LIFE_FILE', __FILE__);
define('WM_LIFE_MENU_SLUG', 'wm-life');
define('WM_LIFE_DFLIP_PATH', WM_LIFE_PATH . 'vendor/dflip');
define('WM_LIFE_DFLIP_URL',  WM_LIFE_URL . 'vendor/dflip');

add_action('plugins_loaded', function () {
	load_plugin_textdomain(
		'wm-life',
		false,
		dirname(plugin_basename(__FILE__)) . '/languages'
	);
});

require_once WM_LIFE_PATH . 'includes/helpers.php';
require_once WM_LIFE_PATH . 'includes/cpt.php';
require_once WM_LIFE_PATH . 'includes/shortcodes.php';
require_once WM_LIFE_PATH . 'admin/menu.php';
require_once WM_LIFE_PATH . 'admin/metaboxes.php';
require_once WM_LIFE_PATH . 'admin/settings.php';

/**
 * Aktivasyon
 */
function wm_life_activate() {
	wm_life_register_post_type();
	flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'wm_life_activate');

/**
 * Deaktivasyon
 */
register_deactivation_hook(__FILE__, function() {
	flush_rewrite_rules();
});

/**
 * Frontend varlıkları
 */
add_action('wp_enqueue_scripts', 'wm_life_enqueue_front_assets');
function wm_life_enqueue_front_assets() {
	if ( ! wm_life_should_load_front() ) {
		return;
	}

	$version = WM_LIFE_VERSION;

	// DFlip kütüphanesi (varsa)
	wp_enqueue_style('dashicons');
	wp_enqueue_style('wm-life-frontend', WM_LIFE_URL . 'assets/css/frontend.css', array(), $version);
	wp_enqueue_script('wm-life-frontend', WM_LIFE_URL . 'assets/js/frontend.js', array('jquery'), $version, true);

	$dflip_exists = wm_life_is_dflip_available();
	if ( $dflip_exists ) {
		$dflip_base = WM_LIFE_DFLIP_URL . '/assets';
		$dflip_css  = $dflip_base . '/css/dflip.min.css';
		$dflip_js   = $dflip_base . '/js/dflip.min.js';

		wp_register_style('wm-life-dflip', $dflip_css, array(), $version);
		wp_register_script('wm-life-dflip', $dflip_js, array('jquery'), $version, true);

		wp_enqueue_style('wm-life-dflip');
		wp_enqueue_script('wm-life-dflip');

		// DFlip konumunu bildir (plugin aktif olmasa da asset yolu bilinsin)
		wp_add_inline_script('wm-life-dflip', 'window.dFlipLocation = "' . esc_js($dflip_base . '/') . '";', 'before');
	}

	$settings = wm_life_get_settings();
	wp_localize_script('wm-life-frontend', 'wmLifeSettings', array(
		'viewerHeight' => isset($settings['viewer_height']) ? $settings['viewer_height'] : '720',
		'useDflip'     => $dflip_exists,
		'texts' => array(
			'missingPdf' => __('PDF eklenmemiş.', 'wm-life'),
			'close'      => __('Kapat', 'wm-life'),
		),
	));
}

/**
 * Varlık yükleme koşulu
 */
function wm_life_should_load_front() {
	if ( is_admin() ) {
		return false;
	}

	global $post;
	if ( ! $post ) {
		return false;
	}

	$settings = wm_life_get_settings();
	$is_target_page = ! empty($settings['listing_page_id']) && intval($settings['listing_page_id']) === intval($post->ID);

	if ( has_shortcode($post->post_content, 'wm_life_magazines')
		|| has_shortcode($post->post_content, 'wm_life_flipbook')
		|| has_shortcode($post->post_content, 'wm_life_pdf_embed')
	) {
		return true;
	}

	if ( $is_target_page && ! has_shortcode($post->post_content, 'wm_life_disable_auto') ) {
		return true;
	}

	return false;
}

