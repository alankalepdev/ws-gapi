/* Envío AJAX de los formularios GAPI ([data-gapi-form]) a send_mail.php */
(function () {
	document.querySelectorAll('[data-gapi-form]').forEach(function (wrap) {
		var form = wrap.querySelector('form');
		var ok = wrap.querySelector('.gapi-form-msg.is-ok');
		var err = wrap.querySelector('.gapi-form-msg.is-error');
		var btn = form.querySelector('button[type=submit]');
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!form.checkValidity()) { form.reportValidity(); return; }
			err.style.display = 'none';
			btn.disabled = true;
			var label = btn.querySelector('span'); var old = label.textContent; label.textContent = 'Enviando...';
			fetch(form.action, { method: 'POST', body: new FormData(form) })
				.then(function (r) { return r.json(); })
				.then(function (data) {
					if (data.success) { form.style.display = 'none'; ok.style.display = 'block'; }
					else { err.querySelector('.gapi-form-err').textContent = data.message || 'Intenta de nuevo.'; err.style.display = 'block'; }
				})
				.catch(function () { err.style.display = 'block'; })
				.finally(function () { btn.disabled = false; label.textContent = old; });
		});
	});
})();
