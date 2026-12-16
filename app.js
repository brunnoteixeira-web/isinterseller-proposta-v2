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
        // Avisa o Google Tag Manager que um contato foi enviado (para medir conversões)
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'formulario_contato_enviado' });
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
  // Artigos recentes do blog: busca os 3 mais recentes no WordPress.
  // Se a busca falhar, os 3 artigos escritos no HTML continuam na página.
  const blogGrid = document.getElementById('blog-grid');

  if (blogGrid && blogGrid.dataset.api && 'fetch' in window) {
    const GENERIC = ['blog', 'uncategorized', 'sem-categoria'];
    const MONTHS = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];

    const toText = (html) => new DOMParser().parseFromString(html || '', 'text/html').body.textContent.trim();
    const isSafeUrl = (url) => typeof url === 'string' && /^https:\/\//.test(url);
    const el = (tag, className, text) => {
      const node = document.createElement(tag);
      if (className) node.className = className;
      if (text) node.textContent = text;
      return node;
    };

    const buildCard = (post) => {
      const title = toText(post.title && post.title.rendered);
      const link = post.link;
      if (!title || !isSafeUrl(link)) return null;

      let excerpt = toText(post.excerpt && post.excerpt.rendered).replace(/\s*\[(…|&hellip;|\.\.\.)\]\s*$/, '…');
      if (excerpt.length > 150) excerpt = excerpt.slice(0, 147).replace(/\s+\S*$/, '') + '…';

      const embedded = post._embedded || {};
      const terms = (embedded['wp:term'] && embedded['wp:term'][0]) || [];
      const category = terms.find((t) => t && !GENERIC.includes(t.slug) && t.name && t.name.toLowerCase() !== 'blog');
      const media = embedded['wp:featuredmedia'] && embedded['wp:featuredmedia'][0];
      const sizes = (media && media.media_details && media.media_details.sizes) || {};
      const imageUrl = (sizes.medium_large || sizes.large || sizes.full || {}).source_url || (media && media.source_url);

      const date = new Date(post.date);
      const dateText = isNaN(date) ? '' : `${String(date.getDate()).padStart(2, '0')} ${MONTHS[date.getMonth()]} ${date.getFullYear()}`;

      const card = el('article', 'blog-card blog-card--media');
      const hasImage = isSafeUrl(imageUrl);
      const thumb = el('a', 'blog-card__thumb' + (hasImage ? '' : ' blog-card__thumb--fallback'));
      thumb.href = link;
      thumb.target = '_blank';
      thumb.rel = 'noopener';
      thumb.tabIndex = -1;
      thumb.setAttribute('aria-hidden', 'true');
      const img = el('img');
      img.alt = '';
      img.loading = 'lazy';
      img.decoding = 'async';
      if (hasImage) {
        img.src = imageUrl;
        img.width = 720;
        img.height = 405;
        // Garante a proporção mesmo se o navegador estiver com um styles.css antigo em cache
        img.style.cssText = 'width:100%;height:100%;aspect-ratio:16/9;object-fit:cover;display:block;';
      } else {
        img.src = 'assets/logo-is.png';
        img.width = 140;
        img.height = 20;
      }
      thumb.appendChild(img);
      card.appendChild(thumb);

      const body = el('div', 'blog-card__body');
      const meta = [category && toText(category.name), dateText].filter(Boolean).join(' • ');
      if (meta) body.appendChild(el('div', 'blog-card__meta', meta));
      const h3 = el('h3', 'blog-card__title');
      const titleLink = el('a', '', title);
      titleLink.href = link;
      titleLink.target = '_blank';
      titleLink.rel = 'noopener';
      h3.appendChild(titleLink);
      body.appendChild(h3);
      if (excerpt) body.appendChild(el('p', 'blog-card__excerpt', excerpt));
      card.appendChild(body);

      const more = el('a', 'blog-card__link', 'Ler artigo →');
      more.href = link;
      more.target = '_blank';
      more.rel = 'noopener';
      card.appendChild(more);
      return card;
    };

    const loadPosts = async () => {
      const controller = new AbortController();
      const timer = setTimeout(() => controller.abort(), 8000);
      try {
        const url = `${blogGrid.dataset.api}?per_page=3&_embed=wp:featuredmedia,wp:term&_fields=link,title,excerpt,date,_links,_embedded`;
        const response = await fetch(url, { signal: controller.signal, headers: { Accept: 'application/json' } });
        if (!response.ok) return;
        const posts = await response.json();
        if (!Array.isArray(posts) || !posts.length) return;
        const cards = posts.map(buildCard).filter(Boolean);
        if (cards.length) blogGrid.replaceChildren(...cards);
      } catch (err) {
        // Mantém os artigos de reserva.
      } finally {
        clearTimeout(timer);
      }
    };

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        if (entries.some((e) => e.isIntersecting)) {
          observer.disconnect();
          loadPosts();
        }
      }, { rootMargin: '800px 0px' });
      observer.observe(blogGrid);
    } else {
      loadPosts();
    }
  }
});
