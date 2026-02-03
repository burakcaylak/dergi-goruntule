<?php
if ( ! defined('ABSPATH') ) exit;

add_action('admin_menu', 'wm_life_admin_menu');
function wm_life_admin_menu() {
	add_menu_page(
		__('WM Life', 'wm-life'),
		__('WM Life', 'wm-life'),
		'manage_options',
		WM_LIFE_MENU_SLUG,
		'wm_life_admin_redirect',
		'dashicons-book-alt',
		26
	);

	add_submenu_page(
		WM_LIFE_MENU_SLUG,
		__('Dergiler', 'wm-life'),
		__('Dergiler', 'wm-life'),
		'manage_options',
		'edit.php?post_type=wm_life_magazine'
	);

	add_submenu_page(
		WM_LIFE_MENU_SLUG,
		__('Yeni Ekle', 'wm-life'),
		__('Yeni Ekle', 'wm-life'),
		'manage_options',
		'post-new.php?post_type=wm_life_magazine'
	);

	add_submenu_page(
		WM_LIFE_MENU_SLUG,
		__('Ayarlar', 'wm-life'),
		__('Ayarlar', 'wm-life'),
		'manage_options',
		'wm-life-settings',
		'wm_life_render_settings_page'
	);
}

function wm_life_admin_redirect() {
	wp_safe_redirect(admin_url('edit.php?post_type=wm_life_magazine'));
	exit;
}

// Menü sırasını Başlangıç (index.php) sonrası olacak şekilde ayarla
add_filter('custom_menu_order', '__return_true', 999);
add_filter('menu_order', function($menu) {
	if ( ! is_array($menu) ) return $menu;
	if ( ! in_array(WM_LIFE_MENU_SLUG, $menu, true) ) return $menu;

	$menu = array_values(array_diff($menu, array(WM_LIFE_MENU_SLUG)));
	$dashboard_index = array_search('index.php', $menu, true);
	$insert_at = $dashboard_index !== false ? $dashboard_index + 1 : 0;
	array_splice($menu, $insert_at, 0, array(WM_LIFE_MENU_SLUG));
	return $menu;
}, 999);

