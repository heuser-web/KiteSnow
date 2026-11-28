/**
 * Kite Snow theme behaviour. No dependencies.
 *   1. Swap `no-js` for `js` so reveal styles only hide what JS will show again.
 *   2. Header shadow once the page scrolls.
 *   3. Mobile menu with Escape, outside-click and resize handling.
 *   4. Scroll reveals, skipped entirely under reduced motion.
 */
(function () {
  'use strict';

  var body = document.body;
  body.classList.remove('no-js');
  body.classList.add('js');

  /* 2. Header */
  var header = document.getElementById('ks-header');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-stuck', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* 3. Mobile menu */
  var burger = document.getElementById('ks-burger');
  var nav = document.getElementById('ks-nav');
  function setNav(open) {
    if (!burger || !nav) return;
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    nav.classList.toggle('is-open', open);
  }
  if (burger && nav) {
    burger.addEventListener('click', function () {
      setNav(burger.getAttribute('aria-expanded') !== 'true');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && burger.getAttribute('aria-expanded') === 'true') {
        setNav(false);
        burger.focus();
      }
    });
    document.addEventListener('click', function (e) {
      if (burger.getAttribute('aria-expanded') === 'true' && !nav.contains(e.target) && !burger.contains(e.target)) {
        setNav(false);
      }
    });
    var wide = window.matchMedia('(min-width: 901px)');
    var onWide = function (e) { if (e.matches) setNav(false); };
    if (wide.addEventListener) wide.addEventListener('change', onWide);
    window.addEventListener('pageshow', function (e) { if (e.persisted) setNav(false); });
  }

  /* 4. Reveals */
  var items = document.querySelectorAll('.ks-reveal');
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!items.length) return;
  if (reduced || !('IntersectionObserver' in window)) {
    items.forEach(function (el) { el.classList.add('is-in'); });
    return;
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
  items.forEach(function (el, i) {
    el.style.transitionDelay = Math.min(i % 4, 3) * 70 + 'ms';
    io.observe(el);
  });
  // Failsafe: never leave content hidden.
  window.setTimeout(function () { items.forEach(function (el) { el.classList.add('is-in'); }); }, 2500);
})();
