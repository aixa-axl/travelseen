/**
 * TravelSeen theme scripts.
 */
(function () {
  /**
   * Mobile / tablet navigation overlay.
   */
  const toggle = document.querySelector('[data-menu-toggle]');
  const closeButtons = document.querySelectorAll('[data-menu-close]');
  const panel = document.querySelector('[data-menu-panel]');

  if (toggle && panel) {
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
        const popup = document.querySelector('[data-subscribe-popup].is-open');
        if (popup) {
          return;
        }
        closeMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (window.matchMedia('(min-width: 1280px)').matches) {
        closeMenu();
      }
    });

    // Expose for Subscribe popup so mobile menu closes when opening the form.
    window.tsCloseMobileMenu = closeMenu;
  }

  /**
   * Hero slider — autoplay + dots (matches Figma afterDelay / onClick).
   */
  document.querySelectorAll('[data-hero-slider]').forEach(function (root) {
    const slides = Array.prototype.slice.call(root.querySelectorAll('[data-hero-slide]'));
    const dots = Array.prototype.slice.call(root.querySelectorAll('[data-hero-dot]'));
    if (slides.length < 2) {
      return;
    }

    let index = 0;
    let timer = null;
    const delay = parseInt(root.getAttribute('data-autoplay') || '6000', 10);

    const setActive = function (next) {
      index = (next + slides.length) % slides.length;

      slides.forEach(function (slide, i) {
        const active = i === index;
        slide.classList.toggle('opacity-100', active);
        slide.classList.toggle('opacity-0', !active);
        slide.classList.toggle('pointer-events-none', !active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });

      dots.forEach(function (dot, i) {
        const active = i === index;
        dot.classList.toggle('w-12', active);
        dot.classList.toggle('bg-white', active);
        dot.classList.toggle('w-7', !active);
        dot.classList.toggle('bg-secondary/50', !active);
        dot.setAttribute('aria-selected', active ? 'true' : 'false');
      });
    };

    const stop = function () {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    };

    const start = function () {
      stop();
      if (delay > 0) {
        timer = window.setInterval(function () {
          setActive(index + 1);
        }, delay);
      }
    };

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        const i = parseInt(dot.getAttribute('data-index') || '0', 10);
        setActive(i);
        start();
      });
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);

    start();
  });

  /**
   * Jenside wordmarks — size the title to the section cap
   * (33% of the box height, and 275px) and keep both lines centred.
   */
  const fitJensideWordmarks = function () {
    const section = document.querySelector('.ts-jenside');
    if (!section) {
      return;
    }

    const desktop = window.matchMedia('(min-width: 1280px)').matches;
    const top = section.querySelector('.ts-jenside-wordmark-top');
    const bottom = section.querySelector('.ts-jenside-wordmark-bottom');
    const shell = section.querySelector('.ts-jenside-shell');

    const reset = function (el) {
      if (!el) {
        return;
      }
      el.style.fontSize = '';
    };

    if (!desktop) {
      reset(top);
      reset(bottom);
      if (shell) {
        shell.style.paddingTop = '';
        shell.style.paddingBottom = '';
      }
      return;
    }

    if (!top) {
      return;
    }

    const inner = top.querySelector('.ts-jenside-wordmark-fit');
    if (!inner) {
      return;
    }

    top.style.fontSize = '';
    if (bottom) {
      bottom.style.fontSize = '';
    }

    const maxTextHeight = Math.min(section.clientHeight * 0.33, 275);
    const maxTextWidth = section.clientWidth;
    const fitLine = function (el) {
      const fit = el.querySelector('.ts-jenside-wordmark-fit');
      if (!fit || !maxTextHeight || !maxTextWidth) {
        return 0;
      }
      el.style.fontSize = '100px';
      const height = fit.getBoundingClientRect().height;
      const width = fit.getBoundingClientRect().width;
      if (!height || !width) {
        return 0;
      }
      let size = 100 * (maxTextHeight / height);
      const fittedWidth = width * (size / 100);
      if (fittedWidth > maxTextWidth) {
        size = size * (maxTextWidth / fittedWidth);
      }
      return size;
    };

    const topSize = fitLine(top);
    const bottomSize = bottom ? fitLine(bottom) : topSize;
    let size = Math.min(topSize || bottomSize, bottomSize || topSize);
    const applySize = function (next) {
      if (!next) {
        return;
      }
      top.style.fontSize = next + 'px';
      if (bottom) {
        bottom.style.fontSize = next + 'px';
      }
    };
    applySize(size);

    if (shell && size) {
      const gap = 16;
      const portrait = section.querySelector('.ts-jenside-portrait');
      const intro = section.querySelector('.ts-jenside-intro');
      let introNeed = 0;
      if (intro) {
        Array.prototype.forEach.call(intro.children, function (child) {
          const style = window.getComputedStyle(child);
          const margins = (parseFloat(style.marginTop) || 0) + (parseFloat(style.marginBottom) || 0);
          if (child === portrait) {
            introNeed += 200 + margins;
            return;
          }
          introNeed += child.offsetHeight + margins;
        });
      }
      let cardNeed = 0;
      section.querySelectorAll('.ts-jenside-post-a, .ts-jenside-post-b').forEach(function (card) {
        const copy = card.querySelector('h3') ? card.querySelector('h3').parentElement : null;
        const marginTop = parseFloat(window.getComputedStyle(card).marginTop) || 0;
        cardNeed = Math.max(cardNeed, marginTop + (copy ? copy.offsetHeight : 0) + 120);
      });
      const need = Math.max(introNeed, cardNeed);
      const reserved = Math.ceil(top.offsetHeight) + Math.ceil(bottom ? bottom.offsetHeight : 0) + gap * 2;
      const room = section.clientHeight - reserved;
      if (need && room < need) {
        const titleRoom = Math.max(0, (section.clientHeight - need - gap * 2) / 2);
        const scale = titleRoom / Math.max(top.offsetHeight, 1);
        size = Math.max(48, size * scale);
        applySize(size);
      }
      shell.style.paddingTop = Math.ceil(top.offsetHeight) + gap + 'px';
      shell.style.paddingBottom = Math.ceil(bottom ? bottom.offsetHeight : 0) + gap + 'px';
    }
  };

  const scheduleJensideFit = function () {
    window.requestAnimationFrame(function () {
      fitJensideWordmarks();
    });
  };

  scheduleJensideFit();
  window.addEventListener('load', scheduleJensideFit);
  window.addEventListener('resize', scheduleJensideFit);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(scheduleJensideFit);
  }

  /**
   * Newsletter / popup CreateSend embed —
   * 1) Split single cm-name into First + Last UI (Figma), sync back on submit
   * 2) Wrap First + Last into a name row
   * 3) Move Submit next to email so layout matches Figma
   * 4) Placeholders + “Email address” label
   */
  const enhanceNewsletterCreateSend = function () {
    const findNameInput = function (form, kind) {
      const byData = form.querySelector(
        kind === 'first' ? '[data-ts-cm-first]' : '[data-ts-cm-last]'
      );
      if (byData) {
        return byData;
      }

      const needle = kind === 'first' ? /first\s*name/i : /last\s*name/i;
      const inputs = Array.prototype.slice.call(
        form.querySelectorAll('input[type="text"], input:not([type])')
      );
      for (let i = 0; i < inputs.length; i += 1) {
        const input = inputs[i];
        if (input.getAttribute('data-ts-cm-hidden-name') === '1') {
          continue;
        }
        const id = input.id || '';
        const nameAttr = input.getAttribute('name') || '';
        const placeholder = input.getAttribute('placeholder') || '';
        let labelText = '';
        if (id) {
          const label = form.querySelector('label[for="' + id + '"]');
          if (label) {
            labelText = label.textContent || '';
          }
        }
        if (!labelText) {
          const wrap = input.closest('.ff-el-group, .form-group, div');
          const wrapLabel = wrap ? wrap.querySelector('label') : null;
          labelText = wrapLabel ? wrapLabel.textContent || '' : '';
        }
        if (needle.test(labelText) || needle.test(placeholder) || needle.test(nameAttr)) {
          return input;
        }
      }
      return null;
    };

    const fieldBlock = function (input) {
      return input.closest('.ff-el-group, .form-group') || input.parentElement;
    };

    const makeNameField = function (kind, id) {
      const wrap = document.createElement('div');
      wrap.className = 'ts-cm-name-field';

      const label = document.createElement('label');
      label.setAttribute('for', id);
      label.textContent = kind === 'first' ? 'First name' : 'Last name';

      const input = document.createElement('input');
      input.type = 'text';
      input.id = id;
      input.maxLength = 200;
      input.autocomplete = kind === 'first' ? 'given-name' : 'family-name';
      input.setAttribute(kind === 'first' ? 'data-ts-cm-first' : 'data-ts-cm-last', '1');
      input.placeholder = kind === 'first' ? 'Your first name' : 'Your last name';

      wrap.appendChild(label);
      wrap.appendChild(input);
      return { wrap: wrap, input: input };
    };

    document.querySelectorAll('.ts-newsletter-embed .js-cm-form, .ts-newsletter-embed form').forEach(function (form) {
      if (form.getAttribute('data-ts-cm-enhanced') === '1') {
        return;
      }

      let first = findNameInput(form, 'first');
      let last = findNameInput(form, 'last');
      const name = form.querySelector('input[name="cm-name"]');

      // CreateSend often ships a single “Name” field — split to First / Last for Figma.
      if (name && (!first || !last)) {
        const nameBlock = fieldBlock(name);
        const insertParent = nameBlock && nameBlock.parentNode ? nameBlock.parentNode : form;
        const beforeNode = nameBlock || name;

        const uid = 'ts-cm-' + Math.random().toString(36).slice(2, 9);
        const firstField = makeNameField('first', uid + '-first');
        const lastField = makeNameField('last', uid + '-last');

        const nameRow = document.createElement('div');
        nameRow.className = 'ts-cm-name-row';
        nameRow.appendChild(firstField.wrap);
        nameRow.appendChild(lastField.wrap);
        insertParent.insertBefore(nameRow, beforeNode);

        // Keep cm-name for CreateSend, but hide the original “Name” UI.
        name.setAttribute('data-ts-cm-hidden-name', '1');
        name.tabIndex = -1;
        name.setAttribute('aria-hidden', 'true');
        if (nameBlock && nameBlock !== name) {
          nameBlock.classList.add('ts-cm-name-hidden');
          nameBlock.setAttribute('hidden', '');
        } else {
          name.setAttribute('hidden', '');
        }

        first = firstField.input;
        last = lastField.input;
      }

      if (first && last && name) {
        const syncName = function () {
          name.value = [first.value, last.value]
            .map(function (part) {
              return String(part || '').trim();
            })
            .filter(Boolean)
            .join(' ');
        };

        first.addEventListener('input', syncName);
        last.addEventListener('input', syncName);
        form.addEventListener('submit', syncName);
        syncName();
      }

      // Side-by-side First / Last when both already existed in the embed.
      if (first && last) {
        const firstBlock = fieldBlock(first);
        const lastBlock = fieldBlock(last);
        if (
          firstBlock &&
          lastBlock &&
          firstBlock !== lastBlock &&
          firstBlock.parentElement &&
          !firstBlock.parentElement.classList.contains('ts-cm-name-row')
        ) {
          const nameRow = document.createElement('div');
          nameRow.className = 'ts-cm-name-row';
          firstBlock.parentNode.insertBefore(nameRow, firstBlock);
          nameRow.appendChild(firstBlock);
          nameRow.appendChild(lastBlock);
        }

        if (first && !first.getAttribute('placeholder')) {
          first.placeholder = 'Your first name';
        }
        if (last && !last.getAttribute('placeholder')) {
          last.placeholder = 'Your last name';
        }
      }

      const email = form.querySelector('input[type="email"]');
      const button = form.querySelector('button[type="submit"], input[type="submit"]');
      if (!email || !button) {
        form.setAttribute('data-ts-cm-enhanced', '1');
        return;
      }

      if (!email.getAttribute('placeholder')) {
        email.placeholder = 'Your email address';
      }

      // Already joined.
      if (button.parentElement && button.parentElement.classList.contains('ts-cm-email-row__fields')) {
        form.setAttribute('data-ts-cm-enhanced', '1');
        return;
      }

      const emailBlock = email.parentElement;
      if (!emailBlock) {
        form.setAttribute('data-ts-cm-enhanced', '1');
        return;
      }

      let label =
        (email.id ? form.querySelector('label[for="' + email.id + '"]') : null) ||
        emailBlock.querySelector('label') ||
        (emailBlock.parentElement ? emailBlock.parentElement.querySelector(':scope > label') : null);

      if (label) {
        const labelText = (label.textContent || '').replace(/\s+/g, ' ').trim();
        if (/^email$/i.test(labelText)) {
          label.textContent = 'Email address';
        }
      }

      const row = document.createElement('div');
      row.className = 'ts-cm-email-row';

      const fields = document.createElement('div');
      fields.className = 'ts-cm-email-row__fields';

      const insertBeforeNode = fieldBlock(email) || emailBlock;
      insertBeforeNode.parentNode.insertBefore(row, insertBeforeNode);

      if (label) {
        row.appendChild(label);
      }

      fields.appendChild(email);
      fields.appendChild(button);
      row.appendChild(fields);

      // Remove emptied wrappers (label/input shells left behind).
      if (emailBlock !== fields && emailBlock.parentNode && !emailBlock.querySelector('input, button, textarea, select')) {
        emailBlock.remove();
      }
      if (
        insertBeforeNode !== row &&
        insertBeforeNode !== fields &&
        insertBeforeNode.parentNode &&
        !insertBeforeNode.querySelector('input, button, textarea, select')
      ) {
        insertBeforeNode.remove();
      }

      form.setAttribute('data-ts-cm-enhanced', '1');
    });
  };

  enhanceNewsletterCreateSend();
  window.addEventListener('load', enhanceNewsletterCreateSend);

  /**
   * TravelSeen Edit — topic filters swap the feed in-place.
   * Click a topic to show its latest posts; click again to restore the default mix.
   */
  document.querySelectorAll('[data-edit-section]').forEach(function (section) {
    const filters = Array.prototype.slice.call(section.querySelectorAll('[data-edit-filter]'));
    const panels = Array.prototype.slice.call(section.querySelectorAll('[data-edit-panel]'));
    if (!filters.length || !panels.length) {
      return;
    }

    const showPanel = function (key) {
      panels.forEach(function (panel) {
        const active = panel.getAttribute('data-edit-panel') === key;
        panel.hidden = !active;
        panel.setAttribute('data-active', active ? 'true' : 'false');
      });

      filters.forEach(function (button) {
        const pressed = button.getAttribute('data-edit-filter') === key;
        button.setAttribute('aria-pressed', pressed ? 'true' : 'false');
      });
    };

    const hasActiveFilter = function () {
      return filters.some(function (button) {
        return button.getAttribute('aria-pressed') === 'true';
      });
    };

    filters.forEach(function (button) {
      button.addEventListener('click', function (event) {
        event.stopPropagation();
        const key = button.getAttribute('data-edit-filter') || '';
        const isActive = button.getAttribute('aria-pressed') === 'true';
        showPanel(isActive ? 'default' : key);
      });
    });

    // Click white space / anywhere outside the topic buttons → reset to default mix.
    document.addEventListener('click', function (event) {
      if (!hasActiveFilter()) {
        return;
      }
      if (event.target.closest('[data-edit-filter]')) {
        return;
      }
      showPanel('default');
    });
  });

  /**
   * Work with us editorial — composite slide carousel + segment pager.
   */
  document.querySelectorAll('[data-wwu-phones]').forEach(function (root) {
    const slides = Array.prototype.slice.call(root.querySelectorAll('[data-wwu-phones-slide]'));
    const dots = Array.prototype.slice.call(root.querySelectorAll('[data-wwu-phones-dot]'));

    if (slides.length < 2 || dots.length < 2) {
      return;
    }

    let index = 0;
    let touchStartX = 0;

    const show = function (next) {
      index = ((next % slides.length) + slides.length) % slides.length;

      slides.forEach(function (slide, i) {
        const active = i === index;
        slide.classList.toggle('is-active', active);
        if (active) {
          slide.removeAttribute('hidden');
        } else {
          slide.setAttribute('hidden', '');
        }
      });

      dots.forEach(function (dot, i) {
        const active = i === index;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-selected', active ? 'true' : 'false');
      });
    };

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        const i = parseInt(dot.getAttribute('data-index') || '0', 10);
        show(i);
      });
    });

    root.addEventListener(
      'touchstart',
      function (event) {
        if (!event.changedTouches || !event.changedTouches[0]) {
          return;
        }
        touchStartX = event.changedTouches[0].clientX;
      },
      { passive: true }
    );

    root.addEventListener(
      'touchend',
      function (event) {
        if (!event.changedTouches || !event.changedTouches[0]) {
          return;
        }
        const dx = event.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) < 40) {
          return;
        }
        show(index + (dx < 0 ? 1 : -1));
      },
      { passive: true }
    );
  });

  /**
   * Been & Seen article — three-image mobile carousel dots.
   */
  document.querySelectorAll('[data-bs-triple]').forEach(function (root) {
    const track = root.querySelector('[data-bs-triple-track]');
    const dots = Array.prototype.slice.call(root.querySelectorAll('[data-bs-triple-dot]'));
    const items = track
      ? Array.prototype.slice.call(track.querySelectorAll('.ts-bs-article__triple-item'))
      : [];

    if (!track || dots.length < 2 || items.length < 2) {
      return;
    }

    const setActive = function (index) {
      dots.forEach(function (dot, i) {
        const active = i === index;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-selected', active ? 'true' : 'false');
      });
    };

    const syncFromScroll = function () {
      const scrollLeft = track.scrollLeft;
      let nearest = 0;
      let nearestDist = Infinity;

      items.forEach(function (item, i) {
        const dist = Math.abs(item.offsetLeft - scrollLeft);
        if (dist < nearestDist) {
          nearestDist = dist;
          nearest = i;
        }
      });

      setActive(nearest);
    };

    track.addEventListener('scroll', syncFromScroll, { passive: true });

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        const i = parseInt(dot.getAttribute('data-index') || '0', 10);
        const target = items[i];
        if (!target) {
          return;
        }
        track.scrollTo({ left: target.offsetLeft, behavior: 'smooth' });
        setActive(i);
      });
    });
  });

  /**
   * Subscribe popup — nav Subscribe + optional first-visit auto-open.
   */
  (function initSubscribePopup() {
    const popup = document.querySelector('[data-subscribe-popup]');
    if (!popup) {
      return;
    }

    const storageKey = 'ts_subscribe_popup_seen';
    const openers = document.querySelectorAll('[data-subscribe-open]');
    const closers = popup.querySelectorAll('[data-subscribe-close]');
    let lastFocus = null;

    const isOpen = function () {
      return popup.classList.contains('is-open');
    };

    const markSeen = function () {
      try {
        window.localStorage.setItem(storageKey, '1');
      } catch (err) {
        // Ignore private-mode / blocked storage.
      }
    };

    const openPopup = function (fromAuto) {
      if (isOpen()) {
        return;
      }
      lastFocus = document.activeElement;
      popup.hidden = false;
      // Force reflow so opacity transition runs.
      void popup.offsetWidth;
      popup.classList.add('is-open');
      popup.setAttribute('aria-hidden', 'false');
      document.documentElement.classList.add('overflow-hidden');

      if (typeof window.tsCloseMobileMenu === 'function') {
        window.tsCloseMobileMenu();
      }

      const closeBtn = popup.querySelector('[data-subscribe-close]');
      if (closeBtn && typeof closeBtn.focus === 'function') {
        closeBtn.focus();
      }

      if (fromAuto) {
        markSeen();
      }

      enhanceNewsletterCreateSend();
    };

    const closePopup = function () {
      if (!isOpen()) {
        return;
      }
      popup.classList.remove('is-open');
      popup.setAttribute('aria-hidden', 'true');
      document.documentElement.classList.remove('overflow-hidden');
      markSeen();

      window.setTimeout(function () {
        if (!isOpen()) {
          popup.hidden = true;
        }
      }, 300);

      if (lastFocus && typeof lastFocus.focus === 'function') {
        lastFocus.focus();
      }
    };

    openers.forEach(function (btn) {
      btn.addEventListener('click', function (event) {
        event.preventDefault();
        openPopup(false);
      });
    });

    closers.forEach(function (el) {
      el.addEventListener('click', function (event) {
        event.preventDefault();
        closePopup();
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && isOpen()) {
        event.preventDefault();
        closePopup();
      }
    });

    const allowFirstVisit = popup.getAttribute('data-first-visit') === '1';
    const delay = parseInt(popup.getAttribute('data-delay') || '2000', 10);

    if (allowFirstVisit) {
      let seen = false;
      try {
        seen = window.localStorage.getItem(storageKey) === '1';
      } catch (err) {
        seen = false;
      }

      if (!seen) {
        window.setTimeout(function () {
          if (!seen && !isOpen()) {
            openPopup(true);
          }
        }, isNaN(delay) ? 2000 : delay);
      }
    }
  })();

  /**
   * Keep the header available on scroll: hide it while scrolling down,
   * and show it again as soon as the page moves up.
   */
  const header = document.querySelector('header.ts-header');
  if (header) {
    let lastY = window.scrollY;
    let downDistance = 0;
    let ticking = false;

    const menuIsOpen = function () {
      const toggle = document.querySelector('[data-menu-toggle]');
      return Boolean(toggle && toggle.getAttribute('aria-expanded') === 'true');
    };

    const updateHeaderScroll = function () {
      const y = window.scrollY;
      const delta = y - lastY;

      if (menuIsOpen() || y <= 12) {
        header.classList.remove('is-nav-hidden');
        header.classList.remove('is-scrolled');
        downDistance = 0;
      } else if (delta < 0) {
        // Solid bar is only for scrolling back up.
        header.classList.add('is-scrolled');
        header.classList.remove('is-nav-hidden');
        downDistance = 0;
      } else if (delta > 0) {
        downDistance += delta;
        if (downDistance > 8) {
          header.classList.add('is-nav-hidden');
        }
      }

      lastY = y;
      ticking = false;
    };

    if (window.scrollY > 12) {
      header.classList.add('is-scrolled');
    }

    updateHeaderScroll();
    window.addEventListener(
      'scroll',
      function () {
        if (!ticking) {
          window.requestAnimationFrame(updateHeaderScroll);
          ticking = true;
        }
      },
      { passive: true }
    );

    header.addEventListener('focusin', function () {
      header.classList.remove('is-nav-hidden');
      if (window.scrollY > 12) {
        header.classList.add('is-scrolled');
      }
    });
  }
})();

/**
 * Reveal the rest of a listing after View all.
 */
(function () {
  document.querySelectorAll('[data-view-all]').forEach(function (button) {
    button.addEventListener('click', function () {
      const root = button.closest('[data-view-all-root]');
      if (!root) {
        return;
      }

      root.querySelectorAll('[data-view-all-item]').forEach(function (item) {
        item.classList.remove('is-view-all-hidden');
        item.removeAttribute('hidden');
      });

      button.setAttribute('aria-expanded', 'true');
      const wrap = button.closest('.ts-view-all');
      if (wrap) {
        wrap.hidden = true;
      } else {
        button.hidden = true;
      }
    });
  });
})();
