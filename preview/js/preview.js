/**
 * SBO Buzz — Premium preview interactions
 * Sticky header, mobile nav, scroll reveals.
 */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function onReady(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  function initStickyHeader() {
    var header = document.querySelector('.sbo-header');
    if (!header) return;

    var threshold = 24;
    var ticking = false;

    function update() {
      if (window.scrollY > threshold) {
        header.classList.add('is-scrolled');
        document.body.classList.add('sbo-header-stuck');
      } else {
        header.classList.remove('is-scrolled');
        document.body.classList.remove('sbo-header-stuck');
      }
      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(update);
        ticking = true;
      }
    }, { passive: true });

    update();
  }

  function initMobileNav() {
    var toggle = document.querySelector('.sbo-nav__toggle');
    var nav = document.querySelector('#site-navigation');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      nav.classList.toggle('toggled');
      document.body.classList.toggle('sbo-nav-open', !expanded);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('toggled')) {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('toggled');
        document.body.classList.remove('sbo-nav-open');
      }
    });

    var parents = nav.querySelectorAll('.menu-item-has-children > a');
    parents.forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth > 900) return;
        var parent = link.parentElement;
        var submenu = parent.querySelector('.sub-menu');
        if (!submenu) return;
        if (!parent.classList.contains('sbo-submenu-open')) {
          e.preventDefault();
          parent.classList.add('sbo-submenu-open');
        }
      });
    });
  }

  function initReveals() {
    var targets = document.querySelectorAll('.sbo-reveal');

    if (prefersReduced || !('IntersectionObserver' in window) || !targets.length) {
      targets.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    targets.forEach(function (el) {
      observer.observe(el);
    });
  }

  onReady(function () {
    initStickyHeader();
    initMobileNav();
    initReveals();
  });
})();
