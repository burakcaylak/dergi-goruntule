<?php
if ( ! defined('ABSPATH') ) exit;
?>
<div class="wm-life-archive" style="--wm-life-viewer-height: <?php echo esc_attr($viewer_height); ?>px;">
	<?php if ( empty($grouped_magazines) ): ?>
		<div class="wm-life-empty">
			<?php esc_html_e('Henüz dergi eklenmedi.', 'wm-life'); ?>
		</div>
	<?php else: ?>
		<?php foreach ( $grouped_magazines as $year => $items ): ?>
			<section class="wm-life-year">
				<div class="wm-life-year-head">
					<div class="wm-life-year-bar"></div>
					<div class="wm-life-year-texts">
						<p class="wm-life-year-label"><?php esc_html_e('Yayın Yılı', 'wm-life'); ?></p>
						<h3 class="wm-life-year-title"><?php echo esc_html($year); ?></h3>
					</div>
					<span class="wm-life-year-pill">
						<?php
						$count = count($items);
						printf(
							/* translators: %d: magazine count */
							_n('%d dergi', '%d dergi', $count, 'wm-life'),
							$count
						);
						?>
					</span>
				</div>

				<div class="wm-life-grid">
					<?php foreach ( $items as $magazine ): ?>
						<?php
						$pdf   = wm_life_get_pdf_url($magazine->ID);
						$cover = wm_life_get_cover_url($magazine->ID, 'large');
						$title = get_the_title($magazine);
						?>
						<article class="wm-life-card <?php echo $pdf ? '' : 'wm-life-card-disabled'; ?>"
							data-pdf="<?php echo esc_attr($pdf); ?>"
							data-cover="<?php echo esc_attr($cover); ?>"
							data-title="<?php echo esc_attr($title); ?>">
							<div class="wm-life-cover <?php echo $cover ? 'has-image' : ''; ?>"
								<?php if ( $cover ): ?>
									style="--wm-life-cover-url: url('<?php echo esc_url($cover); ?>')"
								<?php endif; ?>>
								<span class="wm-life-cover-badge"><?php echo esc_html($year); ?></span>
								<span class="wm-life-open"><?php esc_html_e('Flipbooku Aç', 'wm-life'); ?></span>
							</div>
							<div class="wm-life-meta">
								<p class="wm-life-card-title"><?php echo esc_html($title); ?></p>
								<?php if ( ! $pdf ): ?>
									<p class="wm-life-card-year wm-life-card-warning">
										<?php esc_html_e('PDF eklenmemiş', 'wm-life'); ?>
									</p>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
	<?php endif; ?>
</div>

<div class="wm-life-modal" aria-hidden="true">
	<div class="wm-life-modal-inner">
		<button type="button" class="wm-life-close" aria-label="<?php esc_attr_e('Kapat', 'wm-life'); ?>">✕</button>
		<div class="wm-life-viewer"></div>
		<div class="wm-life-fallback"></div>
	</div>
</div>

