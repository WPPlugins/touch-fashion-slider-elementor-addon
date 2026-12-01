(function () {
	'use strict';

	function parseSettings(root) {
		var raw = root.getAttribute('data-touch-slider-settings');
		if (!raw) {
			return {};
		}
		try {
			return JSON.parse(raw);
		} catch (error) {
			return {};
		}
	}


	function prefersReducedMotion() {
		return Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
	}

	function shouldForceMotion(settings) {
		if (settings.forceMotion === false) {
			return false;
		}
		if (settings.respectReducedMotion && prefersReducedMotion()) {
			return false;
		}
		return true;
	}

	function cancelForcedMotion(root) {
		if (root.touchSliderAnimationFrame) {
			window.cancelAnimationFrame(root.touchSliderAnimationFrame);
			root.touchSliderAnimationFrame = null;
		}

		var animations = root.touchSliderForcedAnimations || [];
		for (var i = 0; i < animations.length; i += 1) {
			if (animations[i] && typeof animations[i].cancel === 'function') {
				try {
					animations[i].cancel();
				} catch (error) {
					// Ignore animations already detached from the document.
				}
			}
		}
		root.touchSliderForcedAnimations = [];
	}



	function cancelForcedSlideAnimations(root) {
		var animations = root && root.touchSliderSlideAnimations ? root.touchSliderSlideAnimations : [];
		for (var i = 0; i < animations.length; i += 1) {
			if (animations[i] && typeof animations[i].cancel === 'function') {
				try {
					animations[i].cancel();
				} catch (error) {
					// Ignore animations whose target has already been detached.
				}
			}
		}
		if (root) {
			root.touchSliderSlideAnimations = [];
			root.touchSliderPendingSlideAnimation = null;
		}
	}

	function readRenderedState(element) {
		if (!element || !window.getComputedStyle) {
			return { transform: 'none', opacity: '1' };
		}
		var computed = window.getComputedStyle(element);
		return {
			transform: computed.transform && computed.transform !== 'none' ? computed.transform : 'none',
			opacity: computed.opacity || '1'
		};
	}

	function readTargetState(element) {
		if (!element) {
			return { transform: 'none', opacity: '1' };
		}
		var computed = window.getComputedStyle ? window.getComputedStyle(element) : null;
		var inlineTransform = element.style.getPropertyValue('transform');
		var inlineOpacity = element.style.getPropertyValue('opacity');
		return {
			transform: inlineTransform || (computed && computed.transform && computed.transform !== 'none' ? computed.transform : 'none'),
			opacity: inlineOpacity || (computed ? computed.opacity : '1') || '1'
		};
	}

	function prepareForcedSlideAnimation(swiper, root, settings, duration) {
		if (!swiper || !root || typeof Element === 'undefined' || !Element.prototype.animate) {
			return;
		}

		var shouldForce = shouldForceMotion(settings) && settings.forceSlideTransition !== false;
		var forcedDuration = Math.max(0, Number(duration));
		if (!shouldForce || !forcedDuration) {
			cancelForcedSlideAnimations(root);
			return;
		}

		cancelForcedSlideAnimations(root);
		forcedDuration = Math.max(100, Math.min(5000, forcedDuration || Number(settings.speed) || 800));

		var targets = [];
		if (swiper.wrapperEl) {
			targets.push(swiper.wrapperEl);
		}
		if (swiper.slides && swiper.slides.length) {
			for (var i = 0; i < swiper.slides.length; i += 1) {
				targets.push(swiper.slides[i]);
			}
		}

		var snapshots = [];
		for (var j = 0; j < targets.length; j += 1) {
			snapshots.push({ element: targets[j], from: readRenderedState(targets[j]) });
		}

		root.touchSliderPendingSlideAnimation = {
			duration: forcedDuration,
			easing: 'cubic-bezier(.22,.75,.25,1)',
			snapshots: snapshots
		};
	}

	function runForcedSlideAnimation(root) {
		if (!root || !root.touchSliderPendingSlideAnimation) {
			return;
		}

		var pending = root.touchSliderPendingSlideAnimation;
		root.touchSliderPendingSlideAnimation = null;
		var animations = [];

		for (var i = 0; i < pending.snapshots.length; i += 1) {
			var snapshot = pending.snapshots[i];
			if (!snapshot.element || !snapshot.element.isConnected) {
				continue;
			}

			var to = readTargetState(snapshot.element);
			if (snapshot.from.transform === to.transform && snapshot.from.opacity === to.opacity) {
				continue;
			}

			try {
				var animation = snapshot.element.animate(
					[
						{ transform: snapshot.from.transform, opacity: snapshot.from.opacity },
						{ transform: to.transform, opacity: to.opacity }
					],
					{
						duration: pending.duration,
						easing: pending.easing,
						fill: 'none'
					}
				);
				animations.push(animation);
			} catch (error) {
				// The inline !important transition fallback below remains active.
			}
		}

		root.touchSliderSlideAnimations = animations;
	}

	function clearForcedSlideTransition(swiper, root) {
		if (root) {
			root.classList.remove('touch-slider--forced-slide-transition');
			root.style.removeProperty('--ts-forced-slide-duration');
		}

		if (!swiper) {
			return;
		}

		var targets = [];
		if (swiper.wrapperEl) {
			targets.push(swiper.wrapperEl);
		}
		if (swiper.slides && swiper.slides.length) {
			for (var i = 0; i < swiper.slides.length; i += 1) {
				targets.push(swiper.slides[i]);
			}
		}

		for (var j = 0; j < targets.length; j += 1) {
			targets[j].style.removeProperty('transition-property');
			targets[j].style.removeProperty('transition-duration');
			targets[j].style.removeProperty('transition-timing-function');
			targets[j].style.removeProperty('transition-delay');
		}
	}

	function forceSlideTransition(swiper, root, settings, duration) {
		if (!swiper || !root) {
			return;
		}

		var shouldForce = shouldForceMotion(settings) && settings.forceSlideTransition !== false;
		var forcedDuration = Math.max(0, Number(duration));

		if (!shouldForce || !forcedDuration) {
			clearForcedSlideTransition(swiper, root);
			return;
		}

		forcedDuration = Math.max(100, Math.min(5000, forcedDuration || Number(settings.speed) || 800));
		var easing = 'cubic-bezier(.22,.75,.25,1)';
		root.classList.add('touch-slider--forced-slide-transition');
		root.style.setProperty('--ts-forced-slide-duration', forcedDuration + 'ms');

		var targets = [];
		if (swiper.wrapperEl) {
			targets.push(swiper.wrapperEl);
		}
		if (swiper.slides && swiper.slides.length) {
			for (var i = 0; i < swiper.slides.length; i += 1) {
				targets.push(swiper.slides[i]);
			}
		}

		for (var j = 0; j < targets.length; j += 1) {
			// Inline !important wins over theme/Elementor transition resets while a slide is moving.
			targets[j].style.setProperty('transition-property', 'transform, opacity', 'important');
			targets[j].style.setProperty('transition-duration', forcedDuration + 'ms', 'important');
			targets[j].style.setProperty('transition-timing-function', easing, 'important');
			targets[j].style.setProperty('transition-delay', '0ms', 'important');
		}
	}

	function setStaticMotionState(root, activeSlide, settings) {
		var slides = root.querySelectorAll('.touch-slider__slide');
		for (var i = 0; i < slides.length; i += 1) {
			var isActive = slides[i] === activeSlide;
			var items = slides[i].querySelectorAll('.touch-slider__eyebrow, .touch-slider__title, .touch-slider__description, .touch-slider__actions');
			for (var j = 0; j < items.length; j += 1) {
				items[j].style.opacity = isActive ? '1' : '0';
				items[j].style.transform = isActive ? 'translate3d(0,0,0)' : 'translate3d(0,24px,0)';
			}

			var image = slides[i].querySelector('.touch-slider__image');
			if (image) {
				image.style.transform = isActive && settings.imageMotion !== false ? 'scale(1.035)' : 'scale(1.001)';
			}
		}
	}

	function runForcedMotion(swiper, root, settings) {
		if (!swiper || !swiper.slides || !swiper.slides.length) {
			return;
		}

		cancelForcedMotion(root);

		var activeSlide = swiper.slides[swiper.activeIndex];
		if (!activeSlide) {
			activeSlide = root.querySelector('.touch-slider__slide.swiper-slide-active');
		}
		if (!activeSlide) {
			return;
		}

		if (!shouldForceMotion(settings)) {
			root.classList.remove('touch-slider--forced-motion');
			setStaticMotionState(root, activeSlide, settings);
			return;
		}

		root.classList.add('touch-slider--forced-motion');
		setStaticMotionState(root, activeSlide, settings);

		var animations = [];
		var supportsWebAnimations = typeof Element !== 'undefined' && Element.prototype && typeof Element.prototype.animate === 'function';
		if (!supportsWebAnimations) {
			root.classList.remove('touch-slider--motion-fallback');
			// Force a layout flush so the keyframe fallback restarts on every slide.
			void activeSlide.offsetWidth;
			root.classList.add('touch-slider--motion-fallback');
			return;
		}

		if (settings.contentAnimation !== false) {
			var items = activeSlide.querySelectorAll('.touch-slider__eyebrow, .touch-slider__title, .touch-slider__description, .touch-slider__actions');
			var duration = Math.max(100, Number(settings.animationDuration) || 750);
			var stagger = Math.max(0, Number(settings.animationStagger) || 0);
			for (var i = 0; i < items.length; i += 1) {
				var animation = items[i].animate(
					[
						{ opacity: 0, transform: 'translate3d(0,24px,0)' },
						{ opacity: 1, transform: 'translate3d(0,0,0)' }
					],
					{
						duration: duration,
						delay: i * stagger,
						easing: 'cubic-bezier(.22,.75,.25,1)',
						fill: 'both'
					}
				);
				animations.push(animation);
			}
		}

		if (settings.imageMotion !== false) {
			var image = activeSlide.querySelector('.touch-slider__image');
			if (image) {
				var imageAnimation = image.animate(
					[
						{ transform: 'scale(1.001)' },
						{ transform: 'scale(1.035)' }
					],
					{
						duration: Math.max(200, Number(settings.imageAnimationDuration) || 1400),
						easing: 'cubic-bezier(.2,.75,.25,1)',
						fill: 'both'
					}
				);
				animations.push(imageAnimation);
			}
		}

		root.touchSliderForcedAnimations = animations;
	}

	function queueForcedMotion(swiper, root, settings) {
		if (!root) {
			return;
		}
		if (root.touchSliderAnimationFrame) {
			window.cancelAnimationFrame(root.touchSliderAnimationFrame);
		}
		root.touchSliderAnimationFrame = window.requestAnimationFrame(function () {
			root.touchSliderAnimationFrame = null;
			runForcedMotion(swiper, root, settings);
		});
	}

	function buildOptions(root, settings) {
		var swiperElement = root.querySelector('.touch-slider__swiper');
		var next = root.querySelector('.touch-slider__next');
		var prev = root.querySelector('.touch-slider__prev');
		var pagination = root.querySelector('.touch-slider__pagination');
		var navigationMode = settings.navigation || 'both';
		var hasArrows = navigationMode === 'arrows' || navigationMode === 'both';
		var hasPagination = navigationMode === 'dots' || navigationMode === 'both';
		var effect = ['slide', 'fade', 'cube', 'coverflow'].indexOf(settings.effect) !== -1 ? settings.effect : 'slide';

		var options = {
			slidesPerView: 1,
			spaceBetween: 0,
			direction: settings.direction === 'vertical' ? 'vertical' : 'horizontal',
			effect: effect,
			speed: Number(settings.speed) || 800,
			loop: Boolean(settings.loop) && root.querySelectorAll('.swiper-slide').length > 1,
			allowTouchMove: settings.allowTouch !== false,
			grabCursor: settings.grabCursor !== false,
			watchSlidesProgress: true,
			observer: true,
			observeParents: true,
			keyboard: {
				enabled: settings.keyboard !== false,
				onlyInViewport: true
			},
			a11y: {
				enabled: true
			},
			on: {
				init: function () {
					root.classList.add('touch-slider--ready');
					clearForcedSlideTransition(this, root);
					updateCinematicParallax(this, root, settings);
					queueForcedMotion(this, root, settings);
				},
				beforeTransitionStart: function (duration) {
					forceSlideTransition(this, root, settings, duration || Number(settings.speed) || 800);
				},
				activeIndexChange: function () {
					queueForcedMotion(this, root, settings);
				},
				slideChangeTransitionStart: function () {
					forceSlideTransition(this, root, settings, Number(settings.speed) || 800);
					queueForcedMotion(this, root, settings);
				},
				slideChangeTransitionEnd: function () {
					clearForcedSlideTransition(this, root);
				},
				transitionEnd: function () {
					clearForcedSlideTransition(this, root);
				},
				progress: function () {
					updateCinematicParallax(this, root, settings);
				},
				setTransition: function (duration) {
					prepareForcedSlideAnimation(this, root, settings, duration);
					forceSlideTransition(this, root, settings, duration);
					setCinematicTransition(this, root, settings, duration);
				},
				setTranslate: function () {
					runForcedSlideAnimation(root);
				}
			}
		};

		if (hasArrows && next && prev) {
			options.navigation = {
				nextEl: next,
				prevEl: prev
			};
		}

		if (hasPagination && pagination) {
			options.pagination = {
				el: pagination,
				type: ['bullets', 'fraction', 'progressbar'].indexOf(settings.paginationType) !== -1 ? settings.paginationType : 'bullets',
				clickable: true
			};
		}

		if (settings.autoplay) {
			options.autoplay = {
				delay: Number(settings.autoplayDelay) || 5000,
				disableOnInteraction: false
			};
		}

		if (settings.mousewheel) {
			options.mousewheel = {
				forceToAxis: true,
				releaseOnEdges: true
			};
		}

		if (effect === 'fade') {
			options.fadeEffect = { crossFade: true };
		}

		if (effect === 'coverflow') {
			options.coverflowEffect = {
				rotate: 28,
				stretch: 0,
				depth: 110,
				modifier: 1,
				slideShadows: true
			};
		}

		if (effect === 'cube') {
			options.cubeEffect = {
				shadow: true,
				slideShadows: true,
				shadowOffset: 18,
				shadowScale: 0.92
			};
		}

		return { element: swiperElement, options: options };
	}

	function updateCinematicParallax(swiper, root, settings) {
		if (!swiper || settings.template !== 'legacy-cinematic' || settings.effect !== 'slide' || settings.direction === 'vertical') {
			return;
		}

		var offsetRatio = 0.55;
		for (var i = 0; i < swiper.slides.length; i += 1) {
			var slide = swiper.slides[i];
			var media = slide.querySelector('.touch-slider__media--cover');
			if (!media) {
				continue;
			}
			var progress = typeof slide.progress === 'number' ? slide.progress : 0;
			var translate = swiper.width * offsetRatio * progress;
			media.style.transform = 'translate3d(' + translate + 'px,0,0)';
		}
	}

	function setCinematicTransition(swiper, root, settings, duration) {
		if (!swiper || settings.template !== 'legacy-cinematic' || settings.effect !== 'slide' || settings.direction === 'vertical') {
			return;
		}
		for (var i = 0; i < swiper.slides.length; i += 1) {
			var media = swiper.slides[i].querySelector('.touch-slider__media--cover');
			if (media) {
				media.style.setProperty('transition-duration', duration + 'ms', 'important');
				media.style.setProperty('transition-delay', '0ms', 'important');
			}
		}
	}

	function createSwiper(element, options) {
		if (window.elementorFrontend && window.elementorFrontend.utils && window.elementorFrontend.utils.swiper) {
			try {
				var ElementorSwiper = window.elementorFrontend.utils.swiper;
				var instance = new ElementorSwiper(element, options);
				return instance && typeof instance.then === 'function' ? instance : Promise.resolve(instance);
			} catch (error) {
				return Promise.reject(error);
			}
		}

		if (typeof window.Swiper !== 'undefined') {
			try {
				return Promise.resolve(new window.Swiper(element, options));
			} catch (error) {
				return Promise.reject(error);
			}
		}

		return Promise.reject(new Error('Swiper is not available.'));
	}

	function bindHover(root) {
		if (root.dataset.touchSliderHoverBound === '1') {
			return;
		}

		root.dataset.touchSliderHoverBound = '1';
		root.addEventListener('mouseenter', function () {
			var currentSettings = root.touchSliderSettings || {};
			if (!currentSettings.pauseOnHover || !root.touchSliderInstance || !root.touchSliderInstance.autoplay) {
				return;
			}
			root.touchSliderInstance.autoplay.stop();
		});

		root.addEventListener('mouseleave', function () {
			var currentSettings = root.touchSliderSettings || {};
			if (!currentSettings.pauseOnHover || !currentSettings.autoplay || !root.touchSliderInstance || !root.touchSliderInstance.autoplay) {
				return;
			}
			root.touchSliderInstance.autoplay.start();
		});
	}

	function initRoot(root) {
		if (!root) {
			return;
		}

		var settings = parseSettings(root);
		var built = buildOptions(root, settings);
		if (!built.element) {
			return;
		}

		root.touchSliderInitId = (root.touchSliderInitId || 0) + 1;
		var initId = root.touchSliderInitId;

		if (root.touchSliderInstance && typeof root.touchSliderInstance.destroy === 'function') {
			cancelForcedSlideAnimations(root);
			clearForcedSlideTransition(root.touchSliderInstance, root);
			root.touchSliderInstance.destroy(true, true);
			root.touchSliderInstance = null;
		}

		if (built.element.swiper && typeof built.element.swiper.destroy === 'function') {
			built.element.swiper.destroy(true, true);
		}

		root.touchSliderSettings = settings;
		root.classList.toggle('touch-slider--forced-motion', shouldForceMotion(settings));
		root.classList.remove('touch-slider--motion-fallback');
		cancelForcedMotion(root);
		bindHover(root);

		createSwiper(built.element, built.options).then(function (instance) {
			if (!instance) {
				return;
			}

			if (root.touchSliderInitId !== initId) {
				if (typeof instance.destroy === 'function') {
					instance.destroy(true, true);
				}
				return;
			}

			root.touchSliderInstance = instance;
		}).catch(function () {
			root.classList.remove('touch-slider--ready');
		});
	}

	function initWithin(scope) {
		if (!scope) {
			return;
		}
		if (scope.matches && scope.matches('.touch-slider')) {
			initRoot(scope);
		}
		var roots = scope.querySelectorAll ? scope.querySelectorAll('.touch-slider') : [];
		for (var i = 0; i < roots.length; i += 1) {
			initRoot(roots[i]);
		}
	}

	function initDocument() {
		initWithin(document);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initDocument, { once: true });
	} else {
		initDocument();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', function () {
			if (!window.elementorFrontend || !window.elementorFrontend.hooks) {
				return;
			}
			window.elementorFrontend.hooks.addAction('frontend/element_ready/touch-slider.default', function ($scope) {
				var scope = $scope && $scope[0] ? $scope[0] : document;
				initWithin(scope);
			});
		});
	}
})();
