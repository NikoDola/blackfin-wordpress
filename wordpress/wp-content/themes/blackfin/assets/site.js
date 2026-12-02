(() => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const header = document.querySelector('.bf-nav-header, .in-mast');
  const toggle = header?.querySelector('[data-menu-toggle]');
  const menu = header?.querySelector('.bf-nav-menuWrap');
  if (header) {
    if ('ResizeObserver' in window) {
      const measureHeader = () => document.documentElement.style.setProperty(
        '--bf-header-height', header.offsetHeight + 'px'
      );
      measureHeader();
      new ResizeObserver(measureHeader).observe(header);
    }
    const hasAdminBar = document.body.classList.contains('admin-bar');
    const synchronizeHeader = () => {
      header.dataset.scrolled = String(window.scrollY > 20);
      if (hasAdminBar) header.style.setProperty('--bf-admin-scroll', `${window.scrollY}px`);
    };
    synchronizeHeader();
    window.addEventListener('scroll', synchronizeHeader, { passive: true });
  }

  if (toggle && menu) {
    const mobile = window.matchMedia('(max-width: 767px)');
    menu.id ||= 'blackfin-primary-nav';
    toggle.setAttribute('aria-controls', menu.id);
    const setOpen = (open) => {
      header.dataset.menuOpen = String(open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    };
    setOpen(false);
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', event => {
      const link = event.target.closest('a');
      if (!link || !mobile.matches) return;
      setOpen(false);
      if (link.pathname === location.pathname && link.hash) {
        const section = document.getElementById(link.hash.slice(1));
        if (section) {
          section.tabIndex = -1;
          section.focus({ preventScroll: true });
          return;
        }
      }
      toggle.focus({ preventScroll: true });
    });
    header.addEventListener('focusout', event => {
      if (!header.contains(event.relatedTarget) ||
          (!menu.contains(event.relatedTarget) && event.relatedTarget !== toggle)) setOpen(false);
    });
    header.addEventListener('keydown', event => {
      if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setOpen(false);
        toggle.focus();
      }
    });
    mobile.addEventListener('change', () => setOpen(false));
  }

  for (const hero of document.querySelectorAll('.bf-hero-section')) {
    const slides = Array.from(hero.querySelectorAll('.bf-hero-slide'));
    const dots = Array.from(hero.querySelectorAll('[data-slide]'));
    const pause = hero.querySelector('[data-carousel-pause]');
    const next = hero.querySelector('[data-carousel-next]');
    let current = 0;
    let timeout;
    let paused = false;

    if (slides.length < 2 || dots.length !== slides.length) continue;

    function schedule() {
      window.clearTimeout(timeout);
      if (paused || reducedMotion.matches || document.hidden || hero.matches(':focus-within, :hover')) return;
      timeout = window.setTimeout(() => show(current + 1), 10000);
    }

    function show(index) {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => { slide.hidden = i !== current; });
      dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
      schedule();
    }

    // Older page blocks store both arrows before the slide selectors.
    if (next?.nextElementSibling) next.parentElement.append(next);
    hero.dataset.ready = 'true';
    hero.querySelector('[data-carousel-prev]')?.addEventListener('click', () => show(current - 1));
    next?.addEventListener('click', () => show(current + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    pause?.addEventListener('click', () => {
      paused = !paused;
      pause.setAttribute('aria-pressed', String(paused));
      pause.setAttribute('aria-label', paused ? 'Resume automatic slides' : 'Pause automatic slides');
      schedule();
    });
    ['mouseenter', 'mouseleave', 'focusin', 'focusout'].forEach(name => hero.addEventListener(name, () => setTimeout(schedule)));
    document.addEventListener('visibilitychange', schedule);
    reducedMotion.addEventListener('change', schedule);
    show(0);
  }

  const parallax = new Map();
  const layers = document.body.classList.contains('bf-review-project-page')
    ? [] : document.querySelectorAll('.bf-feature-imageParallax, .bf-hero-bgLayer, .bf-welcome-home .welcome-portrait img');
  for (const layer of layers) {
    const section = layer.closest('.bf-feature-section, .bf-hero-section, .welcome-portrait');
    if (!section) continue;
    if (!parallax.has(section)) parallax.set(section, []);
    parallax.get(section).push(layer);
  }
  const visibleSections = new Set(parallax.keys());
  const halfSpeedHeroes = '.in-home .bf-hero-section, .welcome-portrait';
  let frame = 0;

  function parallaxTransform(section, rect) {
    if (section.matches(halfSpeedHeroes)) {
      // While the whole photo is visible, limit its travel to the extra crop.
      const startTop = Math.max(0, window.scrollY + rect.top);
      const travel = Math.min(startTop * .5, rect.height * .45);
      const progress = Math.min(1, Math.max(0, window.scrollY) / Math.max(1, startTop));
      // Once the top edge leaves the viewport, the photo can scroll at half speed.
      const shift = travel * progress + Math.max(0, -rect.top) * .5;
      return `translateY(${shift}px) scale(${1 + travel / rect.height})`;
    }
    const offset = section.classList.contains('bf-hero-section')
      ? Math.min(1, Math.max(0, -rect.top / rect.height)) * 15
      : ((innerHeight - rect.top) / (innerHeight + rect.height)) * 16 - 8;
    return `translateY(${offset}%)`;
  }

  function draw() {
    frame = 0;
    for (const section of visibleSections) {
      const rect = section.getBoundingClientRect();
      if (rect.height <= 0 || rect.bottom < 0 || rect.top > innerHeight) continue;
      const transform = parallaxTransform(section, rect);
      for (const layer of parallax.get(section)) layer.style.transform = transform;
    }
  }

  function scheduleParallax() {
    if (!frame && visibleSections.size && !reducedMotion.matches) frame = window.requestAnimationFrame(draw);
  }

  if (parallax.size) {
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
          if (entry.isIntersecting) visibleSections.add(entry.target);
          else visibleSections.delete(entry.target);
        }
        scheduleParallax();
      });
      for (const section of parallax.keys()) {
        // Update these photos on the first frame when jumping back to the hero.
        if (section.matches(halfSpeedHeroes)) continue;
        visibleSections.delete(section);
        observer.observe(section);
      }
    }
    window.addEventListener('scroll', scheduleParallax, { passive: true });
    window.addEventListener('resize', scheduleParallax);
    document.fonts?.ready.then(scheduleParallax);
    reducedMotion.addEventListener('change', () => {
      if (reducedMotion.matches) {
        window.cancelAnimationFrame(frame);
        frame = 0;
        for (const layers of parallax.values()) {
          for (const layer of layers) layer.style.removeProperty('transform');
        }
      } else {
        scheduleParallax();
      }
    });
    scheduleParallax();
  }

  if (!reducedMotion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.dataset.entered = 'true';
        observer.unobserve(entry.target);
      }
    });
    const elements = document.querySelectorAll(
      '.bf-feature-textWrap, .bf-services-card, .bf-gallery-item, .bf-quote-infoCard, .bf-quote-formPanel, .bf-welcome main :is(h1,h2,h3)'
    );
    elements.forEach(element => observer.observe(element));
  }

  function focusQuoteError(panel) {
    const field = panel.querySelector(
      'input[aria-invalid="true"]:not([type="hidden"]):not(:disabled), textarea[aria-invalid="true"], select[aria-invalid="true"]'
    );
    if (!field) return false;
    field.focus({ preventScroll: true });
    field.scrollIntoView({ block: 'center', behavior: 'instant' });
    return true;
  }

  const project = new URLSearchParams(location.search).get('your-subject');
  for (const panel of document.querySelectorAll('.bf-quote-ninja')) {
    // Ninja Forms inserts fields after the initial page markup.
    if (project) {
      const fillSubject = () => {
        for (const label of panel.querySelectorAll('.nf-field-label label')) {
          const field = label.control;
          const name = label.textContent.replace(/\s*\*\s*$/, '').trim();
          if (field?.type !== 'text' || !/^(subject|project type)$/i.test(name)) continue;
          observer.disconnect();
          if (!field.value) {
            field.value = field.maxLength > 0 ? project.slice(0, field.maxLength) : project;
            field.dispatchEvent(new Event('change', { bubbles: true }));
          }
          return;
        }
      };
      const observer = new MutationObserver(fillSubject);
      observer.observe(panel, { childList: true, subtree: true });
      fillSubject();
    }

    // Move focus once per submission attempt, including asynchronously returned field errors.
    let errorFrame = 0;
    const errorObserver = new MutationObserver(checkErrors);
    function stopChecking() {
      errorObserver.disconnect();
      cancelAnimationFrame(errorFrame);
      errorFrame = 0;
    }
    function checkErrors() {
      if (errorFrame) return;
      errorFrame = requestAnimationFrame(() => {
        errorFrame = 0;
        if (focusQuoteError(panel) || panel.querySelector('.nf-response-msg')?.textContent.trim()) stopChecking();
      });
    }
    function afterSubmitAttempt() {
      errorObserver.observe(panel, { childList: true, subtree: true, attributes: true, attributeFilter: ['aria-invalid'] });
      checkErrors();
    }
    panel.addEventListener('submit', afterSubmitAttempt, true);
    panel.addEventListener('click', event => {
      if (event.target.closest('.submit-wrap .nf-element, [type="submit"]')) afterSubmitAttempt();
    }, true);
    panel.addEventListener('input', stopChecking);
  }

  document.addEventListener('wpcf7statuschanged', event => {
    const form = event.target.closest('.bf-quote-formPanel')?.querySelector('form');
    const button = form?.querySelector('input[type="submit"]');
    if (!button) return;
    const pending = event.detail.status === 'submitting';
    if (pending) {
      button.dataset.idleLabel ||= button.value;
      button.value = 'Sending…';
    } else if (button.dataset.idleLabel) {
      button.value = button.dataset.idleLabel;
      delete button.dataset.idleLabel;
    }
    form.setAttribute('aria-busy', String(pending));
  });

  document.addEventListener('wpcf7mailsent', event => {
    const form = event.target.closest('.wpcf7');
    const result = form?.closest('.bf-quote-formPanel')?.querySelector('.bf-quote-success');
    if (result) {
      form.hidden = true;
      result.hidden = false;
      result.querySelector('button')?.focus();
    }
  });

  document.addEventListener('wpcf7invalid', event => {
    const panel = event.target.closest('.bf-quote-formPanel');
    if (!panel) return;
    requestAnimationFrame(() => focusQuoteError(panel));
  });

  for (const button of document.querySelectorAll('[data-quote-reset]')) {
    button.addEventListener('click', () => {
      const result = button.closest('.bf-quote-success');
      const form = result.parentElement.querySelector('.wpcf7');
      if (!form) return;
      result.hidden = true;
      form.hidden = false;
      form.querySelector('input:not([type=hidden])')?.focus();
    });
  }
})();

