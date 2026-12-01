<?php
if (!defined('ABSPATH')) exit;
function cssl_register_assets(){
 $local=file_exists(CSSL_DIR.'assets/vendor/swiper-bundle.min.css')&&file_exists(CSSL_DIR.'assets/vendor/swiper-bundle.min.mjs');
 $base=$local?CSSL_URL.'assets/vendor/':'https://cdn.jsdelivr.net/npm/swiper@11.2.10/';
 wp_register_style('cssl-swiper',$base.'swiper-bundle.min.css',[],'11.2.10');
 wp_register_style('cssl-front',CSSL_URL.'assets/front.css',['cssl-swiper'],CSSL_VERSION);
 wp_register_script('cssl-front',CSSL_URL.'assets/front.js',[],CSSL_VERSION,true);
 wp_localize_script('cssl-front','CSSLRuntime',['module'=>$base.'swiper-bundle.min.mjs']);
}
function cssl_enqueue(){if(!wp_script_is('cssl-front','registered'))cssl_register_assets();wp_enqueue_style('cssl-front');wp_enqueue_script('cssl-front');}
function cssl_shortcode($atts,$content=null,$tag='openslider'){$atts=shortcode_atts(['id'=>0],$atts,$tag==='corsys_slider'?'corsys_slider':'openslider');$p=cssl_get(absint($atts['id']));if(!$p||$p->post_status!=='publish')return ''; $d=cssl_data($p->ID);if(!$d['slides'])return '';cssl_enqueue();return cssl_render($d,$p->post_title);}
function cssl_render($data,$title='Slider preview',$initial=0){
 $d=cssl_clean($data);if(!$d['slides'])return '<div class="cssl-empty">Add at least one slide.</div>';
 $uid=wp_unique_id('cssl-');$opts=$d;unset($opts['slides']);
 $style=sprintf('--cssl-h:%dpx;--cssl-ht:%dpx;--cssl-hm:%dpx;--cssl-radius:%dpx;--cssl-accent:%s;--cssl-text:%s;--cssl-bg:%s;--cssl-overlay:%s;--cssl-size:%dpx;--cssl-max:%s;--cssl-speed:%dms;--cssl-delay:%dms;',$d['height'],$d['heightTablet'],$d['heightMobile'],$d['radius'],$d['accent'],$d['textColor'],$d['background'],$d['overlay']/100,$d['fontSize'],$d['maxWidth']?$d['maxWidth'].'px':'100%',$d['speed'],$d['delay']);
 ob_start(); ?>
 <section id="<?php echo esc_attr($uid); ?>" class="cssl-root cssl-layout-<?php echo esc_attr($d['layout']); ?> cssl-align-<?php echo esc_attr($d['align']); ?><?php echo $d['force']?' cssl-force':''; ?>" data-initial="<?php echo (int)$initial; ?>" data-cssl="<?php echo esc_attr(wp_json_encode($opts)); ?>" style="<?php echo esc_attr($style); ?>" aria-label="<?php echo esc_attr($title); ?>" aria-roledescription="carousel">
 <div class="swiper cssl-swiper"><div class="swiper-wrapper">
 <?php foreach($d['slides'] as $i=>$s): $motion=$s['motion']==='inherit'?$d['motion']:$s['motion']; ?>
 <div class="swiper-slide cssl-slide" data-cssl-motion="<?php echo esc_attr($motion); ?>" style="<?php echo esc_attr('--cssl-c1:'.$s['color'].';--cssl-c2:'.$s['color2'].';--cssl-position:'.$s['position'].';'); ?>">
 <div class="swiper-slide-transform cssl-panel">
 <div class="cssl-media" aria-hidden="<?php echo $s['image']&&$s['alt']?'false':'true'; ?>">
 <?php if($s['video']): ?><video muted loop playsinline preload="none" <?php if($s['image']) echo 'poster="'.esc_url($s['image']).'"'; ?> data-src="<?php echo esc_url($s['video']); ?>"></video>
 <?php elseif($s['image']): ?><img src="<?php echo esc_url($s['image']); ?>" alt="<?php echo esc_attr($s['alt']); ?>" loading="<?php echo $i===0?'eager':'lazy'; ?>" decoding="async">
 <?php else: ?><div class="cssl-art"><i></i><i></i><i></i></div><?php endif; ?>
 </div><div class="cssl-shade" aria-hidden="true"></div>
 <div class="cssl-content">
 <?php if($d['layout']==='quote'): ?><div class="cssl-quote-mark" aria-hidden="true">“</div><?php endif; ?>
 <?php if($s['eyebrow']!==''): ?><div class="cssl-eyebrow cssl-layer"><?php echo esc_html($s['eyebrow']); ?></div><?php endif; ?>
 <?php if($s['title']!==''): ?><div class="cssl-title cssl-layer"><?php echo esc_html($s['title']); ?></div><?php endif; ?>
 <?php if($s['description']!==''): ?><div class="cssl-description cssl-layer"><?php echo nl2br(esc_html($s['description'])); ?></div><?php endif; ?>
 <?php if($s['button']&&$s['url']): ?><div class="cssl-layer"><a class="cssl-cta" href="<?php echo esc_url($s['url']); ?>"<?php echo $s['newTab']?' target="_blank" rel="noopener noreferrer"':''; ?>><?php echo esc_html($s['button']); ?> <span aria-hidden="true">↗</span></a></div><?php endif; ?>
 </div></div></div><?php endforeach; ?>
 </div></div>
 <?php if($d['arrows']): ?><div class="cssl-arrows"><button type="button" class="cssl-prev" aria-label="Previous slide"><span class="cssl-control-glyph cssl-glyph-prev" aria-hidden="true"></span></button><button type="button" class="cssl-next" aria-label="Next slide"><span class="cssl-control-glyph cssl-glyph-next" aria-hidden="true"></span></button></div><?php endif; ?>
 <?php if($d['dots']): ?><div class="cssl-pagination"></div><?php endif; ?>
 <?php if($d['autoplay']||array_filter(array_column($d['slides'],'video'))): ?><button type="button" class="cssl-pause" aria-label="Pause motion" aria-pressed="false"><span class="cssl-control-glyph cssl-glyph-pause" aria-hidden="true"></span><span class="cssl-control-glyph cssl-glyph-play" aria-hidden="true"></span></button><?php endif; ?>
 <?php if($d['progress']&&$d['autoplay']): ?><div class="cssl-progress" aria-hidden="true"><i></i></div><?php endif; ?>
 </section><?php return ob_get_clean();
}
