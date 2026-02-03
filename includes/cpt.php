<?php
if ( ! defined('ABSPATH') ) exit;

add_action('init', 'wm_life_register_post_type');
function wm_life_register_post_type() {
	$labels = array(
		'name'               => __('Dergiler', 'wm-life'),
		'singular_name'      => __('Dergi', 'wm-life'),
		'menu_name'          => __('WM Life', 'wm-life'),
		'add_new'            => __('Yeni Dergi', 'wm-life'),
		'add_new_item'       => __('Yeni Dergi Ekle', 'wm-life'),
		'edit_item'          => __('Dergiyi Düzenle', 'wm-life'),
		'new_item'           => __('Yeni Dergi', 'wm-life'),
		'view_item'          => __('Dergiyi Görüntüle', 'wm-life'),
		'search_items'       => __('Dergi Ara', 'wm-life'),
		'not_found'          => __('Dergi bulunamadı', 'wm-life'),
		'not_found_in_trash' => __('Çöpte dergi bulunamadı', 'wm-life'),
		'all_items'          => __('Tüm Dergiler', 'wm-life'),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => WM_LIFE_MENU_SLUG,
		'show_in_rest'       => true,
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-book-alt',
		'supports'           => array('title', 'thumbnail'),
		'rewrite'            => array('slug' => 'wm-life-dergi'),
	);

	register_post_type('wm_life_magazine', $args);
}

// Liste kolonları
add_filter('manage_wm_life_magazine_posts_columns', function($columns) {
	$columns['wm_life_year'] = __('Yıl', 'wm-life');
	$columns['wm_life_pdf']  = __('PDF', 'wm-life');
	return $columns;
});

add_action('manage_wm_life_magazine_posts_custom_column', function($column, $post_id) {
	if ( $column === 'wm_life_year' ) {
		echo esc_html(wm_life_get_year($post_id));
		return;
	}

	if ( $column === 'wm_life_pdf' ) {
		$pdf = wm_life_get_pdf_url($post_id);
		if ( $pdf ) {
			printf(
				'<a href="%s" target="_blank" rel="noopener noreferrer" class="wm-life-pdf-link">%s</a>',
				esc_url($pdf),
				esc_html__('Göster', 'wm-life')
			);
		} else {
			echo '<span class="dashicons dashicons-warning" title="' . esc_attr__('PDF ekleyin', 'wm-life') . '"></span>';
		}
	}
}, 10, 2);

// Sıralanabilir kolonlar
add_filter('manage_edit-wm_life_magazine_sortable_columns', function($columns) {
	$columns['wm_life_year'] = 'wm_life_year';
	return $columns;
});

add_action('pre_get_posts', function($query) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->get('post_type') !== 'wm_life_magazine' ) {
		return;
	}

	if ( $query->get('orderby') === 'wm_life_year' ) {
		$query->set('meta_key', '_wm_life_year');
		$query->set('orderby', 'meta_value_num');
	}
});

