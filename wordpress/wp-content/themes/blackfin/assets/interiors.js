(() => {
  const masthead = document.querySelector('.in-mast');
  if (masthead) {
    const button = masthead.querySelector('.in-menu-button');
    const navigation = masthead.querySelector('nav');
    const setOpen = open => {
      button.setAttribute('aria-expanded', String(open));
      navigation.toggleAttribute('data-open', open);
    };
    masthead.classList.add('is-interactive');
    button.hidden = false;
    button.addEventListener('click', () => setOpen(!navigation.hasAttribute('data-open')));
    navigation.addEventListener('click', event => {
      if (event.target.closest('a')) setOpen(false);
    });
    masthead.addEventListener('keydown', event => {
      if (event.key === 'Escape' && navigation.hasAttribute('data-open')) {
        setOpen(false);
        button.focus();
      }
    });
    document.addEventListener('pointerdown', event => {
      if (!masthead.contains(event.target)) setOpen(false);
    });
    masthead.addEventListener('focusout', event => {
      if (!masthead.contains(event.relatedTarget)) setOpen(false);
    });
    window.matchMedia('(max-width: 68rem)').addEventListener('change', () => setOpen(false));
  }

  const viewer = document.querySelector('.in-viewer');
  if (!viewer || typeof viewer.showModal !== 'function') return;
  const figures = document.querySelectorAll('.in-home .bf-gallery-featured .bf-gallery-img');
  const projects = [];
  figures.forEach(figure => {
    const image = figure.querySelector('img');
    const caption = figure.querySelector('figcaption');
    if (!image || !caption || figure.querySelector('a')) return;
    const trigger = document.createElement('button');
    trigger.className = 'in-project-trigger';
    trigger.type = 'button';
    trigger.setAttribute('aria-label', 'View photo: ' + caption.textContent.trim());
    trigger.setAttribute('aria-haspopup', 'dialog');
    figure.append(trigger);
    projects.push({ image, caption, trigger });
  });
  const photo = viewer.querySelector('.in-viewer-photo');
  const title = viewer.querySelector('h3');
  const description = viewer.querySelector('p');
  let currentIndex = 0;
  let opener;
  function showPhoto(index) {
    currentIndex = (index + projects.length) % projects.length;
    const project = projects[currentIndex];
    photo.src = project.image.src;
    photo.alt = project.image.alt;
    title.textContent = project.caption.textContent.trim();
    description.textContent = project.image.alt;
  }

  projects.forEach(({ trigger }, index) => {
    trigger.addEventListener('click', () => {
      opener = trigger;
      showPhoto(index);
      viewer.showModal();
    });
  });
  viewer.querySelector('.in-close').addEventListener('click', () => viewer.close());
  viewer.querySelectorAll('[data-step]').forEach(button => {
    button.addEventListener('click', () => showPhoto(currentIndex + Number(button.dataset.step)));
  });
  viewer.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault();
      showPhoto(currentIndex + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });
  viewer.addEventListener('click', event => {
    if (event.target !== viewer) return;
    const box = viewer.getBoundingClientRect();
    if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) viewer.close();
  });
  viewer.addEventListener('close', () => opener?.focus({ preventScroll: true }));
})();
