// Menu mobile: mesmo comportamento do site institucional
document.addEventListener('DOMContentLoaded', function () {
  var toggleBtn = document.getElementById('menu-toggle');
  var nav = document.getElementById('main-nav');
  if (!toggleBtn || !nav) return;

  function closeMenu() {
    toggleBtn.setAttribute('aria-expanded', 'false');
    nav.classList.remove('is-open');
  }

  toggleBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    var open = toggleBtn.getAttribute('aria-expanded') === 'true';
    toggleBtn.setAttribute('aria-expanded', String(!open));
    nav.classList.toggle('is-open', !open);
  });

  nav.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', closeMenu);
  });

  document.addEventListener('click', function (e) {
    if (nav.classList.contains('is-open') && !nav.contains(e.target) && !toggleBtn.contains(e.target)) {
      closeMenu();
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) closeMenu();
  });
});
