<?php
if ( ! defined('ABSPATH') ) exit;

add_action('admin_init', 'wm_life_register_settings');
function wm_life_register_settings() {
	register_setting('wm_life_settings_group', 'wm_life_settings', 'wm_life_sanitize_settings');
}

function wm_life_sanitize_settings($input) {
	$output = array();

	$output['listing_page_id'] = isset($input['listing_page_id']) ? absint($input['listing_page_id']) : 0;
	$output['auto_inject']     = ! empty($input['auto_inject']) ? 1 : 0;

	$height = isset($input['viewer_height']) ? preg_replace('/[^0-9]/', '', $input['viewer_height']) : '720';
	if ( empty($height) ) {
		$height = '720';
	}
	$output['viewer_height'] = $height;

	return $output;
}

function wm_life_render_settings_page() {
	$settings    = wm_life_get_settings();
	$page_id     = $settings['listing_page_id'];
	$auto_inject = ! empty($settings['auto_inject']);
	$height      = $settings['viewer_height'];
	?>
	<div class="wrap wm-life-admin">
		<h1><?php esc_html_e('WM Life Ayarları', 'wm-life'); ?></h1>

		<form method="post" action="options.php" class="wm-life-settings-form">
			<?php settings_fields('wm_life_settings_group'); ?>

			<div class="wm-life-card">
				<h2><?php esc_html_e('Listeleme Sayfası', 'wm-life'); ?></h2>
				<p class="description">
					<?php esc_html_e('Dergi arşivinin otomatik olarak ekleneceği sayfayı seçin. Sayfa içeriğine farklı bir şey yazmak istiyorsanız [wm_life_magazines] shortcode\'unu kullanabilirsiniz.', 'wm-life'); ?>
				</p>
				<?php
				wp_dropdown_pages(array(
					'name'              => 'wm_life_settings[listing_page_id]',
					'selected'          => $page_id,
					'show_option_none'  => __('— Sayfa seçin —', 'wm-life'),
					'option_none_value' => 0,
					'class'             => 'wm-life-page-select',
				));
				?>
				<label class="wm-life-toggle">
					<input type="checkbox" name="wm_life_settings[auto_inject]" value="1" <?php checked($auto_inject, true); ?>>
					<span><?php esc_html_e('Sayfanın içeriğine dergi listesi otomatik eklensin', 'wm-life'); ?></span>
				</label>
			</div>

			<div class="wm-life-card">
				<h2><?php esc_html_e('Görünüm', 'wm-life'); ?></h2>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="wm-life-viewer-height"><?php esc_html_e('Flipbook yüksekliği', 'wm-life'); ?></label>
						</th>
						<td>
							<input type="number"
								   id="wm-life-viewer-height"
								   name="wm_life_settings[viewer_height]"
								   value="<?php echo esc_attr($height); ?>"
								   min="480"
								   max="1400"
								   class="small-text"> px
							<p class="description"><?php esc_html_e('Pop-up içinde flipbook yüksekliği. Sayfa yüksekliğine göre 720-960 px önerilir.', 'wm-life'); ?></p>
						</td>
					</tr>
				</table>
			</div>

			<?php submit_button(); ?>
		</form>

		<div class="wm-life-card wm-life-usage">
			<h2><?php esc_html_e('Kullanım', 'wm-life'); ?></h2>
			<ul class="wm-life-list">
				<li><code>[wm_life_magazines]</code> — <?php esc_html_e('Dergi arşivini listeler (yıllara göre gruplu).', 'wm-life'); ?></li>
				<li><code>[wm_life_flipbook id="123"]</code> — <?php esc_html_e('Tek bir dergiyi gösterir (PDF zorunlu).', 'wm-life'); ?></li>
				<li><?php esc_html_e('Ayarlar sayfasında seçtiğiniz sayfaya liste otomatik eklenir. Shortcode kullandıysanız otomatik ekleme yapılmaz.', 'wm-life'); ?></li>
			</ul>
			<?php if ( $page_id ): ?>
				<p class="description">
					<?php
					printf(
						'%s <a href="%s" target="_blank">%s</a>',
						esc_html__('Seçili sayfa:', 'wm-life'),
						esc_url(get_permalink($page_id)),
						esc_html(get_the_title($page_id))
					);
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

