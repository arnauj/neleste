/* Neleste: comentarios en hilos enviados por AJAX. */
(function () {
	'use strict';
	var cfg = window.nelesteComentarios;
	var form = document.getElementById('commentform');
	var respond = document.getElementById('respond');
	var home = document.getElementById('nl-respond-home');
	var list = document.getElementById('nl-comment-list');
	if (!cfg || !form || !respond || !home || !list) return;

	var T = cfg.textos;
	var parentInput = form.querySelector('#comment_parent');
	var textarea = form.querySelector('#comment');
	var submit = form.querySelector('[type=submit]');
	var title = respond.querySelector('#reply-title');
	var cancel = respond.querySelector('#cancel-comment-reply-link');
	var jsFlag = form.querySelector('input[name=nl_js]');
	if (jsFlag) jsFlag.value = 'ok';

	// Mensajes de estado bajo el formulario.
	var status = document.createElement('div');
	status.className = 'nl-form__status';
	status.setAttribute('role', 'status');
	status.setAttribute('aria-live', 'polite');
	form.appendChild(status);

	function setStatus(text, type) {
		status.textContent = text || '';
		status.className = 'nl-form__status' + (type ? ' is-' + type : '');
	}

	function setTitle(text) {
		if (!title) return;
		var keep = title.querySelector('.nl-form__cancel');
		title.textContent = text + ' ';
		if (keep) title.appendChild(keep);
	}

	function resetReply() {
		if (parentInput) parentInput.value = '0';
		home.appendChild(respond);
		respond.classList.remove('is-reply');
		setTitle(T.titulo);
		if (cancel) cancel.style.display = 'none';
		document.querySelectorAll('.nl-c.is-replying').forEach(function (el) { el.classList.remove('is-replying'); });
	}

	function startReply(btn) {
		var li = btn.closest('.nl-c');
		if (!li) return;
		document.querySelectorAll('.nl-c.is-replying').forEach(function (el) { el.classList.remove('is-replying'); });
		li.classList.add('is-replying');
		var card = li.querySelector(':scope > .nl-c__card');
		card.insertAdjacentElement('afterend', respond);
		respond.classList.add('is-reply');
		if (parentInput) parentInput.value = btn.getAttribute('data-reply');
		setTitle(T.responder.replace('%s', btn.getAttribute('data-author')));
		if (cancel) cancel.style.display = '';
		setStatus('');
		textarea.focus({ preventScroll: true });
		respond.scrollIntoView({ behavior: 'smooth', block: 'center' });
	}

	list.addEventListener('click', function (e) {
		var btn = e.target.closest('.nl-c__reply');
		if (btn) { e.preventDefault(); startReply(btn); }
	});

	if (cancel) {
		cancel.addEventListener('click', function (e) { e.preventDefault(); resetReply(); });
		cancel.style.display = 'none';
	}

	// Ctrl/Cmd + Intro envía.
	textarea.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : submit.click(); }
	});

	// Área de texto que crece con el contenido.
	function grow() { textarea.style.height = 'auto'; textarea.style.height = Math.min(textarea.scrollHeight + 2, 480) + 'px'; }
	textarea.addEventListener('input', grow);

	function insertComment(data) {
		var tpl = document.createElement('template');
		tpl.innerHTML = data.html.trim();
		var li = tpl.content.firstElementChild;
		if (!li) return;
		var target = list;
		if (data.parent) {
			var parent = document.getElementById('comment-' + data.parent);
			if (parent) {
				target = parent.querySelector(':scope > ol.children');
				if (!target) {
					target = document.createElement('ol');
					target.className = 'children';
					parent.appendChild(target);
				}
			}
		}
		li.classList.add('is-new');
		target.appendChild(li);
		var empty = document.querySelector('.nl-comments__empty');
		if (empty) empty.hidden = true;
		if (data.total != null) {
			document.querySelectorAll('[data-nl-total]').forEach(function (el) { el.textContent = data.total; });
		}
		setTimeout(function () { li.scrollIntoView({ behavior: 'smooth', block: 'center' }); }, 60);
	}

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		if (!textarea.value.trim()) { setStatus(T.vacio, 'error'); textarea.focus(); return; }
		if (!form.checkValidity()) { form.reportValidity(); return; }

		var body = new FormData(form);
		body.append('action', 'neleste_comentar');
		submit.disabled = true;
		submit.classList.add('is-loading');
		var label = submit.value;
		submit.value = T.enviando;
		setStatus('');

		fetch(cfg.ajax, { method: 'POST', body: body, credentials: 'same-origin' })
			.then(function (r) {
				return r.json().catch(function () { throw new Error(T.error); });
			})
			.then(function (res) {
				if (!res || !res.success) throw new Error((res && res.data && res.data.mensaje) || T.error);
				var d = res.data;
				var wasReply = parentInput && parentInput.value !== '0';
				if (d.html) insertComment(d);
				textarea.value = '';
				grow();
				if (wasReply) resetReply();
				setStatus(d.estado === 'publicado' ? T.publicado : T.pendiente, 'ok');
			})
			.catch(function (err) {
				setStatus(err.message || T.error, 'error');
			})
			.then(function () {
				submit.disabled = false;
				submit.classList.remove('is-loading');
				submit.value = label;
				if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
					try { window.grecaptcha.reset(); } catch (e2) { /* sin captcha */ }
				}
			});
	});
})();
