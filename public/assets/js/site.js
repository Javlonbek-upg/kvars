/* MERIT KVARS — interactions. No dependencies. */
(() => {
  const d = document, root = d.documentElement;
  root.classList.remove('no-js');
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];

  /* Header: solid after hero, hides on scroll down */
  const hdr = $('[data-hdr]');
  let lastY = scrollY;
  const onScroll = () => {
    const y = scrollY;
    hdr.classList.toggle('is-scrolled', y > innerHeight * 0.8 || !d.body.classList.contains('is-home'));
    hdr.classList.toggle('is-hidden', y > 300 && y > lastY && !nav.classList.contains('is-open'));
    lastY = y;
  };

  /* Mobile menu */
  const nav = $('#nav'), burger = $('[data-burger]');
  const setMenu = open => {
    nav.classList.toggle('is-open', open);
    hdr.classList.toggle('is-menu', open);
    burger.setAttribute('aria-expanded', open);
    d.body.style.overflow = open ? 'hidden' : '';
  };
  burger.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
  $$('a', nav).forEach(a => a.addEventListener('click', () => setMenu(false)));
  addEventListener('keydown', e => e.key === 'Escape' && setMenu(false));
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Hero: rotating word */
  const rot = $('[data-rotate]');
  // Shrink the headline so the longest rotating word fits on one line (long UZ/EN words).
  const fitTitle = () => {
    const h1 = rot.closest('h1'), span = rot.firstElementChild, cur = span.textContent;
    h1.style.fontSize = '';
    if (innerWidth < 720) return;   // phones: the word wraps to two lines instead (see CSS)
    const avail = h1.clientWidth;
    let widest = 0;
    for (const w of JSON.parse(rot.dataset.rotate)) { span.textContent = w; widest = Math.max(widest, span.offsetWidth); }
    span.textContent = cur;
    if (widest > avail) h1.style.fontSize = parseFloat(getComputedStyle(h1).fontSize) * avail / widest * 0.98 + 'px';
  };
  if (rot) { fitTitle(); addEventListener('resize', fitTitle); d.fonts && d.fonts.ready.then(fitTitle); }
  if (rot && !reduce) {
    const words = JSON.parse(rot.dataset.rotate), span = rot.firstElementChild;
    let i = 0;
    setInterval(() => {
      rot.classList.remove('is-in'); rot.classList.add('is-out');
      setTimeout(() => {
        i = (i + 1) % words.length; span.textContent = words[i];
        rot.classList.remove('is-out'); rot.classList.add('is-in');
      }, 450);
    }, 2600);
  }

  /* Manifesto: words light up as the paragraph scrolls through the viewport */
  $$('[data-words]').forEach(p => {
    p.innerHTML = p.textContent.trim().split(/\s+/).map(w => `<span class="w">${w.replace(/&/g, '&amp;').replace(/</g, '&lt;')}</span>`).join(' ');
    const ws = $$('.w', p);
    const tick = () => {
      const r = p.getBoundingClientRect();
      const prog = Math.min(1, Math.max(0, (innerHeight * 0.85 - r.top) / (r.height + innerHeight * 0.35)));
      const n = Math.round(prog * ws.length);
      ws.forEach((w, k) => w.classList.toggle('on', k < n));
    };
    addEventListener('scroll', tick, { passive: true });
    tick();
  });

  /* Reveal on enter */
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { rootMargin: '0px 0px -8% 0px' });
  $$('[data-in]').forEach((el, k) => { el.style.transitionDelay = `${(k % 4) * 70}ms`; io.observe(el); });

  /* Hero: drifting quartz grains (canvas) */
  const cv = $('[data-grains]');
  if (cv) {
    const ctx = cv.getContext('2d'), dpr = Math.min(devicePixelRatio || 1, 2);
    const tones = ['#efe8dc', '#d9cbb2', '#ffffff', '#bfae90', '#f23a02'];
    let W, H, grains = [], mouse = { x: -1e4, y: -1e4 }, running = true;
    const make = () => ({
      x: Math.random() * W, y: Math.random() * H,
      r: Math.random() ** 2 * 2.2 + 0.4,
      vy: Math.random() * 0.35 + 0.08, ph: Math.random() * 6.28,
      c: Math.random() < 0.012 ? tones[4] : tones[(Math.random() * 4) | 0],
      a: Math.random() * 0.6 + 0.25,
    });
    const size = () => {
      W = cv.clientWidth; H = cv.clientHeight;
      cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      grains = Array.from({ length: Math.min(2200, (W * H) / 520) | 0 }, make);
    };
    const draw = t => {
      ctx.clearRect(0, 0, W, H);
      for (const g of grains) {
        if (!reduce) {
          g.y += g.vy; g.x += Math.sin(t / 1600 + g.ph) * 0.18;
          const dx = g.x - mouse.x, dy = g.y - mouse.y, dist = dx * dx + dy * dy;
          if (dist < 14400) { const f = (14400 - dist) / 14400 * 2.4; g.x += dx / Math.sqrt(dist + 1) * f; g.y += dy / Math.sqrt(dist + 1) * f; }
          if (g.y > H + 4) { g.y = -4; g.x = Math.random() * W; }
        }
        ctx.globalAlpha = g.a; ctx.fillStyle = g.c;
        ctx.beginPath(); ctx.arc(g.x, g.y, g.r, 0, 6.283); ctx.fill();
      }
      if (running && !reduce) requestAnimationFrame(draw);
    };
    size(); addEventListener('resize', size);
    cv.parentElement.addEventListener('pointermove', e => { const r = cv.getBoundingClientRect(); mouse = { x: e.clientX - r.left, y: e.clientY - r.top }; });
    cv.parentElement.addEventListener('pointerleave', () => { mouse = { x: -1e4, y: -1e4 }; });
    new IntersectionObserver(([e]) => { const was = running; running = e.isIntersecting; if (running && !was) requestAnimationFrame(draw); }).observe(cv);
    requestAnimationFrame(draw);
  }

  /* Video dialog + floating reel button */
  const dlg = $('[data-vid]'), reel = $('[data-vid-open]');
  if (dlg) {
    const v = $('video', dlg);
    $$('[data-vid-open]').forEach(b => b.addEventListener('click', () => { dlg.showModal(); v.play().catch(() => {}); }));
    $('[data-vid-close]', dlg).addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', e => e.target === dlg && dlg.close());
    dlg.addEventListener('close', () => v.pause());
  }
  // Reel shows only between the hero and the quote form, so it never covers their buttons.
  if (reel) {
    const seen = new Set();
    const ro = new IntersectionObserver(es => {
      es.forEach(e => e.isIntersecting ? seen.add(e.target) : seen.delete(e.target));
      reel.classList.toggle('is-hidden', seen.size > 0);
    }, { threshold: 0.05 });
    ['.hero', '#quote'].forEach(s => $(s) && ro.observe($(s)));
  }

  /* Lead form */
  $$('[data-form]').forEach(f => {
    const msg = $('[data-msg]', f), btn = $('button[type=submit]', f), phone = f.elements.phone, label = btn.textContent;
    f.elements.page.value = location.href;
    const say = (text, ok) => { msg.textContent = text; msg.className = 'form__msg fld--full ' + (ok ? 'is-ok' : 'is-err'); };
    f.addEventListener('submit', async e => {
      e.preventDefault();
      const digits = phone.value.replace(/\D/g, '');
      phone.setAttribute('aria-invalid', digits.length < 9 || digits.length > 15);
      if (!f.elements.name.value.trim()) { f.elements.name.focus(); f.elements.name.setAttribute('aria-invalid', 'true'); return; }
      f.elements.name.removeAttribute('aria-invalid');
      if (digits.length < 9 || digits.length > 15) { say(f.dataset.phoneErr, false); phone.focus(); return; }
      btn.disabled = true; btn.textContent = f.dataset.sending;
      try {
        const r = await fetch(f.action, { method: 'POST', body: new FormData(f), headers: { Accept: 'application/json' } });
        const j = await r.json();
        if (!j.ok) throw new Error(j.error);
        f.reset(); f.elements.page.value = location.href;
        say(f.dataset.ok, true);
      } catch (err) {
        say(err.message === 'phone' ? f.dataset.phoneErr : f.dataset.err, false);
      } finally { btn.disabled = false; btn.textContent = label; }
    });
  });
})();
