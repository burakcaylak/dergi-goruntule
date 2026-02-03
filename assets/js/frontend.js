(function($) {
	'use strict';

	const archive = document.querySelector('.wm-life-archive');
	const modal = document.querySelector('.wm-life-modal');
	const viewer = modal ? modal.querySelector('.wm-life-viewer') : null;
	const fallback = modal ? modal.querySelector('.wm-life-fallback') : null;
	const canUseDflip = window.wmLifeSettings ? !!window.wmLifeSettings.useDflip : false;

	if (!archive || !modal || !viewer) {
		// Yalnızca embed kullanımı için DFlip parse et
		if (canUseDflip && window.DFLIP && window.DFLIP.parseBooks) {
			window.DFLIP.parseBooks();
		}
		return;
	}

	function closeModal() {
		modal.classList.remove('is-open');
		viewer.innerHTML = '';
		if (fallback) {
			fallback.innerHTML = '';
			fallback.classList.remove('show');
		}
	}

	function openFlipbook(card) {
		const pdf = card.dataset.pdf || '';
		const cover = card.dataset.cover || '';

		if (!pdf) {
			card.classList.add('wm-life-missing');
			return;
		}

		modal.classList.add('is-open');
		viewer.innerHTML = '';

		const height = window.wmLifeSettings ? window.wmLifeSettings.viewerHeight || '720' : '720';

		const book = document.createElement('div');
		book.className = '_df_book df-lite wm-life-book';
		book.setAttribute('data-source', pdf);
		book.setAttribute('data-height', height);
		if (cover) {
			book.setAttribute('data-thumb', cover);
		}

		viewer.appendChild(book);

		if (canUseDflip && window.DFLIP && window.DFLIP.parseBooks) {
			window.DFLIP.parseBooks();
		} else if (fallback) {
			fallback.innerHTML = '<iframe src="' + pdf + '" title="PDF"></iframe>';
			fallback.classList.add('show');
		}
	}

	archive.addEventListener('click', function(e) {
		const card = e.target.closest('.wm-life-card');
		if (!card) return;
		e.preventDefault();
		openFlipbook(card);
	});

	modal.addEventListener('click', function(e) {
		if (e.target.classList.contains('wm-life-modal') || e.target.classList.contains('wm-life-close')) {
			closeModal();
		}
	});

	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') {
			closeModal();
		}
	});

	// Sayfa yüklenirken mevcut kitapları parse et (embed için de)
	if (canUseDflip && window.DFLIP && window.DFLIP.parseBooks) {
		window.DFLIP.parseBooks();
	}
})(jQuery);

