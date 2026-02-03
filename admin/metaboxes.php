<?php
if ( ! defined('ABSPATH') ) exit;

add_action('add_meta_boxes', 'wm_life_add_metaboxes');
function wm_life_add_metaboxes() {
	add_meta_box(
		'wm-life-meta',
		__('Dergi Bilgileri', 'wm-life'),
		'wm_life_render_metabox',
		'wm_life_magazine',
		'normal',
		'high'
	);
}

function wm_life_render_metabox($post) {
	$pdf_id    = wm_life_get_pdf_id($post->ID);
	$pdf_url   = wm_life_get_pdf_url($post->ID);
	$cover_id  = wm_life_get_cover_id($post->ID);
	$cover_url = wm_life_get_cover_url($post->ID, 'medium');
	$year      = wm_life_get_year($post->ID);
	$is_embed  = wm_life_is_embed_only($post->ID);
	$post_id   = intval($post->ID);

	wp_nonce_field('wm_life_save_meta', 'wm_life_nonce');
	?>
	<div class="wm-life-meta">
		<div class="wm-life-field">
			<label for="wm-life-pdf"><?php esc_html_e('PDF Dosyası', 'wm-life'); ?></label>
			<p class="description"><?php esc_html_e('Flipbook için PDF yükleyin. Yalnızca PDF desteklenir.', 'wm-life'); ?></p>
			<div class="wm-life-upload">
				<input type="hidden" id="wm-life-pdf-id" name="wm_life_pdf_id" value="<?php echo esc_attr($pdf_id); ?>">
				<input type="url" id="wm-life-pdf-url" name="wm_life_pdf_url" value="<?php echo esc_attr($pdf_url); ?>" placeholder="<?php esc_attr_e('PDF URL (opsiyonel)', 'wm-life'); ?>" class="regular-text">
				<div class="wm-life-upload-actions">
					<button type="button" class="button wm-life-select" data-type="pdf"><?php esc_html_e('PDF Seç', 'wm-life'); ?></button>
					<button type="button" class="button-link-delete wm-life-clear" data-target="pdf"><?php esc_html_e('Temizle', 'wm-life'); ?></button>
					<?php if ( $pdf_url ): ?>
						<a class="button button-small" href="<?php echo esc_url($pdf_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Önizle', 'wm-life'); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="wm-life-field">
			<label for="wm-life-cover"><?php esc_html_e('Kapak Görseli', 'wm-life'); ?></label>
			<p class="description"><?php esc_html_e('Listelemede kullanılacak kapak. Kare dikey format önerilir.', 'wm-life'); ?></p>
			<div class="wm-life-cover">
				<div class="wm-life-cover-preview">
					<?php if ( $cover_url ): ?>
						<img src="<?php echo esc_url($cover_url); ?>" alt="<?php esc_attr_e('Kapak', 'wm-life'); ?>">
					<?php else: ?>
						<span class="wm-life-placeholder"><?php esc_html_e('Kapak ekleyin', 'wm-life'); ?></span>
					<?php endif; ?>
				</div>
				<div class="wm-life-cover-actions">
					<input type="hidden" id="wm-life-cover-id" name="wm_life_cover_id" value="<?php echo esc_attr($cover_id); ?>">
					<input type="url" id="wm-life-cover-url" name="wm_life_cover_url" value="<?php echo esc_attr($cover_url); ?>" placeholder="<?php esc_attr_e('Kapak URL (opsiyonel)', 'wm-life'); ?>" class="regular-text">
					<div class="wm-life-upload-actions">
						<button type="button" class="button wm-life-select" data-type="image"><?php esc_html_e('Kapak Seç', 'wm-life'); ?></button>
						<button type="button" class="button-link-delete wm-life-clear" data-target="cover"><?php esc_html_e('Temizle', 'wm-life'); ?></button>
					</div>
				</div>
			</div>
		</div>

		<div class="wm-life-field wm-life-inline">
			<label for="wm-life-year"><?php esc_html_e('Yıl', 'wm-life'); ?></label>
			<input type="number" min="2000" max="2100" name="wm_life_year" id="wm-life-year" value="<?php echo esc_attr($year); ?>" class="small-text">
			<p class="description"><?php esc_html_e('Listeleme için yayın yılı.', 'wm-life'); ?></p>
		</div>

		<div class="wm-life-field wm-life-inline">
			<label><?php esc_html_e('Görünürlük', 'wm-life'); ?></label>
			<label class="button button-secondary">
				<input type="checkbox" name="wm_life_is_embed_only" value="1" <?php checked($is_embed, true); ?> style="margin-right:6px;">
				<?php esc_html_e('Dergi Değil (sadece embed kullan, listede gösterme)', 'wm-life'); ?>
			</label>
			<p class="description">
				<?php esc_html_e('Embed için: [wm_life_flipbook id="..."] veya [wm_life_pdf_embed src="..."].', 'wm-life'); ?>
			</p>
		</div>

		<div class="wm-life-field wm-life-embed-codes" <?php if ( ! $is_embed ) echo 'style="display:none"'; ?>>
			<label><?php esc_html_e('Embed Kodları (otomatik)', 'wm-life'); ?></label>
			<div class="wm-life-embed-row">
				<span class="dashicons dashicons-book-alt"></span>
				<input type="text" class="regular-text wm-life-embed-input wm-life-embed-flip" readonly
					value="<?php echo $post_id ? esc_attr('[wm_life_flipbook id="' . $post_id . '"]') : ''; ?>">
			</div>
			<div class="wm-life-embed-row">
				<span class="dashicons dashicons-media-default"></span>
				<input type="text" class="regular-text wm-life-embed-input wm-life-embed-pdf" readonly
					value="<?php echo $post_id && $pdf_url ? esc_attr('[wm_life_pdf_embed src="' . $pdf_url . '"]') : ''; ?>"
					placeholder="<?php esc_attr_e('PDF ekleyince otomatik oluşur', 'wm-life'); ?>">
			</div>
			<p class="description"><?php esc_html_e('Kopyalayıp sayfaya yapıştırın. PDF boşsa önce kaydedip PDF ekleyin.', 'wm-life'); ?></p>
		</div>
	</div>
	<?php
}

