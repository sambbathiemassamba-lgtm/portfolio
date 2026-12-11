document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('js');

  // Animations progressives, avec solution de repli pour les anciens navigateurs.
  const sections = document.querySelectorAll('.section');
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.06 });
    sections.forEach(section => {
      section.classList.add('reveal');
      revealObserver.observe(section);
    });
  }

  const button = document.querySelector('.menu-btn');
  const menu = document.getElementById('menu');
  if (button && menu) {
    const setMenu = open => {
      menu.classList.toggle('open', open);
      button.setAttribute('aria-expanded', String(open));
      button.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
      button.innerHTML = open ? '× <span>Fermer</span>' : '☰ <span>Menu</span>';
    };
    button.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
    menu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenu(false)));
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && menu.classList.contains('open')) {
        setMenu(false);
        button.focus();
      }
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 860) setMenu(false);
    });

    if ('IntersectionObserver' in window) {
      const links = [...menu.querySelectorAll('a')];
      const activeObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            links.forEach(link => {
              if (link.getAttribute('href') === '#' + entry.target.id) {
                link.setAttribute('aria-current', 'location');
              } else {
                link.removeAttribute('aria-current');
              }
            });
          }
        });
      }, { rootMargin: '-35% 0px -55% 0px' });
      links.forEach(link => {
        const target = document.querySelector(link.getAttribute('href'));
        if (target) activeObserver.observe(target);
      });
    }
  }

  // La validation JavaScript complète toujours la validation PHP côté serveur.
  const form = document.getElementById('contact-form');
  if (form) {
    const rules = {
      name: value => value.trim() ? '' : 'Indiquez votre nom.',
      email: value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) ? '' : 'Indiquez une adresse e-mail valide.',
      message: value => value.trim().length >= 10 ? '' : 'Le message doit contenir au moins 10 caractères.'
    };
    form.addEventListener('submit', event => {
      let valid = true;
      let firstInvalid = null;
      Object.entries(rules).forEach(([key, validate]) => {
        const field = form.elements[key];
        const error = document.getElementById('err-' + key);
        const message = validate(field.value);
        if (error) error.textContent = message;
        field.setAttribute('aria-invalid', String(Boolean(message)));
        if (message) {
          valid = false;
          firstInvalid ||= field;
        }
      });
      if (!valid) {
        event.preventDefault();
        firstInvalid?.focus();
      }
    });
  }
});
