/**
 * TravelSeen theme scripts.
 * Mobile / tablet navigation overlay.
 */
(function () {
  const toggle = document.querySelector('[data-menu-toggle]');
  const closeButtons = document.querySelectorAll('[data-menu-close]');
  const panel = document.querySelector('[data-menu-panel]');

  if (!toggle || !panel) {
    return;
  }

  const openMenu = function () {
    panel.classList.remove('invisible', 'pointer-events-none', 'opacity-0');
    panel.classList.add('opacity-100');
    panel.setAttribute('aria-hidden', 'false');
    toggle.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('overflow-hidden');
  };

  const closeMenu = function () {
    panel.classList.add('invisible', 'pointer-events-none', 'opacity-0');
    panel.classList.remove('opacity-100');
    panel.setAttribute('aria-hidden', 'true');
    toggle.setAttribute('aria-expanded', 'false');
    document.documentElement.classList.remove('overflow-hidden');
  };

  toggle.addEventListener('click', function () {
    const isOpen = toggle.getAttribute('aria-expanded') === 'true';
    if (isOpen) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  closeButtons.forEach(function (button) {
    button.addEventListener('click', closeMenu);
  });

  panel.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeMenu();
    }
  });

  window.addEventListener('resize', function () {
    if (window.matchMedia('(min-width: 1280px)').matches) {
      closeMenu();
    }
  });
})();
