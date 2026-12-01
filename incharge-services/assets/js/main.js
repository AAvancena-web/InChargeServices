/**
 * In Charge Services theme interactions.
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var body = doc.body;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Header state + scroll progress + to top ------------------------------ */
	var header = doc.getElementById('site-header');
	var toTop = doc.querySelector('[data-to-top]');
	var ticking = false;

	function onScroll() {
		var y = window.pageYOffset || root.scrollTop;
		var max = root.scrollHeight - window.innerHeight;
		var p = max > 0 ? Math.min(1, y / max) : 0;
		if (header) {
			header.classList.toggle('is-scrolled', y > 20);
			header.style.setProperty('--progress', p.toFixed(4));
		}
		if (toTop) {
			toTop.classList.toggle('is-visible', y > 600);
			toTop.style.setProperty('--progress', p.toFixed(4));
		}
		parallax();
		timeline();
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) {
			window.requestAnimationFrame(onScroll);
			ticking = true;
		}
	}, { passive: true });
	window.addEventListener('resize', onScroll);

	if (toTop) {
		toTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	}

	/* Keep the scroll to top button above a reCAPTCHA badge ----------------- */
	function checkRecaptcha() {
		var badge = doc.querySelector('.grecaptcha-badge');
		var visible = badge && badge.offsetParent !== null && getComputedStyle(badge).visibility !== 'hidden';
		body.classList.toggle('has-recaptcha', !!visible);
		return !!badge;
	}
	if (!checkRecaptcha()) {
		var tries = 0;
		var rcTimer = setInterval(function () {
			tries++;
			if (checkRecaptcha() || tries > 20) {
				clearInterval(rcTimer);
			}
		}, 750);
	}

	/* Mobile navigation ---------------------------------------------------- */
	var nav = doc.getElementById('primary-nav');
	var toggle = doc.querySelector('[data-nav-toggle]');
	var overlay = doc.querySelector('.nav-overlay');
	var lastFocus = null;

	function openNav() {
		lastFocus = doc.activeElement;
		nav.classList.add('is-open');
		body.classList.add('nav-is-open');
		toggle.setAttribute('aria-expanded', 'true');
		overlay.hidden = false;
		requestAnimationFrame(function () { overlay.classList.add('is-visible'); });
		body.style.overflow = 'hidden';
		var first = nav.querySelector('a, button');
		if (first) { first.focus({ preventScroll: true }); }
	}
	function closeNav() {
		nav.classList.remove('is-open');
		body.classList.remove('nav-is-open');
		toggle.setAttribute('aria-expanded', 'false');
		overlay.classList.remove('is-visible');
		body.style.overflow = '';
		setTimeout(function () { overlay.hidden = true; }, 350);
		if (lastFocus) { lastFocus.focus({ preventScroll: true }); }
	}
	if (nav && toggle && overlay) {
		toggle.addEventListener('click', function () {
			nav.classList.contains('is-open') ? closeNav() : openNav();
		});
		doc.querySelectorAll('[data-nav-close]').forEach(function (el) {
			el.addEventListener('click', closeNav);
		});
		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) { closeNav(); }
		});

		// Sub menu toggles for touch / mobile.
		nav.querySelectorAll('.menu-item-has-children').forEach(function (li, i) {
			var sub = li.querySelector('.sub-menu');
			if (!sub) { return; }
			var id = 'sub-menu-' + i;
			sub.id = id;
			var btn = doc.createElement('button');
			btn.type = 'button';
			btn.className = 'submenu-toggle';
			btn.setAttribute('aria-expanded', 'false');
			btn.setAttribute('aria-controls', id);
			btn.setAttribute('aria-label', 'Show sub menu');
			btn.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
			li.insertBefore(btn, sub);
			btn.addEventListener('click', function () {
				var open = li.classList.toggle('is-sub-open');
				btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		});

		// Close drawer when an in-page link is used.
		nav.querySelectorAll('a[href*="#"]').forEach(function (a) {
			a.addEventListener('click', function () { if (nav.classList.contains('is-open')) { closeNav(); } });
		});

		window.matchMedia('(min-width: 1141px)').addEventListener('change', function (mq) {
			if (mq.matches && nav.classList.contains('is-open')) { closeNav(); }
		});
	}

	/* Scroll reveal --------------------------------------------------------- */
	var revealEls = doc.querySelectorAll('[data-reveal], [data-steps]');
	if ('IntersectionObserver' in window && !reduceMotion) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					io.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
		revealEls.forEach(function (el) { io.observe(el); });
	} else {
		revealEls.forEach(function (el) { el.classList.add('is-in'); });
	}

	/* Parallax image -------------------------------------------------------- */
	var parallaxEls = reduceMotion ? [] : Array.prototype.slice.call(doc.querySelectorAll('[data-parallax]'));
	function parallax() {
		parallaxEls.forEach(function (img) {
			var rect = img.parentElement.getBoundingClientRect();
			if (rect.bottom < 0 || rect.top > window.innerHeight) { return; }
			var center = rect.top + rect.height / 2 - window.innerHeight / 2;
			var offset = Math.max(-1, Math.min(1, center / window.innerHeight)) * -28 - 24;
			img.style.setProperty('--py', offset.toFixed(1) + 'px');
		});
	}

	/* Services strip: expand the hovered or focused panel ------------------ */
	doc.querySelectorAll('.strip').forEach(function (strip) {
		var items = strip.querySelectorAll('.strip__item');
		function activate(item) {
			items.forEach(function (i) { i.classList.toggle('is-active', i === item); });
		}
		items.forEach(function (item) {
			item.addEventListener('mouseenter', function () { activate(item); });
			item.addEventListener('focus', function () { activate(item); });
		});
	});

	/* Count up numbers when they come into view ---------------------------- */
	var counters = doc.querySelectorAll('[data-count]');
	if ('IntersectionObserver' in window && !reduceMotion) {
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) { return; }
				cio.unobserve(e.target);
				var end = parseInt(e.target.getAttribute('data-count'), 10) || 0;
				var start = null;
				function step(ts) {
					if (!start) { start = ts; }
					var p = Math.min(1, (ts - start) / 1200);
					e.target.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
					if (p < 1) { requestAnimationFrame(step); }
				}
				e.target.textContent = '0';
				requestAnimationFrame(step);
			});
		}, { threshold: 0.6 });
		counters.forEach(function (c) { cio.observe(c); });
	}

	/* Vertical timeline progress ------------------------------------------- */
	var vtl = doc.querySelector('[data-vtl]');
	var vtlItems = vtl ? vtl.querySelectorAll('li') : [];
	function timeline() {
		if (!vtl) { return; }
		var r = vtl.getBoundingClientRect();
		var mid = window.innerHeight * 0.6;
		var p = Math.max(0, Math.min(1, (mid - r.top) / r.height));
		vtl.style.setProperty('--vtl', reduceMotion ? 1 : p.toFixed(3));
		vtlItems.forEach(function (li) {
			li.classList.toggle('is-lit', li.getBoundingClientRect().top + 26 < mid || reduceMotion);
		});
	}

	/* Card spotlight follows the cursor ------------------------------------ */
	if (window.matchMedia('(hover: hover)').matches) {
		doc.querySelectorAll('.post-card').forEach(function (card) {
			card.addEventListener('pointermove', function (e) {
				var r = card.getBoundingClientRect();
				card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
				card.style.setProperty('--my', (e.clientY - r.top) + 'px');
			});
		});
	}

	/* Buttons that jump to the banner form: focus the first field ---------- */
	doc.querySelectorAll('[data-focus-form]').forEach(function (a) {
		a.addEventListener('click', function (e) {
			var target = doc.querySelector(a.getAttribute('href'));
			if (!target) { return; }
			e.preventDefault();
			target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
			target.classList.remove('is-highlight');
			void target.offsetWidth;
			target.classList.add('is-highlight');
			var field = target.querySelector('input:not([type="hidden"]):not([tabindex="-1"]), select, textarea');
			if (field) { setTimeout(function () { field.focus({ preventScroll: true }); }, reduceMotion ? 0 : 650); }
		});
	});

	/* Built-in form: light validation + submitting state ------------------- */
	doc.querySelectorAll('[data-ics-form]').forEach(function (form) {
		form.addEventListener('submit', function (e) {
			var ok = true;
			form.querySelectorAll('[required]').forEach(function (f) {
				var valid = f.value.trim() !== '' && (f.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.value.trim()));
				f.classList.toggle('is-invalid', !valid);
				f.setAttribute('aria-invalid', valid ? 'false' : 'true');
				if (!valid && ok) { f.focus(); ok = false; }
			});
			if (!ok) { e.preventDefault(); return; }
			var btn = form.querySelector('button[type="submit"]');
			if (btn) { btn.disabled = true; btn.querySelector('span').textContent = 'Sending...'; }
		});
		form.addEventListener('input', function (e) {
			if (e.target.classList.contains('is-invalid') && e.target.value.trim() !== '') {
				e.target.classList.remove('is-invalid');
				e.target.removeAttribute('aria-invalid');
			}
		});
	});

	/* Only one FAQ open at a time ----------------------------------------- */
	var faqs = doc.querySelectorAll('.accordion__item');
	faqs.forEach(function (d) {
		d.addEventListener('toggle', function () {
			if (d.open) { faqs.forEach(function (o) { if (o !== d) { o.open = false; } }); }
		});
	});

	onScroll();
})();
