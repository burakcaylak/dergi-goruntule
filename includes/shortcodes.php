<?php
if ( ! defined('ABSPATH') ) exit;

add_shortcode('wm_life_magazines', 'wm_life_shortcode_magazines');
function wm_life_shortcode_magazines($atts = array()) {
	$atts = shortcode_atts(array(
		'year'  => '',
		'limit' => -1,
	), $atts);

	$args = array(
		'post_type'      => 'wm_life_magazine',
		'post_status'    => 'publish',
		'posts_per_page' => intval($atts['limit']) > 0 ? intval($atts['limit']) : -1,
		'meta_key'       => '_wm_life_year',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'meta_query'     => array(
			'relation' => 'OR',
			array(
				'key'     => '_wm_life_is_embed_only',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => '_wm_life_is_embed_only',
				'value'   => '0',
				'compare' => '=',
				'type'    => 'NUMERIC',
			),
		),
	);

	if ( ! empty($atts['year']) ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_wm_life_year',
				'value' => absint($atts['year']),
			),
		);
	}

	$magazines = get_posts($args);
	$grouped   = array();

	foreach ( $magazines as $magazine ) {
		$year = wm_life_get_year($magazine->ID);
		if ( ! $year ) {
			$year = (int) get_post_time('Y', false, $magazine);
		}
		if ( ! isset($grouped[$year]) ) {
			$grouped[$year] = array();
		}
		$grouped[$year][] = $magazine;
	}

	krsort($grouped, SORT_NUMERIC);

	$grouped_magazines = $grouped;
	$settings          = wm_life_get_settings();
	$viewer_height     = $settings['viewer_height'];
	$use_dflip         = wm_life_is_dflip_available();

	ob_start();
	include WM_LIFE_PATH . 'templates/magazine-list.php';
	return ob_get_clean();
}

add_shortcode('wm_life_flipbook', 'wm_life_shortcode_flipbook');
function wm_life_shortcode_flipbook($atts = array()) {
	$atts = shortcode_atts(array(
		'id' => 0,
	), $atts);

	$post_id = absint($atts['id']);
	if ( ! $post_id ) {
		return '';
	}

	$pdf = wm_life_get_pdf_url($post_id);
	if ( ! $pdf ) {
		return '<p>' . esc_html__('Bu dergi için PDF eklenmemiş.', 'wm-life') . '</p>';
	}

	$settings      = wm_life_get_settings();
	$viewer_height = $settings['viewer_height'];
	$cover         = wm_life_get_cover_url($post_id, 'large');
	$embed_only    = wm_life_is_embed_only($post_id);

	// Embed-only olanlar listede görünmesin ama flipbook shortcode'unda çalışsın.

	ob_start();
	?>
	<div class="wm-life-single" data-pdf="<?php echo esc_attr($pdf); ?>" data-cover="<?php echo esc_attr($cover); ?>">
		<div class="_df_book df-lite wm-life-embed"
			 data-source="<?php echo esc_attr($pdf); ?>"
			 <?php if ( $cover ): ?>data-thumb="<?php echo esc_attr($cover); ?>"<?php endif; ?>
			 data-height="<?php echo esc_attr($viewer_height); ?>"></div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Genel PDF embed (listeye eklenmez)
 * Kullanım: [wm_life_pdf_embed src="https://...pdf" cover="optional" height="800"]
 */
add_shortcode('wm_life_pdf_embed', 'wm_life_shortcode_pdf_embed');
function wm_life_shortcode_pdf_embed($atts = array()) {
	$atts = shortcode_atts(array(
		'src'    => '',
		'cover'  => '',
		'height' => '',
	), $atts);

	$pdf = esc_url_raw($atts['src']);
	if ( empty($pdf) ) {
		return '';
	}

	$settings      = wm_life_get_settings();
	$viewer_height = ! empty($atts['height']) ? preg_replace('/[^0-9]/', '', $atts['height']) : $settings['viewer_height'];
	$cover         = esc_url_raw($atts['cover']);
	$use_dflip     = wm_life_is_dflip_available();

	ob_start();
	?>
	<div class="wm-life-embed-block">
		<?php if ( $use_dflip ): ?>
			<div class="_df_book df-lite wm-life-embed"
				 data-source="<?php echo esc_attr($pdf); ?>"
				 data-height="<?php echo esc_attr($viewer_height); ?>"
				 <?php if ( $cover ): ?>data-thumb="<?php echo esc_attr($cover); ?>"<?php endif; ?>></div>
		<?php else: ?>
			<div class="wm-life-fallback wm-life-fallback-inline show" style="height: <?php echo esc_attr($viewer_height); ?>px;">
				<iframe src="<?php echo esc_url($pdf); ?>" title="PDF"></iframe>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

// Seçili sayfada otomatik shortcode ekle
add_filter('the_content', 'wm_life_auto_inject_listing');
function wm_life_auto_inject_listing($content) {
	if ( is_admin() ) {
		return $content;
	}

	if ( ! is_singular() ) {
		return $content;
	}

	global $post;
	if ( ! $post ) {
		return $content;
	}

	$settings = wm_life_get_settings();

	if ( empty($settings['auto_inject']) ) {
		return $content;
	}

	if ( intval($settings['listing_page_id']) !== intval($post->ID) ) {
		return $content;
	}

	if ( has_shortcode($content, 'wm_life_magazines') ) {
		return $content;
	}

	return $content . do_shortcode('[wm_life_magazines]');
}

