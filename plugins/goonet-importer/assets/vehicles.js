(function () {
	'use strict';

	// Car page photo slider + thumbnails.
	document.querySelectorAll('.tgi-gallery').forEach(function (g) {
		var slides = g.querySelectorAll('.tgi-slide');
		var thumbs = g.querySelectorAll('.tgi-thumb');
		var counter = g.querySelector('.tgi-counter b');
		var i = 0;
		function show(n) {
			if (!slides.length) return;
			i = (n + slides.length) % slides.length;
			slides.forEach(function (s, k) { s.classList.toggle('is-active', k === i); });
			thumbs.forEach(function (t, k) { t.classList.toggle('is-active', k === i); });
			if (counter) counter.textContent = i + 1;
		}
		var prev = g.querySelector('.tgi-prev');
		var next = g.querySelector('.tgi-next');
		if (prev) prev.addEventListener('click', function () { show(i - 1); });
		if (next) next.addEventListener('click', function () { show(i + 1); });
		thumbs.forEach(function (t) {
			t.addEventListener('click', function () {
				show(parseInt(t.getAttribute('data-index'), 10));
				g.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') show(i - 1);
			if (e.key === 'ArrowRight') show(i + 1);
		});
	});

	// Search box inside a filter list (e.g. Make).
	document.querySelectorAll('.tgi-facet-search').forEach(function (input) {
		input.addEventListener('input', function () {
			var q = input.value.toLowerCase();
			input.parentNode.querySelectorAll('li').forEach(function (li) {
				li.style.display = li.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
			});
		});
	});

	// Mobile header menu.
	document.querySelectorAll('.tgi-burger').forEach(function (b) {
		b.addEventListener('click', function () { b.closest('.tgi-site-header').classList.toggle('is-open'); });
	});

	// Mobile filters toggle.
	document.querySelectorAll('.tgi-filters-toggle').forEach(function (b) {
		b.addEventListener('click', function () { b.closest('.tgi-sidebar').classList.toggle('is-open'); });
	});
})();
