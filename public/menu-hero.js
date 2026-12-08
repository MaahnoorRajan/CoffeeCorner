const heroVideo = document.querySelector('.menu-hero video');
const motionButton = document.querySelector('.menu-motion');
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

function showPlaybackState() {
    motionButton.classList.toggle('is-paused', heroVideo.paused);
    motionButton.setAttribute('aria-label', heroVideo.paused ? 'Play steam animation' : 'Pause steam animation');
}

function applyMotionPreference() {
    motionButton.hidden = true;
    if (reducedMotion.matches) {
        heroVideo.pause();
        heroVideo.removeAttribute('src');
        heroVideo.load();
    } else {
        heroVideo.src = heroVideo.dataset.src;
        heroVideo.play().catch(showPlaybackState);
    }
}

heroVideo.addEventListener('loadeddata', () => {
    motionButton.hidden = reducedMotion.matches;
    showPlaybackState();
});
heroVideo.addEventListener('error', () => { motionButton.hidden = true; });
heroVideo.addEventListener('play', showPlaybackState);
heroVideo.addEventListener('pause', showPlaybackState);
motionButton.addEventListener('click', () => {
    if (heroVideo.paused) heroVideo.play().catch(showPlaybackState);
    else heroVideo.pause();
});
reducedMotion.addEventListener('change', applyMotionPreference);
applyMotionPreference();
