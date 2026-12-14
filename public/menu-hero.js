(() => {
    const heroVideo = document.querySelector('.menu-hero video');
    if (!heroVideo || !heroVideo.dataset.src) return;
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

    function applyMotionPreference() {
        if (reducedMotion.matches) {
            heroVideo.pause();
            heroVideo.removeAttribute('src');
            heroVideo.load();
            return;
        }
        heroVideo.src = heroVideo.dataset.src;
        heroVideo.play().catch(() => {});
    }

    // A brief, single play keeps the decorative motion without a persistent control.
    heroVideo.addEventListener('timeupdate', () => {
        if (heroVideo.currentTime >= 4.5) heroVideo.pause();
    });
    reducedMotion.addEventListener('change', applyMotionPreference);
    applyMotionPreference();
})();
