document.addEventListener('DOMContentLoaded', () => {
  // Menu Mobile (fecha ao clicar fora, em um link ou pressionar ESC)
  const toggleBtn = document.getElementById('menu-toggle');
  const nav = document.getElementById('main-nav');

  if (toggleBtn && nav) {
    const closeMenu = () => {
      toggleBtn.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
    };

    toggleBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open', !open);
    });

    nav.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', closeMenu);
    });

    document.addEventListener('click', (e) => {
      if (nav.classList.contains('is-open') && !nav.contains(e.target) && !toggleBtn.contains(e.target)) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        closeMenu();
      }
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

  // Régua interativa "Seu ano com a IS"
  const yearSteps = document.querySelectorAll('.year-step');
  if (yearSteps.length) {
    const activateStep = (target) => {
      yearSteps.forEach((step) => step.classList.remove('year-step--active'));
      target.classList.add('year-step--active');
    };
    yearSteps.forEach((step) => {
      step.addEventListener('mouseenter', () => activateStep(step));
      step.addEventListener('click', () => activateStep(step));
    });
  }

  // Formulário de contato: envia para enviar.php e só confirma se o servidor aceitar
  const form = document.getElementById('contact-form');
  const feedback = document.getElementById('contact-feedback');
  const submitBtn = document.getElementById('submit-btn');

  if (form && feedback) {
    const showFeedback = (msg, isError) => {
      feedback.textContent = msg;
      feedback.classList.toggle('form-error', Boolean(isError));
      feedback.removeAttribute('hidden');
    };

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nome = document.getElementById('nome').value.trim();
      const originalLabel = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando…';
      }

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { Accept: 'application/json' }
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || !data.ok) {
          throw new Error(data.erro || 'Falha no envio');
        }
        showFeedback(`Obrigado, ${nome || 'gestor(a)'}. Recebemos seu contato e um consultor da IS Interseller retornará em breve.`, false);
        form.reset();
      } catch (err) {
        showFeedback('Não foi possível enviar agora. Tente novamente ou fale conosco pelo WhatsApp (11) 97494-3297 ou pelo telefone (11) 3297-1111.', true);
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalLabel;
        }
      }
    });
  }
});