add_action('save_post_wm_life_magazine', 'wm_life_save_meta');
function wm_life_save_meta($post_id) {
	if ( ! isset($_POST['wm_life_nonce']) || ! wp_verify_nonce($_POST['wm_life_nonce'], 'wm_life_save_meta') ) {
		return;
	}
	if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can('edit_post', $post_id) ) {
		return;
	}

	$pdf_id = isset($_POST['wm_life_pdf_id']) ? absint($_POST['wm_life_pdf_id']) : 0;
	$pdf_url = isset($_POST['wm_life_pdf_url']) ? esc_url_raw($_POST['wm_life_pdf_url']) : '';

	if ( $pdf_id ) {
		$mime = get_post_mime_type($pdf_id);
		if ( strpos($mime, 'pdf') === false ) {
			$pdf_id  = 0;
			$pdf_url = '';
		}
	}

	$cover_id = isset($_POST['wm_life_cover_id']) ? absint($_POST['wm_life_cover_id']) : 0;
	$cover_url = isset($_POST['wm_life_cover_url']) ? esc_url_raw($_POST['wm_life_cover_url']) : '';

	if ( $cover_id ) {
		$mime = get_post_mime_type($cover_id);
		if ( strpos($mime, 'image') === false ) {
			$cover_id  = 0;
			$cover_url = '';
		}
	}

	$year = isset($_POST['wm_life_year']) ? absint($_POST['wm_life_year']) : 0;
	if ( ! $year ) {
		$year = (int) current_time('Y');
	}

	$is_embed_only = ! empty($_POST['wm_life_is_embed_only']) ? 1 : 0;

	update_post_meta($post_id, '_wm_life_pdf_id', $pdf_id);
	update_post_meta($post_id, '_wm_life_pdf_url', $pdf_url);
	update_post_meta($post_id, '_wm_life_cover_id', $cover_id);
	update_post_meta($post_id, '_wm_life_cover_url', $cover_url);
	update_post_meta($post_id, '_wm_life_year', $year);
	update_post_meta($post_id, '_wm_life_is_embed_only', $is_embed_only);
}

add_action('admin_enqueue_scripts', 'wm_life_admin_assets');
function wm_life_admin_assets($hook_suffix) {
	if ( ! function_exists('get_current_screen') ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$is_post_screen    = $screen->post_type === 'wm_life_magazine';
	$is_settings_screen = $hook_suffix === WM_LIFE_MENU_SLUG . '_page_wm-life-settings';

	if ( ! $is_post_screen && ! $is_settings_screen ) {
		return;
	}

	wp_enqueue_style('wm-life-admin', WM_LIFE_URL . 'assets/css/admin.css', array(), WM_LIFE_VERSION);
	wp_enqueue_script('wm-life-admin', WM_LIFE_URL . 'assets/js/admin.js', array('jquery'), WM_LIFE_VERSION, true);
	wp_enqueue_media();
}

