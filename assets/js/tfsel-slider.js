(function ($) {
  'use strict';

  const initialized = new WeakMap();

  function parseSettings(root) {
    const defaults = {
      effect: 'slide',
      direction: 'horizontal',
      speed: 800,
      loop: false,
      autoplay: false,
      autoplayDelay: 5000,
      pauseOnHover: true,
      disableOnInteraction: false,
      keyboard: true,
      mousewheel: false,
      touch: true,
      grabCursor: true,
      paginationType: 'bullets',
      isCards: false,
      centeredSlides: false,
      slidesPerView: 1,
      slidesPerViewTablet: 1,
      slidesPerViewMobile: 1,
      spaceBetween: 0,
      spaceBetweenTablet: 0,
      spaceBetweenMobile: 0,
      legacyParallax: false,
      forceMotion: true
    };

    try {
      const parsed = JSON.parse(root.getAttribute('data-settings') || '{}');
      return Object.assign({}, defaults, parsed || {});
    } catch (error) {
      return defaults;
    }
  }

  function number(value, fallback) {
    const parsed = Number(value);
    return Number.isFinite(parsed) ? parsed : fallback;
  }

  function updateCounter(root, swiper) {
    const current = root.querySelector('.tfsel-current');
    if (!current || !swiper) {
      return;
    }

    const index = typeof swiper.realIndex === 'number' ? swiper.realIndex : swiper.activeIndex || 0;
    current.textContent = String(index + 1).padStart(2, '0');
  }

  function setImportant(element, property, value) {
    if (element && element.style) {
      element.style.setProperty(property, value, 'important');
    }
  }

  function forceTransitionStyles(root, swiper, speed, settings) {
    if (!root || !settings.forceMotion) {
      return;
    }

    const duration = Math.max(100, number(speed, settings.speed || 800));
    root.classList.add('tfsel-force-motion');
    root.style.setProperty('--tfsel-force-speed', `${duration}ms`);

    const wrapper = (swiper && swiper.wrapperEl) || root.querySelector('.swiper-wrapper');
    setImportant(wrapper, 'transition-duration', `${duration}ms`);
    setImportant(wrapper, 'transition-property', 'transform');

    root.querySelectorAll('.swiper-slide').forEach(function (slide) {
      setImportant(slide, 'transition-duration', `${duration}ms`);
      if (settings.effect === 'fade') {
        setImportant(slide, 'transition-property', 'opacity, transform');
      }
    });

    root.querySelectorAll('.tfsel-content-panel').forEach(function (panel) {
      setImportant(panel, 'transition-duration', `${Math.max(350, duration)}ms`);
      setImportant(panel, 'transition-property', 'opacity, transform, clip-path');
    });

    root.querySelectorAll('.slide-inner').forEach(function (inner) {
      setImportant(inner, 'transition-duration', `${duration}ms`);
      setImportant(inner, 'transition-property', 'transform');
    });

    root.querySelectorAll('.slide-text, .hero-2-slide-text').forEach(function (content) {
      setImportant(content, 'transition-duration', `${Math.max(350, duration)}ms`);
      setImportant(content, 'transition-property', 'opacity, transform, right');
    });
  }

  function forcedContentKeyframes(root, element) {
    if (element.classList.contains('slide-text')) {
      return [
        { opacity: 0.15, transform: 'translate3d(90px, 0, 0)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0)' }
      ];
    }

    if (element.classList.contains('hero-2-slide-text')) {
      return [
        { opacity: 0.1, transform: 'translate3d(0, 44px, 0)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0)' }
      ];
    }

    if (root.classList.contains('tfsel-animation-fade-left')) {
      return [
        { opacity: 0.05, transform: 'translate3d(44px, 0, 0)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0)' }
      ];
    }

    if (root.classList.contains('tfsel-animation-zoom')) {
      return [
        { opacity: 0.05, transform: 'scale(0.94)' },
        { opacity: 1, transform: 'scale(1)' }
      ];
    }

    if (root.classList.contains('tfsel-animation-reveal')) {
      return [
        { opacity: 0.05, transform: 'translate3d(24px, 0, 0)', clipPath: 'inset(0 35% 0 0)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0)', clipPath: 'inset(0 0 0 0)' }
      ];
    }

    return [
      { opacity: 0.05, transform: 'translate3d(0, 34px, 0)' },
      { opacity: 1, transform: 'translate3d(0, 0, 0)' }
    ];
  }

  function animateActiveContent(root, swiper, speed, settings) {
    if (!root || !settings.forceMotion || !swiper) {
      return;
    }

    const activeSlide = swiper.slides && swiper.slides[swiper.activeIndex]
      ? swiper.slides[swiper.activeIndex]
      : root.querySelector('.swiper-slide-active');

    if (!activeSlide) {
      return;
    }

    const targets = activeSlide.querySelectorAll('.tfsel-content-panel, .slide-text, .hero-2-slide-text');
    targets.forEach(function (target) {
      if (target.tfselForcedAnimation && typeof target.tfselForcedAnimation.cancel === 'function') {
        target.tfselForcedAnimation.cancel();
      }

      if (typeof target.animate !== 'function') {
        target.classList.remove('playText');
        void target.offsetWidth;
        target.classList.add('playText');
        return;
      }

      target.tfselForcedAnimation = target.animate(
        forcedContentKeyframes(root, target),
        {
          duration: Math.max(420, Math.min(2200, number(speed, settings.speed || 800) + 260)),
          easing: 'cubic-bezier(0.22, 0.75, 0.2, 1)',
          fill: 'none'
        }
      );
    });
  }

  function createLegacyParallaxEvents(root) {
    if (!root.classList.contains('tfsel-hero-2')) {
      return {};
    }

    const interleaveOffset = 0.7;
    return {
      progress: function () {
        for (let i = 0; i < this.slides.length; i += 1) {
          const slide = this.slides[i];
          const inner = slide.querySelector('.slide-inner');
          if (!inner) {
            continue;
          }
          const innerTranslate = slide.progress * this.width * interleaveOffset;
          inner.style.transform = `translate3d(${innerTranslate}px, 0, 0)`;
        }
      },
      touchStart: function () {
        for (let i = 0; i < this.slides.length; i += 1) {
          this.slides[i].style.removeProperty('transition');
        }
      },
      setTransition: function (speed) {
        for (let i = 0; i < this.slides.length; i += 1) {
          const slide = this.slides[i];
          const inner = slide.querySelector('.slide-inner');
          setImportant(slide, 'transition-duration', `${Math.max(100, number(speed, 800))}ms`);
          if (inner) {
            setImportant(inner, 'transition-duration', `${Math.max(100, number(speed, 800))}ms`);
            setImportant(inner, 'transition-property', 'transform');
          }
        }
      }
    };
  }

  function buildConfig(root, settings) {
    const nextEl = root.querySelector('.tfsel-button-next, .swiper-button-next, .tfsel-swiper-button-next');
    const prevEl = root.querySelector('.tfsel-button-prev, .swiper-button-prev, .tfsel-swiper-button-prev');
    const paginationEl = root.querySelector('.tfsel-pagination, .swiper-pagination');
    const slideCount = root.querySelectorAll('.swiper-wrapper > .swiper-slide').length;
    const slidesPerView = number(settings.slidesPerView, 1);
    const canLoop = slideCount > Math.ceil(slidesPerView);
    const legacyEvents = createLegacyParallaxEvents(root);

    const config = {
      effect: settings.effect === 'fade' && !settings.isCards ? 'fade' : 'slide',
      direction: settings.direction === 'vertical' ? 'vertical' : 'horizontal',
      speed: Math.max(100, number(settings.speed, 800)),
      loop: Boolean(settings.loop && canLoop),
      rewind: Boolean(!settings.loop && slideCount > 1),
      allowTouchMove: Boolean(settings.touch),
      grabCursor: Boolean(settings.grabCursor),
      watchOverflow: true,
      observer: true,
      observeParents: true,
      watchSlidesProgress: true,
      keyboard: {
        enabled: Boolean(settings.keyboard),
        onlyInViewport: true
      },
      mousewheel: Boolean(settings.mousewheel)
        ? { forceToAxis: true, releaseOnEdges: true }
        : false,
      a11y: {
        enabled: true,
        prevSlideMessage: 'Previous slide',
        nextSlideMessage: 'Next slide',
        firstSlideMessage: 'This is the first slide',
        lastSlideMessage: 'This is the last slide'
      },
      on: {
        init: function () {
          root.classList.add('tfsel-is-ready');
          updateCounter(root, this);
          forceTransitionStyles(root, this, settings.speed, settings);
          window.requestAnimationFrame(() => animateActiveContent(root, this, settings.speed, settings));
        },
        progress: function () {
          if (typeof legacyEvents.progress === 'function') {
            legacyEvents.progress.call(this);
          }
        },
        touchStart: function () {
          if (typeof legacyEvents.touchStart === 'function') {
            legacyEvents.touchStart.call(this);
          }
          forceTransitionStyles(root, this, settings.speed, settings);
        },
        setTransition: function (speed) {
          if (typeof legacyEvents.setTransition === 'function') {
            legacyEvents.setTransition.call(this, speed);
          }
          forceTransitionStyles(root, this, speed, settings);
        },
        slideChangeTransitionStart: function () {
          forceTransitionStyles(root, this, settings.speed, settings);
          animateActiveContent(root, this, settings.speed, settings);
        },
        slideChange: function () {
          updateCounter(root, this);
        },
        resize: function () {
          updateCounter(root, this);
          forceTransitionStyles(root, this, settings.speed, settings);
        }
      }
    };

    if (settings.effect === 'fade' && !settings.isCards) {
      config.fadeEffect = { crossFade: true };
    }

    if (settings.autoplay && slideCount > 1) {
      config.autoplay = {
        delay: Math.max(1000, number(settings.autoplayDelay, 5000)),
        disableOnInteraction: Boolean(settings.disableOnInteraction),
        pauseOnMouseEnter: Boolean(settings.pauseOnHover)
      };
    }

    if (nextEl && prevEl) {
      config.navigation = { nextEl, prevEl };
    }

    if (paginationEl) {
      const allowedTypes = ['bullets', 'fraction', 'progressbar'];
      const type = allowedTypes.includes(settings.paginationType) ? settings.paginationType : 'bullets';
      config.pagination = {
        el: paginationEl,
        type,
        clickable: type === 'bullets'
      };
    }

    if (settings.isCards) {
      config.slidesPerView = slidesPerView;
      config.spaceBetween = number(settings.spaceBetween, 24);
      config.centeredSlides = Boolean(settings.centeredSlides);
      config.breakpoints = {
        0: {
          slidesPerView: number(settings.slidesPerViewMobile, 1.08),
          spaceBetween: number(settings.spaceBetweenMobile, 12)
        },
        768: {
          slidesPerView: number(settings.slidesPerViewTablet, 1.55),
          spaceBetween: number(settings.spaceBetweenTablet, 18)
        },
        1025: {
          slidesPerView,
          spaceBetween: number(settings.spaceBetween, 24)
        }
      };
    } else {
      config.slidesPerView = 1;
      config.spaceBetween = 0;
    }

    return config;
  }

  async function createSwiper(root, config) {
    const elementorSwiper = window.elementorFrontend &&
      window.elementorFrontend.utils &&
      window.elementorFrontend.utils.swiper;

    if (elementorSwiper) {
      const candidate = new elementorSwiper(root, config);
      return Promise.resolve(candidate);
    }

    if (window.Swiper) {
      return new window.Swiper(root, config);
    }

    return null;
  }

  async function initRoot(root) {
    if (!root || !root.querySelector('.swiper-wrapper')) {
      return;
    }

    const oldInstance = initialized.get(root) || root.swiper;
    if (oldInstance && typeof oldInstance.destroy === 'function') {
      oldInstance.destroy(true, true);
    }

    const settings = parseSettings(root);
    const config = buildConfig(root, settings);

    try {
      const swiper = await createSwiper(root, config);
      if (!swiper) {
        root.classList.add('tfsel-swiper-unavailable');
        return;
      }

      initialized.set(root, swiper);
      root.classList.remove('tfsel-swiper-unavailable');
      updateCounter(root, swiper);
      forceTransitionStyles(root, swiper, settings.speed, settings);

      if (settings.pauseOnHover && swiper.autoplay && !root.tfselHoverBound) {
        root.tfselHoverBound = true;
        root.addEventListener('mouseenter', function () {
          const current = initialized.get(root);
          if (current && current.autoplay && typeof current.autoplay.stop === 'function') {
            current.autoplay.stop();
          }
        });
        root.addEventListener('mouseleave', function () {
          const current = initialized.get(root);
          if (current && current.autoplay && typeof current.autoplay.start === 'function') {
            current.autoplay.start();
          }
        });
      }
    } catch (error) {
      root.classList.add('tfsel-swiper-unavailable');
      if (window.console && typeof window.console.warn === 'function') {
        window.console.warn('Touch Fashion Slider could not initialize.', error);
      }
    }
  }

  function initWithin(scope) {
    const container = scope && scope.querySelectorAll ? scope : document;
    const roots = container.matches && container.matches('[data-tfsel-slider]')
      ? [container]
      : Array.from(container.querySelectorAll('[data-tfsel-slider]'));

    roots.forEach(initRoot);
  }

  $(window).on('elementor/frontend/init', function () {
    const hooks = window.elementorFrontend && window.elementorFrontend.hooks;
    if (!hooks) {
      return;
    }

    const addHandler = function ($scope) {
      initWithin($scope && $scope[0] ? $scope[0] : $scope);
    };

    hooks.addAction('frontend/element_ready/touch-fashion-slider-pro.default', addHandler);
    hooks.addAction('frontend/element_ready/touch-fashion-slider-hero-slider-1.default', addHandler);
    hooks.addAction('frontend/element_ready/touch-fashion-slider-hero-slider-2.default', addHandler);
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initWithin(document);
    });
  } else {
    initWithin(document);
  }
})(jQuery);
