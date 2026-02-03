<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * Ayarları tek noktadan çek
 */
function wm_life_get_settings() {
	$defaults = array(
		'listing_page_id' => 0,
		'auto_inject'     => 1,
		'viewer_height'   => '720',
	);

	$options = get_option('wm_life_settings', array());
	if ( ! is_array($options) ) {
		$options = array();
	}

	$options = wp_parse_args($options, $defaults);
	$options['listing_page_id'] = intval($options['listing_page_id']);
	$options['auto_inject']     = ! empty($options['auto_inject']) ? 1 : 0;
	$options['viewer_height']   = preg_replace('/[^0-9]/', '', (string) $options['viewer_height']);

	if ( empty($options['viewer_height']) ) {
		$options['viewer_height'] = '720';
	}

	return $options;
}

function wm_life_get_listing_page_id() {
	$settings = wm_life_get_settings();
	return intval($settings['listing_page_id']);
}

function wm_life_get_pdf_id($post_id) {
	return intval(get_post_meta($post_id, '_wm_life_pdf_id', true));
}

function wm_life_get_pdf_url($post_id) {
	$pdf_id = wm_life_get_pdf_id($post_id);
	if ( $pdf_id ) {
		$url = wp_get_attachment_url($pdf_id);
		if ( $url ) {
			return $url;
		}
	}

	$url_meta = get_post_meta($post_id, '_wm_life_pdf_url', true);
	return $url_meta ? esc_url_raw($url_meta) : '';
}

function wm_life_get_cover_id($post_id) {
	return intval(get_post_meta($post_id, '_wm_life_cover_id', true));
}

function wm_life_get_cover_url($post_id, $size = 'large') {
	$cover_id = wm_life_get_cover_id($post_id);
	if ( $cover_id ) {
		$image = wp_get_attachment_image_url($cover_id, $size);
		if ( $image ) {
			return $image;
		}
	}

	$cover_url = get_post_meta($post_id, '_wm_life_cover_url', true);
	if ( $cover_url ) {
		return esc_url_raw($cover_url);
	}

	$thumb = get_the_post_thumbnail_url($post_id, $size);
	return $thumb ? $thumb : '';
}

function wm_life_get_year($post_id) {
	$year = get_post_meta($post_id, '_wm_life_year', true);
	if ( ! $year ) {
		$year = get_post_time('Y', false, $post_id);
	}
	return absint($year);
}

function wm_life_is_dflip_available() {
	$js_path = WM_LIFE_DFLIP_PATH . '/assets/js/dflip.min.js';
	return file_exists($js_path);
}

function wm_life_is_embed_only($post_id) {
	return get_post_meta($post_id, '_wm_life_is_embed_only', true) ? true : false;
}

