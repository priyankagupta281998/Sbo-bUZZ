/**
 * Homepage fancy interactions — light parallax + hero polish
 */
(function () {
  'use strict';

  if (!document.body.classList.contains('page-home')) return;

  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function onReady(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  function initParallax() {
    if (prefersReduced) return;
    var media = document.querySelector('[data-parallax]');
    if (!media) return;

    var ticking = false;
    function update() {
      var y = window.scrollY;
      if (y < window.innerHeight) {
        media.style.transform = 'translate3d(0,' + (y * 0.22) + 'px,0)';
      }
      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(update);
        ticking = true;
      }
    }, { passive: true });
  }

  function initMagneticButtons() {
    if (prefersReduced || window.matchMedia('(pointer: coarse)').matches) return;
    var buttons = document.querySelectorAll('.sbo-hero__actions .sbo-btn, .sbo-final-cta__actions .sbo-btn');
    buttons.forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var rect = btn.getBoundingClientRect();
        var x = e.clientX - rect.left - rect.width / 2;
        var y = e.clientY - rect.top - rect.height / 2;
        btn.style.transform = 'translate(' + (x * 0.12) + 'px,' + (y * 0.18) + 'px)';
      });
      btn.addEventListener('mouseleave', function () {
        btn.style.transform = '';
      });
    });
  }

  onReady(function () {
    initParallax();
    initMagneticButtons();
  });
})();
