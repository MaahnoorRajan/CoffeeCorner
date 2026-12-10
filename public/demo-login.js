(() => {
  const field = document.querySelector('.demo-email-field');
  const email = document.querySelector('#login-email');
  const password = document.querySelector('#login-password');
  const suggestions = document.querySelector('#demo-email-suggestions');
  if (!field || !email || !password || !suggestions) return;

  const options = [...suggestions.querySelectorAll('[data-demo-email]')];
  const visibleOptions = () => options.filter(option => !option.hidden);

  function close() {
    suggestions.hidden = true;
    email.setAttribute('aria-expanded', 'false');
  }

  function open(filter = false) {
    const typed = email.value.trim().toLowerCase();
    for (const option of options) {
      option.hidden = filter && typed !== '' && !option.dataset.demoEmail.includes(typed);
    }
    suggestions.hidden = visibleOptions().length === 0;
    email.setAttribute('aria-expanded', String(!suggestions.hidden));
  }

  email.addEventListener('focus', () => open());
  email.addEventListener('click', () => open());
  email.addEventListener('input', () => open(true));
  email.addEventListener('keydown', event => {
    if (event.key === 'Escape') close();
    if (event.key === 'ArrowDown' && !suggestions.hidden) {
      event.preventDefault();
      visibleOptions()[0]?.focus();
    }
  });

  for (const option of options) {
    option.addEventListener('click', () => {
      email.value = option.dataset.demoEmail;
      close();
      password.focus();
    });
    option.addEventListener('keydown', event => {
      if (event.key === 'Escape') {
        email.focus();
        close();
      }
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        const visible = visibleOptions();
        const next = visible.indexOf(option) + (event.key === 'ArrowDown' ? 1 : -1);
        visible[(next + visible.length) % visible.length]?.focus();
      }
    });
  }

  document.addEventListener('pointerdown', event => {
    if (!field.contains(event.target)) close();
  });
  document.addEventListener('focusin', event => {
    if (!field.contains(event.target)) close();
  });
})();
