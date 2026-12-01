(function () {
  'use strict';

  function parseOptions(container) {
    try {
      return JSON.parse(container.getAttribute('data-tfsel-options') || '{}');
    } catch (e) {
      return {};
    }
  }

  function animationFrames(type) {
    switch (type) {
      case 'slide-left':
        return [{ opacity: 0, transform: 'translate3d(-70px,0,0)' }, { opacity: 1, transform: 'translate3d(0,0,0)' }];
      case 'slide-right':
        return [{ opacity: 0, transform: 'translate3d(70px,0,0)' }, { opacity: 1, transform: 'translate3d(0,0,0)' }];
      case 'zoom':
        return [{ opacity: 0, transform: 'scale(.88)' }, { opacity: 1, transform: 'scale(1)' }];
      case 'clip-left':
        return [{ opacity: 0, clipPath: 'inset(0 100% 0 0)', transform: 'translate3d(-24px,0,0)' }, { opacity: 1, clipPath: 'inset(0 0 0 0)', transform: 'translate3d(0,0,0)' }];
      case 'fade-up':
      default:
        return [{ opacity: 0, transform: 'translate3d(0,48px,0)' }, { opacity: 1, transform: 'translate3d(0,0,0)' }];
    }
  }

  function forceAnimate(swiper, container, options) {
    if (!swiper || !swiper.slides || !swiper.slides.length) return;

    var duration = Math.max(180, parseInt(options.contentSpeed || options.speed || 800, 10));
    var type = options.animation || 'fade-up';
    var active = swiper.slides[swiper.activeIndex];
    if (!active) return;

    container.classList.add('tfsel-force-motion');

    container.querySelectorAll('.tfsel-animated-content').forEach(function (el) {
      if (el._tfselAnimation && typeof el._tfselAnimation.cancel === 'function') {
        el._tfselAnimation.cancel();
      }
      el.style.opacity = '';
      el.style.transform = '';
      el.style.clipPath = '';
      el.style.animation = 'none';
    });

    var content = active.querySelector('.tfsel-animated-content');
    if (content && type !== 'none') {
      if (typeof content.animate === 'function') {
        content._tfselAnimation = content.animate(animationFrames(type), {
          duration: duration,
          easing: options.easing || 'cubic-bezier(.22,.61,.36,1)',
          fill: 'both'
        });
      } else {
        var fallback = type === 'slide-left' ? 'tfselFallbackSlideLeft' :
          type === 'slide-right' ? 'tfselFallbackSlideRight' :
          type === 'zoom' ? 'tfselFallbackZoom' : 'tfselFallbackFadeUp';
        content.style.animation = fallback + ' ' + duration + 'ms cubic-bezier(.22,.61,.36,1) both !important';
      }
    }

    var media = active.querySelector('.tfsel-animated-media');
    if (media && typeof media.animate === 'function') {
      if (media._tfselAnimation && typeof media._tfselAnimation.cancel === 'function') {
        media._tfselAnimation.cancel();
      }
      media._tfselAnimation = media.animate(
        [{ opacity: 0.84, filter: 'saturate(.88)' }, { opacity: 1, filter: 'saturate(1)' }],
        { duration: Math.max(duration + 500, 900), easing: 'cubic-bezier(.2,.65,.3,1)', fill: 'both' }
      );
    }
  }

  function initSlider(container) {
    if (!container || typeof window.Swiper === 'undefined') return;

    if (container.tfselSwiper && typeof container.tfselSwiper.destroy === 'function') {
      try { container.tfselSwiper.destroy(true, true); } catch (e) {}
    }

    var options = parseOptions(container);
    var nextEl = container.querySelector('.tfsel-next');
    var prevEl = container.querySelector('.tfsel-prev');
    var paginationEl = container.querySelector('.tfsel-pagination');
    var template = parseInt(options.template || 1, 10);

    var config = {
      loop: !!options.loop,
      speed: Math.max(100, parseInt(options.speed || 800, 10)),
      grabCursor: options.grabCursor !== false,
      observer: true,
      observeParents: true,
      watchOverflow: true,
      keyboard: { enabled: !!options.keyboard, onlyInViewport: true },
      navigation: nextEl && prevEl ? { nextEl: nextEl, prevEl: prevEl } : undefined,
      pagination: paginationEl ? { el: paginationEl, clickable: true } : undefined,
      on: {
        init: function () { forceAnimate(this, container, options); },
        slideChangeTransitionStart: function () { forceAnimate(this, container, options); },
        setTransition: function (speed) {
          if (speed > 0) {
            var wrapper = container.querySelector('.swiper-wrapper');
            if (wrapper) wrapper.style.setProperty('transition-duration', speed + 'ms', 'important');
            container.querySelectorAll('.swiper-slide').forEach(function (slide) {
              slide.style.setProperty('transition-duration', speed + 'ms', 'important');
            });
          }
        }
      }
    };

    if (options.effect === 'fade') {
      config.effect = 'fade';
      config.fadeEffect = { crossFade: true };
    }

    if (options.autoplay) {
      config.autoplay = {
        delay: Math.max(500, parseInt(options.autoplayDelay || 5000, 10)),
        disableOnInteraction: false
      };
    }

    if (template === 2) {
      config.watchSlidesProgress = true;
      config.on.progress = function () {
        var swiper = this;
        var offset = parseFloat(options.parallax || 0.7);
        for (var i = 0; i < swiper.slides.length; i++) {
          var inner = swiper.slides[i].querySelector('.slide-inner');
          if (!inner) continue;
          var progress = swiper.slides[i].progress || 0;
          inner.style.transform = 'translate3d(' + (progress * swiper.width * offset) + 'px,0,0) scale(1.03)';
        }
      };
      var baseSetTransition = config.on.setTransition;
      config.on.setTransition = function (speed) {
        baseSetTransition.call(this, speed);
        if (speed > 0) {
          for (var i = 0; i < this.slides.length; i++) {
            var inner = this.slides[i].querySelector('.slide-inner');
            if (inner) inner.style.setProperty('transition-duration', speed + 'ms', 'important');
          }
        }
      };
    }

    var swiper = new window.Swiper(container, config);
    container.tfselSwiper = swiper;

    if (options.autoplay && options.pauseOnHover && swiper.autoplay) {
      container.addEventListener('mouseenter', function () {
        if (swiper.autoplay && swiper.autoplay.running) swiper.autoplay.stop();
      });
      container.addEventListener('mouseleave', function () {
        if (swiper.autoplay && !swiper.autoplay.running) swiper.autoplay.start();
      });
    }
  }

  function initWithin(scope) {
    var root = scope && scope.nodeType ? scope : document;
    root.querySelectorAll('.tfsel-slider-container[data-tfsel-options]').forEach(initSlider);
  }

  function bindElementorHooks() {
    if (!window.elementorFrontend || !window.elementorFrontend.hooks) return;
    [1, 2, 3, 4].forEach(function (number) {
      window.elementorFrontend.hooks.addAction(
        'frontend/element_ready/touch-fashion-slider-hero-slider-' + number + '.default',
        function ($scope) {
          initWithin($scope && $scope[0] ? $scope[0] : document);
        }
      );
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initWithin(document); });
  } else {
    initWithin(document);
  }

  window.addEventListener('elementor/frontend/init', bindElementorHooks);
})();
