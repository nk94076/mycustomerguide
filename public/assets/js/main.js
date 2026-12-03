(function () {
  'use strict';

  // Mobile menu
  var menuBtn = document.getElementById('menu-toggle');
  var nav = document.getElementById('main-nav');
  if (menuBtn && nav) {
    menuBtn.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    });
  }

  // Categories dropdown (click for touch / keyboard)
  document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
    var btn = dd.querySelector('.nav-drop-btn');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = dd.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.nav-dropdown.open').forEach(function (dd) {
      if (window.innerWidth > 920) dd.classList.remove('open');
    });
  });

  // Header search toggle
  var sBtn = document.getElementById('search-toggle');
  var sBox = document.getElementById('header-search');
  if (sBtn && sBox) {
    sBtn.addEventListener('click', function () {
      var hidden = sBox.hasAttribute('hidden');
      if (hidden) { sBox.removeAttribute('hidden'); sBox.querySelector('input').focus(); }
      else { sBox.setAttribute('hidden', ''); }
      sBtn.setAttribute('aria-expanded', hidden ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') sBox.setAttribute('hidden', '');
    });
  }

  // Back to top
  var top = document.getElementById('back-to-top');
  if (top) {
    window.addEventListener('scroll', function () {
      top.classList.toggle('show', window.scrollY > 700);
    }, { passive: true });
  }

  // Highlight current section in table of contents
  var tocLinks = document.querySelectorAll('.post-aside .toc a');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var map = {};
    tocLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting && map[en.target.id]) {
          tocLinks.forEach(function (a) { a.classList.remove('active'); });
          map[en.target.id].classList.add('active');
        }
      });
    }, { rootMargin: '-80px 0px -70% 0px' });
    Object.keys(map).forEach(function (id) {
      var el = document.getElementById(id);
      if (el) obs.observe(el);
    });
  }
})();
