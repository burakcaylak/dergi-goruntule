(function($) {
	'use strict';

	function openMedia(type) {
		const frame = wp.media({
			title: type === 'pdf' ? 'PDF seç' : 'Görsel seç',
			button: { text: 'Seç' },
			library: { type: type === 'pdf' ? 'application/pdf' : 'image' },
			multiple: false
		});

		frame.on('select', function() {
			const attachment = frame.state().get('selection').first().toJSON();

			if (type === 'pdf') {
				$('#wm-life-pdf-id').val(attachment.id);
				$('#wm-life-pdf-url').val(attachment.url);
			} else {
				$('#wm-life-cover-id').val(attachment.id);
				$('#wm-life-cover-url').val(attachment.url);
				$('.wm-life-cover-preview').html('<img src="' + attachment.url + '" alt="Kapak">');
			}
		});

		frame.open();
	}

	function updateEmbedVisibility() {
		const isEmbed = $('#wm-life-embed-toggle').is(':checked');
		const block = $('.wm-life-embed-codes');
		if (isEmbed) {
			block.show();
			updateEmbedCodes();
		} else {
			block.hide();
		}
	}

	function updateEmbedCodes() {
		const id = $('#post_ID').val() || '';
		const pdfUrl = $('#wm-life-pdf-url').val() || '';
		$('.wm-life-embed-flip').val(id ? `[wm_life_flipbook id="${id}"]` : '');
		if (pdfUrl) {
			$('.wm-life-embed-pdf').val(`[wm_life_pdf_embed src="${pdfUrl}"]`);
		} else {
			$('.wm-life-embed-pdf').val('');
		}
	}

	$(document).ready(function() {
		$('.wm-life-select').on('click', function(e) {
			e.preventDefault();
			const type = $(this).data('type');
			openMedia(type);
		});

		$('.wm-life-clear').on('click', function(e) {
			e.preventDefault();
			const target = $(this).data('target');
			if (target === 'pdf') {
				$('#wm-life-pdf-id').val('');
				$('#wm-life-pdf-url').val('');
			} else {
				$('#wm-life-cover-id').val('');
				$('#wm-life-cover-url').val('');
				$('.wm-life-cover-preview').html('<span class=\"wm-life-placeholder\">Kapak ekleyin</span>');
			}

			updateEmbedCodes();
		});

		$('#wm-life-pdf-url').on('input', updateEmbedCodes);

		// Embed görünürlüğü
		$('input[name="wm_life_is_embed_only"]').attr('id', 'wm-life-embed-toggle');
		$('#wm-life-embed-toggle').on('change', updateEmbedVisibility);
		updateEmbedVisibility();
	});
})(jQuery);

