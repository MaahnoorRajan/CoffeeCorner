(() => {
    for (const card of document.querySelectorAll('.drink-card')) {
        const toggle = card.querySelector('.flip-toggle');
        const details = card.querySelector('.drink-back');
        if (!toggle || !details) continue;

        function showDetails(open) {
            if (!open && details.contains(document.activeElement)) {
                toggle.focus({ preventScroll: true });
            }
            details.inert = !open;
            toggle.setAttribute('aria-expanded', String(open));
            card.classList.toggle('is-flipped', open);
        }

        showDetails(false);
        toggle.hidden = false;
        card.classList.add('interactive');

        card.addEventListener('pointerenter', event => {
            if (event.pointerType === 'mouse') showDetails(true);
        });
        card.addEventListener('pointerleave', event => {
            if (event.pointerType === 'mouse' && !details.contains(document.activeElement)) showDetails(false);
        });
        card.addEventListener('click', event => {
            if (!event.target.closest('a')) showDetails(details.inert);
        });
        card.addEventListener('keydown', event => {
            if (event.key === 'Escape') showDetails(false);
        });
        card.addEventListener('focusout', event => {
            if (!card.contains(event.relatedTarget)) showDetails(false);
        });
    }
})();
