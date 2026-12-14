/* REACH Volleyball theme scripts */
document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Mobile nav toggle ---------- */
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks = document.getElementById('nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });
    navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      navLinks.classList.remove('open');
      navToggle.setAttribute('aria-expanded', 'false');
    }));
  }

  /* ---------- Teams tabs ---------- */
  const tabButtons = document.querySelectorAll('.tab-btn');
  const panels = document.querySelectorAll('.teams-grid');
  tabButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      tabButtons.forEach(b => b.setAttribute('aria-selected', 'false'));
      btn.setAttribute('aria-selected', 'true');
      const target = btn.getAttribute('data-target');
      panels.forEach(p => { p.hidden = p.id !== target; });
    });
  });

  /* ---------- Coaching bio expand ---------- */
  document.querySelectorAll('.staff-more').forEach(btn => {
    btn.addEventListener('click', () => {
      const bio = btn.previousElementSibling;
      const expanded = bio.classList.toggle('expanded');
      btn.textContent = expanded ? 'Show less' : 'Read full bio';
    });
  });

  /* ---------- Scroll reveal ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('in'); io.unobserve(entry.target); }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('in'));
  }

  /* ---------- Back to top ---------- */
  const toTop = document.querySelector('.to-top');
  if (toTop) {
    window.addEventListener('scroll', () => toTop.classList.toggle('show', window.scrollY > 600), { passive: true });
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---------- Active menu item while scrolling the homepage ---------- */
  const sections = document.querySelectorAll('main section[id]');
  if (sections.length && navLinks && 'IntersectionObserver' in window) {
    const anchors = navLinks.querySelectorAll('a[href*="#"]');
    const navIo = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const id = entry.target.id;
        anchors.forEach(a => a.classList.toggle('active', a.hash === '#' + id));
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    sections.forEach(s => navIo.observe(s));
  }

  /* ============================================================
     NEWS ROLODEX — slides right-to-left every N seconds (set in
     Customize > 8. News Rolodex) and loops forever. Pauses while
     the mouse is over it or a control has focus.
     ============================================================ */
  const rolodex = document.querySelector('[data-rolodex]');
  if (rolodex) {
    const track = rolodex.querySelector('.rolodex-track');
    const slides = Array.from(track.children);
    const total = slides.length;
    const dots = Array.from(rolodex.querySelectorAll('.rolodex-dot'));
    const pauseBtn = rolodex.querySelector('.rolodex-pause');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const delay = Math.max(1.5, parseFloat(rolodex.dataset.speed) || 3.5) * 1000;
    let index = 0, timer = null, hovering = false, paused = false;

    if (total > 1) {
      // A copy of the first card at the end makes the loop seamless.
      const clone = slides[0].cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.querySelectorAll('a,button').forEach(el => el.setAttribute('tabindex', '-1'));
      track.appendChild(clone);
    }
    const all = Array.from(track.children);

    const paint = (animate) => {
      track.style.transition = (animate && !reduce) ? '' : 'none';
      track.style.transform = `translateX(${-index * 100}%)`;
      all.forEach((el, i) => el.classList.toggle('is-active', i === index));
      dots.forEach((d, i) => d.setAttribute('aria-current', String(i === index % total)));
      const cur = rolodex.querySelector('.rolodex-cur');
      if (cur) cur.textContent = String((index % total) + 1);
    };
    const go = (i, animate = true) => { index = i; paint(animate); };
    const next = () => go(index + 1);
    const prev = () => {
      if (index === 0) { go(total, false); void track.offsetWidth; }
      go(index - 1);
    };
    track.addEventListener('transitionend', (e) => {
      if (e.target === track && index === total) { go(0, false); }
    });
    if (reduce) {
      // No sliding animation: just swap, and wrap around instantly.
      const plainNext = () => go((index + 1) % total, false);
      rolodex.__next = plainNext;
    }
    const schedule = () => {
      clearTimeout(timer);
      if (total < 2 || paused || hovering || document.hidden) return;
      timer = setTimeout(() => { (rolodex.__next || next)(); schedule(); }, delay);
    };

    rolodex.querySelector('.rolodex-next')?.addEventListener('click', () => { (rolodex.__next || next)(); schedule(); });
    rolodex.querySelector('.rolodex-prev')?.addEventListener('click', () => { reduce ? go((index - 1 + total) % total, false) : prev(); schedule(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { go(i); schedule(); }));
    pauseBtn?.addEventListener('click', () => {
      paused = !paused;
      pauseBtn.textContent = paused ? '▶' : '❚❚';
      pauseBtn.setAttribute('aria-label', paused ? 'Play' : 'Pause');
      schedule();
    });
    rolodex.addEventListener('mouseenter', () => { hovering = true; clearTimeout(timer); });
    rolodex.addEventListener('mouseleave', () => { hovering = false; schedule(); });
    document.addEventListener('visibilitychange', schedule);

    // Swipe on phones.
    let x0 = null;
    track.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', (e) => {
      if (x0 === null) return;
      const dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 40) { dx < 0 ? (rolodex.__next || next)() : prev(); schedule(); }
    });

    paint(false);
    schedule();
  }

  /* ---------- Gallery lightbox ---------- */
  const grid = document.querySelector('[data-lightbox]');
  if (grid) {
    const links = Array.from(grid.querySelectorAll('a[href]'));
    let idx = 0, box = null;
    const show = (i) => {
      idx = (i + links.length) % links.length;
      box.querySelector('img').src = links[idx].href;
      box.querySelector('.lightbox-cap').textContent = links[idx].dataset.caption || '';
    };
    const close = () => { if (box) { box.remove(); box = null; document.removeEventListener('keydown', onKey); } };
    const onKey = (e) => {
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowRight') show(idx + 1);
      if (e.key === 'ArrowLeft') show(idx - 1);
    };
    links.forEach((a, i) => a.addEventListener('click', (e) => {
      e.preventDefault();
      box = document.createElement('div');
      box.className = 'lightbox';
      box.setAttribute('role', 'dialog');
      box.innerHTML = '<img alt=""><div class="lightbox-cap"></div>' +
        '<button class="lb-close" aria-label="Close">✕</button>' +
        (links.length > 1 ? '<button class="lb-prev" aria-label="Previous">←</button><button class="lb-next" aria-label="Next">→</button>' : '');
      document.body.appendChild(box);
      box.addEventListener('click', (ev) => {
        if (ev.target === box || ev.target.classList.contains('lb-close')) close();
        if (ev.target.classList.contains('lb-prev')) show(idx - 1);
        if (ev.target.classList.contains('lb-next')) show(idx + 1);
      });
      document.addEventListener('keydown', onKey);
      show(i);
      box.querySelector('.lb-close').focus();
    }));
  }

  /* ---------- Upload: show chosen file names ---------- */
  document.querySelectorAll('.dropzone input[type=file]').forEach(input => {
    input.addEventListener('change', () => {
      const out = input.parentElement.querySelector('.dropzone-files');
      const n = input.files.length;
      if (out) out.textContent = n ? (n === 1 ? input.files[0].name : n + ' photos selected') : '';
    });
  });

  /* ============================================================
     CHAT ASSISTANT — talks to /wp-json/reach/v1/chat
     ============================================================ */
  const chat = document.querySelector('[data-chatbot]');
  if (chat && window.REACH) {
    const fab = chat.querySelector('.chat-fab');
    const panel = chat.querySelector('.chat-panel');
    const log = chat.querySelector('.chat-log');
    const form = chat.querySelector('.chat-form');
    const input = form.querySelector('input');
    const history = [];

    let suggestions = [];
    try { suggestions = JSON.parse(chat.dataset.suggestions || '[]'); } catch (e) { suggestions = []; }

    // Bot text with email addresses and web links made clickable (built safely, no innerHTML).
    const fillLinked = (el, text) => {
      const re = /([\w.+-]+@[\w-]+\.[\w.-]+)|(https?:\/\/[^\s]+)/g;
      let last = 0, m;
      while ((m = re.exec(text))) {
        el.appendChild(document.createTextNode(text.slice(last, m.index)));
        const a = document.createElement('a');
        let href = m[0].replace(/[.,!?)]+$/, '');
        a.textContent = href;
        a.href = m[1] ? 'mailto:' + href : href;
        if (!m[1]) { a.target = '_blank'; a.rel = 'noopener'; }
        el.appendChild(a);
        last = m.index + href.length;
        re.lastIndex = last;
      }
      el.appendChild(document.createTextNode(text.slice(last)));
    };
    const add = (text, who, extra) => {
      const el = document.createElement('div');
      el.className = 'chat-msg chat-msg--' + who + (extra ? ' ' + extra : '');
      if (who === 'bot') fillLinked(el, text); else el.textContent = text;
      log.appendChild(el);
      log.scrollTop = log.scrollHeight;
      return el;
    };
    const showSuggestions = () => {
      if (!suggestions.length) return;
      const wrap = document.createElement('div');
      wrap.className = 'chat-suggest';
      suggestions.forEach(q => {
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = q;
        b.addEventListener('click', () => { wrap.remove(); ask(q); });
        wrap.appendChild(b);
      });
      log.appendChild(wrap);
    };
    const toggle = (open) => {
      panel.hidden = !open;
      fab.setAttribute('aria-expanded', String(open));
      document.body.classList.toggle('chat-open', open && window.innerWidth <= 760);
      if (open) {
        if (!log.children.length) { add(chat.dataset.greeting, 'bot'); showSuggestions(); }
        input.focus();
      }
    };
    fab.addEventListener('click', () => toggle(panel.hidden));
    chat.querySelector('.chat-close').addEventListener('click', () => toggle(false));

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const text = input.value.trim();
      if (!text) return;
      input.value = '';
      const chips = log.querySelector('.chat-suggest');
      if (chips) chips.remove();
      ask(text);
    });

    async function ask(text) {
      add(text, 'user');
      const typing = add('Typing…', 'bot', 'chat-msg--typing');
      try {
        const res = await fetch(REACH.chatEndpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ message: text, history })
        });
        const data = await res.json();
        typing.remove();
        const reply = (data && data.reply) ? data.reply : 'Sorry, I could not answer that right now.';
        add(reply, 'bot');
        history.push({ role: 'user', text }, { role: 'bot', text: reply });
      } catch (err) {
        typing.remove();
        add('Sorry, I could not connect. Please try again or use the contact form.', 'bot');
      }
    }
  }
});
