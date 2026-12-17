// Merch Kampus - skrip kecil: tema gelap/terang dan toast.
(function () {
  var KEY = 'merch-theme';

  function getTheme() {
    try { return localStorage.getItem(KEY); } catch (e) { return null; }
  }
  function setTheme(theme) {
    document.documentElement.setAttribute('data-bs-theme', theme);
    try { localStorage.setItem(KEY, theme); } catch (e) { /* abaikan */ }
    document.querySelectorAll('[data-theme-toggle] i').forEach(function (icon) {
      icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
    });
  }

  var saved = getTheme();
  var preferDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  setTheme(saved || (preferDark ? 'dark' : 'light'));

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-theme-toggle]');
    if (!button) return;
    var current = document.documentElement.getAttribute('data-bs-theme');
    setTheme(current === 'dark' ? 'light' : 'dark');
  });

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toast').forEach(function (el) {
      new bootstrap.Toast(el, { delay: 4000 }).show();
    });
  });
})();
