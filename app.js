document.addEventListener('DOMContentLoaded', () => {
  // Menu Mobile
  const toggleBtn = document.getElementById('menu-toggle');
  const nav = document.getElementById('main-nav');

  if (toggleBtn && nav) {
    toggleBtn.addEventListener('click', () => {
      const open = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open', !open);
    });

    nav.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => {
        toggleBtn.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
      });
    });
  }

  // Expansor discreto de demais seguros (mantém a home limpa)
  const drawerBtn = document.getElementById('toggle-more-lines');
  const drawer = document.getElementById('more-lines-drawer');

  if (drawerBtn && drawer) {
    drawerBtn.addEventListener('click', () => {
      const isHidden = drawer.hasAttribute('hidden');
      if (isHidden) {
        drawer.removeAttribute('hidden');
        drawerBtn.textContent = 'Ocultar lista completa ↑';
        drawerBtn.setAttribute('aria-expanded', 'true');
      } else {
        drawer.setAttribute('hidden', '');
        drawerBtn.textContent = 'Ver todos os ramos atendidos ↓';
        drawerBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Formulário enxuto de contato
  const form = document.getElementById('contact-form');
  const feedback = document.getElementById('contact-feedback');

  if (form && feedback) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const nome = document.getElementById('nome').value.trim();
      feedback.textContent = `Obrigado, ${nome || 'gestor(a)'}. Recebemos seu contato e um consultor da IS Interseller retornará em breve.`;
      feedback.removeAttribute('hidden');
      form.reset();
    });
  }
});
