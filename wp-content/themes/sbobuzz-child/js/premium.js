/**
 * SBO Buzz — Premium agency interactions
 * Lightweight: sticky header, reveal animations, mobile nav polish.
 */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function onReady(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  /* ---------- Sticky header ---------- */
  function initStickyHeader() {
    var header = document.querySelector('.sbo-header, .header');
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

  /* ---------- Mobile nav polish ---------- */
  function initMobileNav() {
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.querySelector('#site-navigation');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      nav.classList.toggle('toggled');
      document.body.classList.toggle('sbo-nav-open', !expanded);
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('toggled')) {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('toggled');
        document.body.classList.remove('sbo-nav-open');
      }
    });

    // Submenu accordion on mobile
    var parents = nav.querySelectorAll('.menu-item-has-children > a');
    parents.forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth > 900) return;
        var parent = link.parentElement;
        var submenu = parent.querySelector('.sub-menu');
        if (!submenu) return;
        // Allow navigation if already open and clicking again toward destination
        if (!parent.classList.contains('sbo-submenu-open')) {
          e.preventDefault();
          parent.classList.add('sbo-submenu-open');
        }
      });
    });
  }

  /* ---------- Scroll reveals ---------- */
  function initReveals() {
    if (prefersReduced) {
      document.querySelectorAll('.elementor-top-section, .sbo-reveal').forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var targets = document.querySelectorAll(
      '.elementor-24 > .elementor-section,' +
      '.elementor-top-section,' +
      'article.post,' +
      '.sbo-reveal'
    );

    if (!('IntersectionObserver' in window) || !targets.length) {
      targets.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    targets.forEach(function (el) {
      el.classList.add('sbo-reveal');
    });

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    targets.forEach(function (el) { observer.observe(el); });
  }

  /* ---------- Image hover polish ---------- */
  function initImageFrames() {
    document.querySelectorAll(
      '.elementor-widget-image img, .post-thumbnail img, .attachment-post-thumbnail'
    ).forEach(function (img) {
      var wrap = img.closest('.elementor-widget-container, .post-thumbnail');
      if (wrap) wrap.classList.add('sbo-media');
    });
  }

  onReady(function () {
    initStickyHeader();
    initMobileNav();
    initReveals();
    initImageFrames();
  });
})();
