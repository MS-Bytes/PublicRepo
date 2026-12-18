/* Testimonials slider, job applications, cookie notice */
(function () {
	var $ = function (s, c) { return (c || document).querySelector(s); }, $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };

	/* Testimonials slider */
	$$('.tsl').forEach(function (w) {
		var t = $('.tst', w), go = function (d) { var c = t.firstElementChild, s = c ? c.getBoundingClientRect().width + 24 : 300, end = t.scrollLeft + t.clientWidth >= t.scrollWidth - 5; t.scrollBy({ left: d > 0 && end ? -t.scrollWidth : d < 0 && t.scrollLeft < 5 ? t.scrollWidth : d * s, behavior: 'smooth' }); }, timer;
		$('.tp', w).onclick = function () { go(document.dir === 'rtl' ? 1 : -1); }; $('.tn', w).onclick = function () { go(document.dir === 'rtl' ? -1 : 1); };
		var play = function () { clearInterval(timer); if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(function () { go(1); }, 7000); };
		w.addEventListener('mouseenter', function () { clearInterval(timer); }); w.addEventListener('mouseleave', play); w.addEventListener('focusin', function () { clearInterval(timer); }); play();
	});

	/* Careers: "Apply" picks the job in the form */
	var J = $('#jform');
	$$('.apply').forEach(function (b) { b.onclick = function () { if (!J) return; $('#jj', J).value = b.dataset.job; J.scrollIntoView({ behavior: 'smooth', block: 'start' }); setTimeout(function () { $('#jn', J).focus({ preventScroll: true }); }, 500); }; });
	if (J) {
		var t0 = Date.now(), M = $('.msg', J);
		J.onsubmit = function (e) {
			e.preventDefault();
			var bad = $$('[required]', J).filter(function (x) { var b = x.type === 'file' ? !x.files.length : (!x.value.trim() || !x.checkValidity()); x.classList.toggle('bad', b); x.setAttribute('aria-invalid', b); return b; });
			var f = $('#jcv', J), big = f && f.files[0] && f.files[0].size > 5242880;
			if (bad.length || big) { M.className = 'msg no'; M.textContent = big ? inccT('The CV must be smaller than 5 MB.') : bad[0].type === 'file' ? inccT('Please add your CV.') : bad[0].type === 'email' && bad[0].value ? inccT('Please enter a correct email address.') : inccT('Please fill in all the fields.'); (bad[0] || f).focus(); return; }
			if (window.INCC_STATIC) { M.className = 'msg ok'; M.textContent = inccT('This is a demo preview. On your website the application is sent to you by email.'); return; }
			var d = new FormData(J), b = $('button.btn', J); d.append('t', Math.round((Date.now() - t0) / 1000)); b.disabled = true; M.className = 'msg'; M.textContent = inccT('Sending…');
			fetch(INCC.api + 'apply', { method: 'POST', body: d }).then(function (r) { return r.json(); }).then(function (r) { M.className = 'msg ' + (r.ok ? 'ok' : 'no'); M.textContent = r.msg || inccT('The application could not be sent.'); if (r.ok) J.reset(); }).catch(function () { M.className = 'msg no'; M.textContent = inccT('No connection. Please try again.'); }).then(function () { b.disabled = false; });
		};
	}

	/* Cookie notice: scripts in #ckjs run only after "Accept" */
	var K = $('.ck'), run = function () { var tp = $('#ckjs'); if (!tp || tp.done) return; tp.done = 1; [].slice.call(tp.content.childNodes).forEach(function (n) { if (n.nodeName === 'SCRIPT') { var s = document.createElement('script'); [].slice.call(n.attributes).forEach(function (a) { s.setAttribute(a.name, a.value); }); s.text = n.textContent; document.body.appendChild(s); } else document.body.appendChild(n.cloneNode(true)); }); document.dispatchEvent(new CustomEvent('incc:consent')); }, v = null;
	try { v = localStorage.getItem('incc_ck'); } catch (e) {}
	window.inccConsent = v === '1';
	if (v === '1') run();
	if (K && v === null) {
		K.hidden = false; requestAnimationFrame(function () { K.classList.add('on'); document.body.classList.add('ck-open'); });
		$$('[data-ck]', K).forEach(function (b) { b.onclick = function () { var y = b.dataset.ck; try { localStorage.setItem('incc_ck', y); } catch (e) {} window.inccConsent = y === '1'; K.classList.remove('on'); document.body.classList.remove('ck-open'); setTimeout(function () { K.hidden = true; }, 400); if (y === '1') run(); }; });
	}
})();
