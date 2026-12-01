(() => {
  'use strict';
  let library;
  const load = () => library || (library = import(CSSLRuntime.module).then(m => m.default || m.Swiper));
  const instances = new WeakMap();
  const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function destroy(root) {
    const state = instances.get(root);
    if (state) { state.cancelled = true; if(state.swiper) state.swiper.destroy(true,true); if(state.cleanup) state.cleanup(); instances.delete(root); }
  }
  async function init(root, initial=0) {
    if(instances.has(root)) return;
    const state = {cancelled:false}; instances.set(root,state);
    let d; try { d=JSON.parse(root.dataset.cssl); } catch(e){return;}
    const el=root.querySelector('.cssl-swiper'); const count=el.querySelectorAll('.swiper-slide').length;
    if(!count)return;
    const media=window.matchMedia('(prefers-reduced-motion: reduce)'); let quiet=!d.force&&reduced();
    let paused=false; let swiper; let focusWithin=false;
    const pause=root.querySelector('.cssl-pause'); const bar=root.querySelector('.cssl-progress i');
    const limit=n=>Math.min(n,count); const max=Math.max(d.desktop,d.tablet,d.mobile); const loop=d.loop&&count>=max+1+(d.centered?1:0);
    const multi=['slide','coverflow'].includes(d.effect)&&d.direction==='horizontal';
    function videos(){ if(!swiper)return; root.querySelectorAll('video').forEach(v=>{const active=v.closest('.swiper-slide').classList.contains('swiper-slide-active'); if(active&&!paused&&!quiet&&!focusWithin&&!document.hidden){if(!v.src)v.src=v.dataset.src;v.play().catch(()=>{});}else v.pause();}); }
    function sync(){if(!swiper)return;const stop=paused||quiet||focusWithin||document.hidden;if(swiper.autoplay&&d.autoplay){if(stop){if(swiper.autoplay.running)swiper.autoplay.stop();}else if(!swiper.autoplay.running&&count>1)swiper.autoplay.start();}if(bar&&stop)bar.style.transform='scaleX(0)';root.classList.toggle('cssl-motion-paused',stop);if(pause){pause.setAttribute('aria-label',paused||quiet?'Play motion':'Pause motion');pause.setAttribute('aria-pressed',String(paused||quiet));}videos();}
    function update(){if(!swiper)return;root.querySelectorAll('.swiper-slide').forEach(slide=>{const visible=slide.classList.contains('swiper-slide-visible')||slide.classList.contains('swiper-slide-active');slide.querySelectorAll('a').forEach(a=>{if(visible)a.removeAttribute('tabindex');else a.setAttribute('tabindex','-1');});});videos();}
    try {
      const Swiper=await load(); if(state.cancelled||!root.isConnected)return;
      root.classList.add('cssl-ready');
      const options={initialSlide:Math.max(0,Math.min(initial,count-1)),effect:d.effect,direction:d.direction,speed:quiet?0:d.speed,loop,rewind:!loop&&d.loop,allowTouchMove:d.drag,simulateTouch:d.drag,grabCursor:d.drag,watchOverflow:true,watchSlidesProgress:true,centeredSlides:multi&&d.centered,spaceBetween:multi?d.gap:0,slidesPerView:multi?limit(d.mobile):1,resizeObserver:true,observer:true,observeParents:true,keyboard:{enabled:d.keyboard,onlyInViewport:true},mousewheel:d.mousewheel?{forceToAxis:true,releaseOnEdges:!loop}:false,a11y:{enabled:true},autoplay:d.autoplay&&count>1?{delay:d.delay,disableOnInteraction:false,pauseOnMouseEnter:d.hover}:false,fadeEffect:{crossFade:true},coverflowEffect:{rotate:35,stretch:0,depth:180,modifier:1,slideShadows:false},cardsEffect:{slideShadows:false,perSlideRotate:5},creativeEffect:{prev:{shadow:false,translate:['-105%',0,-250],scale:.85},next:{translate:['105%',0,-250],scale:.85}},on:{setTransition(s,ms){root.style.setProperty('--cssl-transition',`${ms}ms`);},autoplayTimeLeft(s,time,ratio){if(bar)bar.style.transform=`scaleX(${Math.max(0,Math.min(1,1-ratio))})`;},slideChange(){requestAnimationFrame(update);},transitionEnd(){update();},resize(){requestAnimationFrame(update);}}};
      if(multi)options.breakpoints={640:{slidesPerView:limit(d.tablet)},1024:{slidesPerView:limit(d.desktop)}};
      if(d.arrows)options.navigation={prevEl:root.querySelector('.cssl-prev'),nextEl:root.querySelector('.cssl-next')};
      if(d.dots)options.pagination={el:root.querySelector('.cssl-pagination'),clickable:d.pagination==='bullets',type:d.pagination};
      swiper=new Swiper(el,options);state.swiper=swiper;
      const onMedia=()=>{quiet=!d.force&&media.matches;swiper.params.speed=quiet?0:d.speed;sync();};
      const onFocus=e=>{focusWithin=e.target!==pause;sync();}; const onBlur=()=>{requestAnimationFrame(()=>{focusWithin=root.contains(document.activeElement)&&document.activeElement!==pause;sync();});};
      const onPause=()=>{focusWithin=false;if(quiet){quiet=false;swiper.params.speed=d.speed;}else paused=!paused;sync();};
      root.addEventListener('focusin',onFocus);root.addEventListener('focusout',onBlur);if(pause)pause.addEventListener('click',onPause);document.addEventListener('visibilitychange',sync);media.addEventListener('change',onMedia);
      state.playback=play=>{paused=!play;focusWithin=false;if(play){quiet=false;swiper.params.speed=d.speed;}sync();};
      state.cleanup=()=>{root.removeEventListener('focusin',onFocus);root.removeEventListener('focusout',onBlur);if(pause)pause.removeEventListener('click',onPause);document.removeEventListener('visibilitychange',sync);media.removeEventListener('change',onMedia);root.querySelectorAll('video').forEach(v=>v.pause());};
      update();sync();
    } catch(e){root.classList.remove('cssl-ready');root.classList.add('cssl-unavailable');console.warn('OpenSlider: Swiper could not initialize.',e);}
  }
  function scan(scope=document){scope.querySelectorAll('.cssl-root[data-cssl]').forEach(root=>init(root,Number(root.dataset.initial)||0));}
  window.CSSLStudio={init,scan,destroy,playback:(root,play)=>instances.get(root)?.playback?.(play),index:root=>instances.get(root)?.swiper?.realIndex||0};
  function start(){scan(); const observer=new MutationObserver(records=>{for(const record of records){for(const node of record.removedNodes){if(node.nodeType!==1)continue;if(node.matches('.cssl-root')&&!node.isConnected)destroy(node);node.querySelectorAll('.cssl-root').forEach(r=>{if(!r.isConnected)destroy(r);});}for(const node of record.addedNodes){if(node.nodeType!==1)continue;if(node.matches('.cssl-root'))init(node,Number(node.dataset.initial)||0);scan(node);}}});observer.observe(document.body,{childList:true,subtree:true});}
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start);else start();
})();
