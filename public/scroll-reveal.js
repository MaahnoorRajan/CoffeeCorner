(() => {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const targets = document.querySelectorAll([
        'main > :is(h1, h2, p, article, section, ul, form, .menu-heading, .chips, .drink-intro, .drink-layout):not(.drink-builder, .cover)',
        '.cover-copy > *', '.cover-photo', '.menu-hero', '.menu-toolbar',
        '.home-body .section-heading', '.visit > div', '.drink-card',
        '.drink-builder > :is(fieldset, details, button)', '.footer-inner'
    ].join(', '));
    if (!targets.length) return;

    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            entry.target.classList.toggle('scroll-revealed', entry.isIntersecting);
        }
    }, { rootMargin: '0px 0px -40px 0px' });

    for (const target of targets) {
        target.classList.add('scroll-ready');
        observer.observe(target);
    }
})();
