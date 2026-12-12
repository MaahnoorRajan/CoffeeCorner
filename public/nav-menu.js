(() => {
  const header = document.querySelector('body > header');
  const toggle = header?.querySelector('.nav-toggle');
  const drawer = header?.querySelector('#nav-links');
  if (!header || !toggle || !drawer) return;

  const mobileQuery = matchMedia('(max-width: 768px)');
  const label = toggle.querySelector('span');

  function setOpen(open) {
    header.classList.toggle('nav-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    if (label) label.textContent = open ? 'Close' : 'Menu';
  }

  function syncViewport() {
    toggle.hidden = !mobileQuery.matches;
    if (!mobileQuery.matches) setOpen(false);
  }

  header.classList.add('nav-enhanced');
  setOpen(false);
  syncViewport();

  toggle.addEventListener('click', () => {
    setOpen(!header.classList.contains('nav-open'));
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && header.classList.contains('nav-open')) {
      setOpen(false);
      toggle.focus();
    }
  });

  document.addEventListener('pointerdown', event => {
    if (header.classList.contains('nav-open') && !header.contains(event.target)) {
      setOpen(false);
    }
  });

  mobileQuery.addEventListener('change', syncViewport);
})();
