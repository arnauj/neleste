/* Neleste: menú móvil accesible y cabecera compacta al hacer scroll. */
(function () {
	'use strict';
	var header = document.getElementById('header');
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');

	function setOpen(open) {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.documentElement.classList.toggle('nav-open', open);
	}

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) setOpen(false);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
				setOpen(false);
				toggle.focus();
			}
		});
		window.matchMedia('(min-width: 860px)').addEventListener('change', function (mq) {
			if (mq.matches) setOpen(false);
		});
	}

	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}
})();

/* Aparición suave de los bloques de los artículos al hacer scroll. */
(function () {
	'use strict';
	var els = document.querySelectorAll('.nl-tldr, .nl-stats, .nl-callout, .nl-timeline, .nl-compare');
	if (!els.length || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
		});
	}, { rootMargin: '0px 0px -10% 0px' });
	els.forEach(function (el) {
		if (el.getBoundingClientRect().top > window.innerHeight) { el.classList.add('nl-reveal'); io.observe(el); }
	});
})();
