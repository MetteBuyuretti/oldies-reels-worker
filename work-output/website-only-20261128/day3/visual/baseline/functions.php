<?php
require_once get_template_directory().'/inc/artist-profiles.php';
require_once get_template_directory().'/inc/artist-profiles-additional.php';
require_once get_template_directory().'/inc/artist-expansions.php';
require_once get_template_directory().'/inc/fifties-years.php';
require_once get_template_directory().'/inc/fifties-style-pages.php';
require_once get_template_directory().'/inc/sixties-years.php';
require_once get_template_directory().'/inc/sixties-styles.php';
require_once get_template_directory().'/inc/sixties-artists.php';
require_once get_template_directory().'/inc/sixties-style-pages.php';
require_once get_template_directory().'/inc/sixties-research.php';
require_once get_template_directory().'/inc/seventies-styles.php';
require_once get_template_directory().'/inc/seventies-artists.php';
require_once get_template_directory().'/inc/seventies-years.php';
require_once get_template_directory().'/inc/late-decades.php';
require_once get_template_directory().'/inc/late-year-stories.php';
require_once get_template_directory().'/inc/editorial-story-system.php';
require_once get_template_directory().'/inc/year-culture-archive.php';
require_once get_template_directory().'/inc/editorial-galleries.php';
require_once get_template_directory().'/inc/august-2026-news.php';
require_once get_template_directory().'/inc/late-august-2026-news.php';
require_once get_template_directory().'/inc/commerce-pwa.php';
require_once get_template_directory().'/inc/seo.php';
require_once get_template_directory().'/inc/ai-english.php';
function oldies_1950s_setup(){
 add_theme_support('title-tag');
 add_theme_support('post-thumbnails');
 add_theme_support('html5',['search-form','gallery','caption','script','style']);
 register_nav_menus(['primary'=>'Ana Menü']);
}
add_action('after_setup_theme','oldies_1950s_setup');

function oldies_1950s_assets(){
 wp_enqueue_style('oldies-style',get_stylesheet_uri(),[], '7.3.7');
 wp_enqueue_script('oldies-js',get_template_directory_uri().'/assets/js/site.js',[], '7.3.7',true);
 wp_enqueue_script('oldies-pwa',get_template_directory_uri().'/assets/js/pwa.js',[], '7.3.7',true);
 wp_localize_script('oldies-pwa','oldiesPwa',[
  'serviceWorkerUrl'=>add_query_arg('oldies_sw','1',home_url('/')),
  'scope'=>wp_parse_url(home_url('/'),PHP_URL_PATH)?:'/',
  'iosPage'=>oldies_page_url('iphone-uygulamasi')
 ]);
 if(is_page(['radyo-instagram','reels'])){
  wp_enqueue_script('oldies-instagram-embed','https://www.instagram.com/embed.js',[],null,true);
  wp_script_add_data('oldies-instagram-embed','strategy','defer');
 }
}
add_action('wp_enqueue_scripts','oldies_1950s_assets');

function oldies_1950s_customize($wp_customize){
 $url_settings=[
  'live_url'=>['Canlı yayın bağlantısı',home_url('/canli-dinle/')],
  'soundcloud_url'=>['Longplay SoundCloud bağlantısı','https://soundcloud.com/oldiesdjmete/1950s-and-1960s-radio-program'],
  'etsy_url'=>['Etsy mağaza bağlantısı','https://oldiesradyo.etsy.com'],
  'local_shop_url'=>['Shopier Türkiye mağaza bağlantısı','https://www.shopier.com/OldiesRadyo'],
  'instagram_url'=>['Instagram bağlantısı','https://www.instagram.com/oldiesradyo/'],
  'reel_url_1'=>['Öne çıkan Reels bağlantısı 1','https://www.instagram.com/reel/DOXxsFZjNMh/'],
  'reel_url_2'=>['Öne çıkan Reels bağlantısı 2','https://www.instagram.com/reel/DbGWI_AIbDK/'],
  'reel_url_3'=>['Öne çıkan Reels bağlantısı 3','https://www.instagram.com/reel/DbWMRwRNJ5y/'],
  'threads_url'=>['Threads bağlantısı',''],
  'youtube_url'=>['YouTube bağlantısı',''],
  'facebook_url'=>['Facebook bağlantısı','']
 ];
 foreach($url_settings as $id=>$data){
   $wp_customize->add_setting($id,['default'=>$data[1],'sanitize_callback'=>'esc_url_raw']);
   $wp_customize->add_control($id,['label'=>$data[0],'section'=>'title_tagline','type'=>'url']);
 }
 $wp_customize->add_setting('contact_email',['default'=>'oldiesradyo@gmail.com','sanitize_callback'=>'sanitize_email']);
 $wp_customize->add_control('contact_email',['label'=>'İletişim e-posta adresi','section'=>'title_tagline','type'=>'email']);

 $wp_customize->add_setting('contact_address',['default'=>'İstanbul / Türkiye','sanitize_callback'=>'sanitize_textarea_field']);
 $wp_customize->add_control('contact_address',['label'=>'İletişim adresi','section'=>'title_tagline','type'=>'textarea']);

 $wp_customize->add_setting('whatsapp_number',['default'=>'+90 532 577 73 77','sanitize_callback'=>'sanitize_text_field']);
 $wp_customize->add_control('whatsapp_number',['label'=>'WhatsApp numarası','section'=>'title_tagline','type'=>'text']);
}
add_action('customize_register','oldies_1950s_customize');

function oldies_url($key,$fallback=null){
 $defaults=[
  'live_url'=>home_url('/canli-dinle/'),
  'soundcloud_url'=>'https://soundcloud.com/oldiesdjmete/1950s-and-1960s-radio-program',
  'etsy_url'=>'https://oldiesradyo.etsy.com',
  'local_shop_url'=>'https://www.shopier.com/OldiesRadyo',
  'instagram_url'=>'https://www.instagram.com/oldiesradyo/'
 ];
 if($fallback===null){$fallback=$defaults[$key]??'#';}
 $value=trim((string)get_theme_mod($key,$fallback));
 return esc_url($value!==''?$value:$fallback);
}
/** Resolve the real 1970s hub safely during the /1970lar/ -> /1970ler/ migration. */
function oldies_1970_rich_root_page(){
 static $resolved=false;
 if($resolved!==false){return $resolved?:null;}
 $canonical=get_page_by_path('1970ler',OBJECT,'page');
 $legacy=get_page_by_path('1970lar',OBJECT,'page');
 $child_count=function($page){
  if(!$page){return 0;}
  $children=get_pages(['post_type'=>'page','post_status'=>['publish','draft','pending','private'],'parent'=>(int)$page->ID,'number'=>1]);
  return $children?count($children):0;
 };
 if($canonical && $child_count($canonical)>0){$resolved=$canonical;}
 elseif($legacy && $child_count($legacy)>0){$resolved=$legacy;}
 elseif($canonical){$resolved=$canonical;}
 elseif($legacy){$resolved=$legacy;}
 else{$resolved=null;}
 return $resolved;
}
function oldies_1970_root_slug(){
 $page=oldies_1970_rich_root_page();
 return $page?sanitize_title((string)$page->post_name):'1970ler';
}
function oldies_page_url($slug){
 $slug=trim((string)$slug,'/');
 if(preg_match('#^1970(?:ler|lar)(/|$)#',$slug)){$slug=preg_replace('#^1970(?:ler|lar)#',oldies_1970_root_slug(),$slug,1);}
 $path='/'.$slug.'/';
 if(function_exists('oldies_is_english') && oldies_is_english()){$path='/en'.$path;}
 return esc_url(home_url($path));
}

function oldies_current_original_url(){
 $path=function_exists('oldies_original_request_path')?oldies_original_request_path():'/';
 $request=isset($_SERVER['REQUEST_URI'])?wp_unslash($_SERVER['REQUEST_URI']):$path;
 $parts=wp_parse_url($request);
 $query=[];
 if(!empty($parts['query'])){parse_str($parts['query'],$query);}
 foreach(['oldies_warm','_oldies_nonce','_oldies_source','lang'] as $key){unset($query[$key]);}
 $url=home_url($path);
 return $query?add_query_arg($query,$url):$url;
}

/** One-tap mobile sharing for every individual article and information page. */
function oldies_should_show_share_panel(){
 return is_singular(['post','page']) && !is_front_page();
}

function oldies_share_panel(){
 if(!oldies_should_show_share_panel()){return '';}
 $url=oldies_current_original_url();
 $title=wp_strip_all_tags(wp_get_document_title());
 $message=$title.' — Oldies Radyo';
 $whatsapp='https://wa.me/?text='.rawurlencode($message.' '.$url);
 $facebook='https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($url);
 $x='https://twitter.com/intent/tweet?text='.rawurlencode($message).'&url='.rawurlencode($url);
 return '<section class="oldies-share-wrap" aria-label="Bu içeriği paylaş"><div class="wrap oldies-share-panel" data-share-url="'.esc_url($url).'" data-share-title="'.esc_attr($title).'">'
  .'<div class="oldies-share-copy"><div class="kicker">BU İÇERİĞİ PAYLAŞ</div><h2>Bu hikâyeyi başkalarına da ulaştırın</h2><p>Instagram düğmesi telefondaki paylaşım ekranını açar. WhatsApp ve Facebook için aşağıdaki doğrudan seçenekleri de kullanabilirsiniz.</p></div>'
  .'<div class="oldies-share-actions">'
  .'<button type="button" class="oldies-share-button oldies-share-native" data-share-instagram><span aria-hidden="true">◎</span> Instagram</button>'
  .'<a class="oldies-share-button share-whatsapp" target="_blank" rel="noopener" href="'.esc_url($whatsapp).'">WhatsApp</a>'
  .'<a class="oldies-share-button share-facebook" target="_blank" rel="noopener" href="'.esc_url($facebook).'">Facebook</a>'
  .'<a class="oldies-share-button share-x" target="_blank" rel="noopener" href="'.esc_url($x).'">X</a>'
  .'<button type="button" class="oldies-share-button share-copy" data-share-copy>Linki kopyala</button>'
  .'</div><p class="oldies-share-status" data-share-status role="status" aria-live="polite"></p></div></section>';
}

function oldies_english_url(){
 return function_exists('oldies_language_url')?oldies_language_url('en'):home_url('/en/');
}

/** Resolve editorial images bundled directly with this theme. */
function oldies_media_url($relative=''){
 $relative=ltrim((string)$relative,'/');
 return trailingslashit(get_template_directory_uri().'/assets/images').$relative;
}
function oldies_media_base_url($relative=''){return trailingslashit(oldies_media_url($relative));}

function oldies_news_timestamp_from_label($date,$fallback=0){
 $months=[
  'Ocak'=>'January','Şubat'=>'February','Mart'=>'March','Nisan'=>'April',
  'Mayıs'=>'May','Haziran'=>'June','Temmuz'=>'July','Ağustos'=>'August',
  'Eylül'=>'September','Ekim'=>'October','Kasım'=>'November','Aralık'=>'December'
 ];
 $timestamp=strtotime(strtr((string)$date,$months).' 12:00:00');
 return $timestamp?:$fallback;
}

function oldies_news_image_mode($image_url){
 $width=0;$height=0;
 $image_url=(string)$image_url;
 $media_base=trailingslashit(oldies_media_url());
 if($image_url!=='' && str_starts_with($image_url,$media_base)){
  $relative=ltrim(substr($image_url,strlen($media_base)),'/');
  $path=get_template_directory().'/assets/images/'.$relative;
  if(is_readable($path)){
   $size=@getimagesize($path);
   if(is_array($size)){$width=(int)($size[0]??0);$height=(int)($size[1]??0);}
  }
 }elseif($image_url!==''){
  $attachment_id=attachment_url_to_postid($image_url);
  if($attachment_id){
   $metadata=wp_get_attachment_metadata($attachment_id);
   $width=(int)($metadata['width']??0);
   $height=(int)($metadata['height']??0);
  }
 }
 if($width<=0 || $height<=0){return 'contain';}
 $ratio=$width/$height;
 return ($width>=900 && $height>=500 && $ratio>=1.32 && $ratio<=2.05)?'cover':'contain';
}

/**
 * Theme-bundled editorial news and normal WordPress posts share one date-sorted
 * collection. A newly published post in the Müzik Haberleri category can
 * therefore replace the homepage lead without editing the theme.
 */
function oldies_editorial_news_items(){
 $late=[];
 $order=0;
 foreach(oldies_late_august_2026_features() as $key=>$feature){
  $late[]=[
   'timestamp'=>oldies_news_timestamp_from_label($feature['date'],strtotime('2026-08-19 20:00:00'))-$order,
   'date'=>$feature['date'],
   'category'=>$feature['category'],
   'title'=>$feature['title'],
   'hero_title'=>$feature['hero_title'],
   'excerpt'=>wp_strip_all_tags($feature['deck']),
   'url'=>oldies_page_url($key),
   'image'=>oldies_media_url($feature['image']),
   'alt'=>$feature['alt'],
   'key'=>$key
  ];
  $order++;
 }
 return array_merge($late,[
  ['timestamp'=>strtotime('2026-08-10 18:00:00'),'date'=>'10 Ağustos 2026','category'=>'90’lar • Pop ve R&B','title'=>'Whitney Houston’ın 11 Bir Numarası WH1TNEY Albümünde Buluştu','hero_title'=>'Whitney Houston’ın Bir Numaraları Tek Albümde','excerpt'=>'11 Billboard Hot 100 birincisini buluşturan WH1TNEY yayımlandı; ilk resmî Whitney Houston Barbie bebeği tanıtıldı.','url'=>oldies_page_url('whitney-houston-wh1tney-barbie-2026'),'image'=>oldies_media_url('news-august-2026/whitney-houston-2026.webp'),'alt'=>'Whitney Houston 1991 Welcome Home Heroes konserinde','key'=>'whitney-houston-wh1tney-barbie-2026'],
  ['timestamp'=>strtotime('2026-08-10 16:00:00'),'date'=>'10 Ağustos 2026','category'=>'Elvis Presley • Etkinlik','title'=>'Elvis Week 2026 Graceland’da Başladı','hero_title'=>'Elvis Week 2026 Memphis’te Başladı','excerpt'=>'8–16 Ağustos programında konserler, arşiv söyleşileri, 1956’nın 70. yılı ve geleneksel Candlelight Vigil var.','url'=>oldies_page_url('elvis-week-2026-graceland-basladi'),'image'=>oldies_media_url('news-august-2026/elvis-week-2026.webp'),'alt'=>'Elvis Presley beyaz sahne kostümüyle konserde','key'=>'elvis-week-2026-graceland-basladi'],
  ['timestamp'=>strtotime('2026-08-10 14:00:00'),'date'=>'10 Ağustos 2026','category'=>'Konser • İstanbul','title'=>'Jethro Tull 14 Kasım’da İstanbul’da','hero_title'=>'Jethro Tull İstanbul’a Geliyor','excerpt'=>'Ian Anderson liderliğindeki grup, The Curiosity Tour kapsamında Zorlu PSM Turkcell Sahnesi’nde olacak.','url'=>oldies_page_url('jethro-tull-istanbul-2026'),'image'=>oldies_media_url('news-august-2026/jethro-tull-istanbul-2026.webp'),'alt'=>'Ian Anderson flüt çalarken Jethro Tull sahnede','key'=>'jethro-tull-istanbul-2026'],
  ['timestamp'=>strtotime('2026-08-10 12:00:00'),'date'=>'10 Ağustos 2026','category'=>'Toplu Haberler','title'=>'Ağustos 2026’dan Oldies Music Haberleri','hero_title'=>'Ağustos Ayının Kısa Müzik Haberleri','excerpt'=>'Neil Young, Heart, Roland Orzabal, Neil Peart, Elvis Costello, turneler, sağlık açıklamaları ve müzik dünyasının vedaları.','url'=>oldies_page_url('agustos-2026-oldies-music-haberleri'),'image'=>oldies_media_url('news-august-2026/august-2026-roundup.svg'),'alt'=>'Ağustos 2026 Oldies Music haberleri','key'=>'agustos-2026-oldies-music-haberleri'],
  ['timestamp'=>strtotime('2026-08-08 14:00:00'),'date'=>'8 Ağustos 2026','category'=>'80’ler ve 90’lar • Pop','title'=>'Madonna ve Kylie Minogue’dan İlk Stüdyo İş Birliği','hero_title'=>'Madonna ve Kylie Aynı Şarkıda Buluştu','excerpt'=>'İki pop yıldızı, Amsterdam’daki sürpriz canlı buluşmanın ardından Love Sensation (Afterhours Mix)i yayımladı.','url'=>oldies_page_url('madonna-kylie-minogue-love-sensation'),'image'=>oldies_media_url('news-august-2026/madonna-kylie-2026.webp'),'alt'=>'Madonna ve Kylie Minogue konser sahnelerinde','key'=>'madonna-kylie-minogue-love-sensation'],
  ['timestamp'=>strtotime('2026-08-08 11:00:00'),'date'=>'8 Ağustos 2026','category'=>'70’ler • Fleetwood Mac','title'=>'Stevie Nicks ve Lindsey Buckingham Arasındaki Buzlar Eridi','hero_title'=>'Stevie Nicks ve Lindsey Buckingham Yeniden Konuşuyor','excerpt'=>'Fleetwood Mac belgeselinin hazırlığı eski kırgınlıkları yumuşattı; fakat henüz bir yeniden birleşme açıklanmadı.','url'=>oldies_page_url('stevie-nicks-lindsey-buckingham-barisma'),'image'=>oldies_media_url('news-august-2026/fleetwood-mac-2026.webp'),'alt'=>'Stevie Nicks Fleetwood Mac konserinde','key'=>'stevie-nicks-lindsey-buckingham-barisma'],
  ['timestamp'=>strtotime('2026-08-03 12:00:00'),'date'=>'3 Ağustos 2026','category'=>'90’lar • Geri Dönüş','title'=>'New Radicals 28 Yıl Sonra Yeni Şarkıyla Döndü','hero_title'=>'New Radicals’tan 28 Yıl Sonra Yeni Şarkı','excerpt'=>'You Get What You Give ile hatırlanan grup, One Night Only (Break Loose Break Free!) adlı yeni ve özgün kayıtla döndü.','url'=>oldies_page_url('new-radicals-28-yil-sonra-yeni-sarki'),'image'=>oldies_media_url('news-august-2026/new-radicals-2026.svg'),'alt'=>'New Radicals 28 yıl sonra yeni şarkı haber görseli','key'=>'new-radicals-28-yil-sonra-yeni-sarki'],
  ['timestamp'=>strtotime('2026-08-01 12:00:00'),'date'=>'1 Ağustos 2026','category'=>'Efsanelerden Gelişmeler','title'=>'Paul McCartney’ye Kariyerinin İlk Mercury Prize Adaylığı','hero_title'=>'Paul McCartney’den Kariyerinde Bir İlk','excerpt'=>'The Boys of Dungeon Lane, UK listesinin zirvesinden Mercury Prize’ın 12 albümlük kısa listesine uzandı.','url'=>oldies_page_url('paul-mccartney-ilk-mercury-prize-adayligi-2026'),'image'=>oldies_media_url('paul-mccartney-mercury-2026.webp'),'alt'=>'Paul McCartney, 2026 tarihli The Boys of Dungeon Lane portresinde','key'=>'paul-mccartney-ilk-mercury-prize-adayligi-2026'],
  ['timestamp'=>strtotime('2026-07-31 12:00:00'),'date'=>'31 Temmuz 2026','category'=>'Konserlerden','title'=>'Bon Jovi’den MSG’de Yedi Yıl Sonra Bir İlk','hero_title'=>'Bon Jovi’den Madison Square Garden’da Bir İlk','excerpt'=>'“Bed of Roses” ve “Always” yeniden canlı repertuvarda; New York konserlerinin doğrulanmış hikâyesi.','url'=>oldies_page_url('bon-jovi-msg-always-bed-of-roses-2026'),'image'=>oldies_media_url('bon-jovi-msg-2026.webp'),'alt'=>'Jon Bon Jovi, Madison Square Garden’daki 2026 Forever Tour konserinde','key'=>'bon-jovi-msg-always-bed-of-roses-2026'],
  ['timestamp'=>strtotime('2026-07-31 10:00:00'),'date'=>'31 Temmuz 2026','category'=>'Efsanelerden Gelişmeler','title'=>'The Rolling Stones, Foreign Tongues ile İngiltere’de Zirvede','hero_title'=>'The Rolling Stones Yeni Albümüyle Zirvede','excerpt'=>'Albüm İngiltere’de 1 numara, Billboard 200’de 7 numara ve Top Album Sales listesinde lider.','url'=>oldies_page_url('rolling-stones-foreign-tongues-ingiltere-bir-numara'),'image'=>oldies_media_url('rolling-stones-foreign-tongues-hd-v39.jpg'),'alt'=>'The Rolling Stones, Foreign Tongues albüm döneminde','key'=>'rolling-stones-foreign-tongues-ingiltere-bir-numara']
 ]);
}

function oldies_latest_news_items($limit=0){
 $items=oldies_editorial_news_items();
 $q=new WP_Query(['post_type'=>'post','posts_per_page'=>40,'post_status'=>'publish','ignore_sticky_posts'=>true,'orderby'=>'date','order'=>'DESC','tax_query'=>[['taxonomy'=>'category','field'=>'slug','terms'=>['muzik-haberleri','yeni-muzik-haberleri'],'operator'=>'IN']]]);
 if($q->have_posts()){
  foreach($q->posts as $post){
   $key=(string)$post->post_name;
   $full_title=get_the_title($post);
   $hero_title=$full_title;
   if(mb_strlen($hero_title,'UTF-8')>58 && str_contains($hero_title,':')){
    $parts=explode(':',$hero_title,2);
    if(mb_strlen(trim($parts[0]),'UTF-8')>=24){$hero_title=trim($parts[0]);}
   }
   $thumb_id=get_post_thumbnail_id($post);
   $image=$thumb_id?get_the_post_thumbnail_url($post,'full'):'';
   $alt=$thumb_id?get_post_meta($thumb_id,'_wp_attachment_image_alt',true):'';
   $thumb_meta=$thumb_id?wp_get_attachment_metadata($thumb_id):[];
   $thumb_width=(int)($thumb_meta['width']??0);$thumb_height=(int)($thumb_meta['height']??0);
   $thumb_ratio=$thumb_height>0?($thumb_width/$thumb_height):0;
   $image_mode=($thumb_width>=900 && $thumb_height>=500 && $thumb_ratio>=1.32 && $thumb_ratio<=2.05)?'cover':'contain';
   if(!$image && (str_contains(mb_strtolower($full_title,'UTF-8'),'dolly parton') || str_contains($key,'dolly-parton'))){
    $image=oldies_media_url('seventies-artists/dolly-parton.webp');
    $alt='Dolly Parton, 1971 arşiv fotoğrafı';
   }
   if(!$image){$image=oldies_media_url('oldies-radyo-share.webp');}
   if(!$alt){$alt=$full_title;}
   $items[]=['timestamp'=>(int)get_post_time('U',true,$post),'date'=>get_the_date('j F Y',$post),'category'=>'Müzik Haberleri','title'=>$full_title,'hero_title'=>$hero_title,'excerpt'=>wp_trim_words(get_the_excerpt($post)?:wp_strip_all_tags($post->post_content),28,'…'),'url'=>get_permalink($post),'image'=>$image,'alt'=>$alt,'image_mode'=>$image_mode,'key'=>$key];
  }
 }
 wp_reset_postdata();
 $dedup=[];
 foreach($items as $item){if(!isset($dedup[$item['key']])){$dedup[$item['key']]=$item;}}
 $items=array_values($dedup);
 foreach($items as &$item){if(empty($item['image_mode'])){$item['image_mode']=oldies_news_image_mode($item['image']??'');}}
 unset($item);
 usort($items,fn($a,$b)=>($b['timestamp']<=>$a['timestamp']));
 return $limit>0?array_slice($items,0,$limit):$items;
}

function oldies_sixties_year_image($year){
 $year=(string)$year;
 $special=['1961'=>'year-1961-60s-v35.webp','1962'=>'year-1962-60s-v36.webp'];
 $file=$special[$year]??('year-'.$year.'-60s-v30.webp');
 return oldies_media_url($file);
}

function oldies_sixties_shop_promo(){
 $shop=oldies_url('etsy_url','https://oldiesradyo.etsy.com');
 $local_shop=oldies_url('local_shop_url','https://www.shopier.com/OldiesRadyo');
 $base=oldies_media_base_url();
 $items=[
  ['shop-wallpaper-1964.webp','1964 British Invasion Duvar Kâğıdı','Londra beat sahnesi, genç gitar grupları ve 1964 enerjisini müzik odasına taşıyan gerçek Oldies Radyo ürünü.','https://www.etsy.com/listing/4545870223/1964-british-invasion-wallpaper-retro'],
  ['shop-wallpaper-1968.webp','1968 Peace, Love & Groovy Duvar Kâğıdı','Çiçekler, barış işaretleri, gitarlar ve dönemin özgürlük duygusuyla hazırlanmış 1968 temalı gerçek Oldies Radyo ürünü.','https://www.etsy.com/listing/4541594101/1968-groovy-peace-love-van-wallpaper'],
  ['shop-shirt-mods-rockers.webp','Mods vs Rockers Tişörtü','1960’ların scooter ve motosiklet kültürü arasındaki ünlü gençlik rekabetini anlatan gerçek Oldies Radyo tasarımı.','https://www.etsy.com/listing/4540159763/mods-vs-rockers-t-shirt-1960s-street']
 ];
 echo '<section class="sixties-shop-promo"><div class="kicker">OLDIES RADYO DÜKKAN</div><div class="sixties-shop-heading"><div><h2>Oldies Radyo’nun gerçek ürünlerini keşfedin</h2><p>Tişört, kahve kupası ve duvar kâğıdı önizlemelerinin tamamı Oldies Radyo Etsy mağazasındaki güncel ilanlardan alınmıştır.</p></div><a class="btn primary" target="_blank" rel="noopener" href="'.$shop.'">Etsy mağazasını aç</a></div><div class="sixties-shop-grid">';
 foreach($items as $item){echo '<a target="_blank" rel="noopener" href="'.esc_url($item[3]).'"><img src="'.esc_url($base.$item[0]).'" alt="'.esc_attr($item[1]).'"><div><h3>'.esc_html($item[1]).'</h3><p>'.esc_html($item[2]).'</p><b>Etsy’de incele →</b></div></a>';}
 echo '</div><div class="turkiye-shop-note"><strong>Türkiye’den sipariş mi vereceksiniz?</strong><span>Oldies Radyo ürünlerini Türkiye fiyatlarıyla Shopier mağazamızdan inceleyebilirsiniz.</span><a target="_blank" rel="noopener" href="'.$local_shop.'">Shopier mağazasını aç →</a></div></section>';
}

function oldies_reel_url($key,$fallback){
 $url=trim((string)get_theme_mod($key,''));
 return esc_url($url!==''?$url:$fallback);
}
function oldies_instagram_embed($url,$label='Oldies Radyo Reel'){
 $url=preg_replace('/[?#].*$/','',trim((string)$url));
 $url=rtrim($url,'/').'/';
 if(!$url){return '';}
 return '<blockquote class="instagram-media" data-instgrm-permalink="'.esc_url($url).'" data-instgrm-version="14"><div class="instagram-embed-fallback"><span>OLDIES RADYO REELS</span><strong>'.esc_html($label).'</strong><a target="_blank" rel="noopener" href="'.esc_url($url).'">Instagram’da aç →</a></div></blockquote>';
}
function oldies_soundcloud_embed(){
 $url=get_theme_mod('soundcloud_url','https://soundcloud.com/oldiesdjmete/1950s-and-1960s-radio-program');
 if(strpos($url,'on.soundcloud.com/')!==false){$url='https://soundcloud.com/oldiesdjmete/1950s-and-1960s-radio-program';}
 $src='https://w.soundcloud.com/player/?url='.rawurlencode($url).'&color=%23a63225&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&visual=false';
 return '<iframe class="soundcloud-frame" title="Longplay – 1950s & 1960s" scrolling="no" frameborder="no" allow="autoplay" src="'.esc_url($src).'"></iframe>';
}

/**
 * WordPress veritabanında eski bir sayfa şablonu seçili kalsa bile Mete
 * Buyuran sayfasının eksiksiz profil tasarımını gösterir. Böylece başlık/slug
 * güncellemesi, sayfanın içerik ve arşiv bölümlerini ortadan kaldıramaz.
 */
function oldies_force_mete_profile_template($template){
 if(is_page(['oldiesdj','dj-mete-buyuran'])){
  $profile=locate_template('page-oldiesdj.php');
  if($profile){return $profile;}
 }
 return $template;
}
add_filter('template_include','oldies_force_mete_profile_template',99);

/**
 * 2012'de yüklenen "Oldies DJ Mete Buyuran" görseli /oldiesdj/ ek dosyası
 * adresini almış. Bu çakışma gerçek profil sayfasının aynı adreste
 * oluşturulmasını engelliyordu. Görseli silmeden yalnızca ek dosyası slug'ını
 * serbest bırakır; varsa daha önce sonuna sayı eklenmiş profil sayfasını da
 * doğru adrese taşır.
 */
function oldies_repair_oldiesdj_slug_conflict(){
 $attachments=get_posts([
  'post_type'=>'attachment',
  'post_status'=>['inherit','publish','private'],
  'name'=>'oldiesdj',
  'posts_per_page'=>-1,
  'fields'=>'ids',
  'no_found_rows'=>true
 ]);
 foreach($attachments as $attachment_id){
  wp_update_post([
   'ID'=>(int)$attachment_id,
   'post_name'=>'oldiesdj-profil-gorseli'
  ]);
 }

 if(get_page_by_path('oldiesdj',OBJECT,'page')){return;}

 $candidates=get_posts([
  'post_type'=>'page',
  'post_status'=>['publish','draft','pending','private'],
  'posts_per_page'=>-1,
  'orderby'=>'ID',
  'order'=>'ASC',
  'no_found_rows'=>true
 ]);
 foreach($candidates as $candidate){
  $candidate_slug=(string)$candidate->post_name;
  $candidate_title=wp_strip_all_tags((string)$candidate->post_title);
  if(preg_match('/^oldiesdj-[0-9]+$/',$candidate_slug) || $candidate_title==='Oldies DJ Mete Buyuran'){
   wp_update_post([
    'ID'=>(int)$candidate->ID,
    'post_name'=>'oldiesdj',
    'post_title'=>'Oldies DJ Mete Buyuran',
    'post_status'=>'publish',
    'post_parent'=>0
   ]);
   break;
  }
 }
}
add_action('init','oldies_repair_oldiesdj_slug_conflict',5);

function oldies_1950s_create_pages(){
 oldies_repair_oldiesdj_slug_conflict();
 $slug_migrations=[
  'dj-mete-buyuran'=>['oldiesdj','Oldies DJ Mete Buyuran'],
  'reels'=>['radyo-instagram','Radyo Instagram']
 ];
 foreach($slug_migrations as $old_slug=>$migration){
  $old_page=get_page_by_path($old_slug,OBJECT,'page');
  $new_page=get_page_by_path($migration[0],OBJECT,'page');
  if($old_page && !$new_page){
   wp_update_post(['ID'=>$old_page->ID,'post_name'=>$migration[0],'post_title'=>$migration[1]]);
  }
 }
 $pages=[
  ['Popüler Müzik Tarihi','populer-muzik-tarihi',0],
  ['1950’ler','1950ler',0],
  ['Rock ’n’ Roll’dan Önce','rock-n-roll-dan-once','1950ler'],
  ['Rock ’n’ Roll’un Doğuşu','rock-n-rollun-dogusu','1950ler'],
  ['Rock ’n’ Roll’dan Sonra','rock-n-roll-dan-sonra','1950ler'],
  ['1950’lerin Müzik Tarzları','muzik-tarzlari','1950ler'],
  ['1950’lerin Öne Çıkan Sanatçıları','one-cikan-sanatcilar','1950ler'],
  ['Yıllara Göre 1950’ler','yillara-gore-1950ler','1950ler'],
  ['Rockabilly','rockabilly','1950ler'],
  ['Doo-wop','doo-wop','1950ler'],
  ['Blues ve Rhythm and Blues','blues-rhythm-and-blues','1950ler'],
  ['Gospel’in Etkisi','gospel','1950ler'],
  ['Country, Western Swing ve Honky-tonk','country-western-swing','1950ler'],
  ['Crooner ve Ana Akım Pop','crooner-pop','1950ler'],
  ['Radyo, Jukebox ve Plak Kültürü','radyo-jukebox-plak','1950ler'],
  ['1950’lerde Gençlik Kültürü','genclik-kulturu','1950ler'],
  ['1950’lerin Kadın Sanatçıları','kadin-sanatcilar','1950ler'],
  ['Plak Şirketleri ve Stüdyolar','plak-sirketleri-studyolar','1950ler'],
  ['Longplay – 1950s & 1960s','longplay-1950s-1960s','1950ler'],
  ['1950: Müzik Tarihinde Bir Yıl','1950-yili','1950ler'],
  ['1951: Müzik Tarihinde Bir Yıl','1951-yili','1950ler'],
  ['1952: Müzik Tarihinde Bir Yıl','1952-yili','1950ler'],
  ['1953: Müzik Tarihinde Bir Yıl','1953-yili','1950ler'],
  ['1954: Müzik Tarihinde Bir Yıl','1954-yili','1950ler'],
  ['1955: Müzik Tarihinde Bir Yıl','1955-yili','1950ler'],
  ['1956: Müzik Tarihinde Bir Yıl','1956-yili','1950ler'],
  ['1957: Müzik Tarihinde Bir Yıl','1957-yili','1950ler'],
  ['1958: Müzik Tarihinde Bir Yıl','1958-yili','1950ler'],
  ['1959: Müzik Tarihinde Bir Yıl','1959-yili','1950ler'],
  ['Elvis Presley','elvis-presley','1950ler'],
  ['Chuck Berry','chuck-berry','1950ler'],
  ['Little Richard','little-richard','1950ler'],
  ['Fats Domino','fats-domino','1950ler'],
  ['Bo Diddley','bo-diddley','1950ler'],
  ['Buddy Holly','buddy-holly','1950ler'],
  ['Wanda Jackson','wanda-jackson','1950ler'],
  ['Ray Charles','ray-charles','1950ler'],
  ['Ruth Brown','ruth-brown','1950ler'],
  ['Big Mama Thornton','big-mama-thornton','1950ler'],
  ['Louis Jordan','louis-jordan','1950ler'],
  ['Big Joe Turner','big-joe-turner','1950ler'],
  ['Frank Sinatra','frank-sinatra','1950ler'],
  ['Nat King Cole','nat-king-cole','1950ler'],
  ['Ella Fitzgerald','ella-fitzgerald','1950ler'],
  ['Patsy Cline','patsy-cline','1950ler'],
  ['Brenda Lee','brenda-lee','1950ler'],
  ['Connie Francis','connie-francis','1950ler'],
  ['The Platters','the-platters','1950ler'],
  ['The Everly Brothers','the-everly-brothers','1950ler'],
  ['Bill Haley & His Comets','bill-haley','1950ler'],
  ['Jerry Lee Lewis','jerry-lee-lewis','1950ler'],
  ['Carl Perkins','carl-perkins','1950ler'],
  ['Gene Vincent','gene-vincent','1950ler'],
  ['Eddie Cochran','eddie-cochran','1950ler'],
  ['Ritchie Valens','ritchie-valens','1950ler'],
  ['The Crickets','the-crickets','1950ler'],
  ['The Coasters','the-coasters','1950ler'],
  ['The Drifters','the-drifters','1950ler'],
  ['Frankie Lymon & The Teenagers','frankie-lymon','1950ler'],
  ['Sam Cooke','sam-cooke','1950ler'],
  ['Jackie Wilson','jackie-wilson','1950ler'],
  ['LaVern Baker','lavern-baker','1950ler'],
  ['Etta James','etta-james','1950ler'],
  ['Dinah Washington','dinah-washington','1950ler'],
  ['Mahalia Jackson','mahalia-jackson','1950ler'],
  ['B.B. King','bb-king','1950ler'],
  ['Muddy Waters','muddy-waters','1950ler'],
  ['Howlin’ Wolf','howlin-wolf','1950ler'],
  ['Little Walter','little-walter','1950ler'],
  ['Hank Williams','hank-williams','1950ler'],
  ['Kitty Wells','kitty-wells','1950ler'],
  ['Johnny Cash','johnny-cash','1950ler'],
  ['Les Paul & Mary Ford','les-paul-mary-ford','1950ler'],
  ['Patti Page','patti-page','1950ler'],
  ['Doris Day','doris-day','1950ler'],
  ['Rosemary Clooney','rosemary-clooney','1950ler'],
  ['Perry Como','perry-como','1950ler'],
  ['Tony Bennett','tony-bennett','1950ler'],
  ['Dean Martin','dean-martin','1950ler'],
  ['Whitney Houston’ın 11 Bir Numarası WH1TNEY Albümünde Buluştu','whitney-houston-wh1tney-barbie-2026',0],
  ['New Radicals 28 Yıl Sonra Yeni Şarkıyla Döndü','new-radicals-28-yil-sonra-yeni-sarki',0],
  ['Elvis Week 2026 Graceland’da Başladı','elvis-week-2026-graceland-basladi',0],
  ['Madonna ve Kylie Minogue’dan İlk Stüdyo İş Birliği','madonna-kylie-minogue-love-sensation',0],
  ['Stevie Nicks ve Lindsey Buckingham Arasındaki Buzlar Eridi','stevie-nicks-lindsey-buckingham-barisma',0],
  ['Jethro Tull 14 Kasım’da İstanbul’da','jethro-tull-istanbul-2026',0],
  ['Ağustos 2026’dan Oldies Music Haberleri','agustos-2026-oldies-music-haberleri',0],
  ['Paul McCartney Kariyerinde Bir İlk: İlk Mercury Prize Adaylığı','paul-mccartney-ilk-mercury-prize-adayligi-2026',0],
  ['The Rolling Stones Yeni Albümü Foreign Tongues ile İngiltere’de Zirvede!','rolling-stones-foreign-tongues-ingiltere-bir-numara',0],
  ['Bon Jovi’den Madison Square Garden’da Yedi Yıl Sonra Bir İlk','bon-jovi-msg-always-bed-of-roses-2026',0],
  ['Massiel’den Diktatör Franco’ya “Hayır”','massiel-franco-1968-eurovision',0],
  ['1960’lar','1960lar',0],
  ['Yıllara Göre 1960’lar','yillara-gore-1960lar','1960lar'],
  ['1960’ların Sanatçıları','1960larin-sanatcilari','1960lar'],
  ['1960’ların Müzik Tarzları','1960larin-muzik-tarzlari','1960lar'],
  ['Britanya Müziği Dünyayı Nasıl Değiştirdi?','britanya-rotasi','1960lar'],
  ['ABD: Motown, Soul, Folk ve California','abd-rotasi','1960lar'],
  ['Avrupa ve Dünya: Fransa’dan Brezilya’ya','dunya-rotasi','1960lar'],
  ['1960’larda Fransa: Johnny Hallyday, Yé-yé ve Chanson','1960larda-fransa-muzik-kulturu','1960lar'],
  ['1960’larda İtalya: Sanremo’dan Cantautori Kuşağına','1960larda-italya-muzik-kulturu','1960lar'],
  ['1960’ların Müzikalleri: Broadway’den Karşı Kültüre','1960larin-muzikalleri','1960lar'],
  ['British Invasion: Birbirine Bağlı Sahneler','british-invasion-dosyalari','1960lar'],
  ['1960: Müzik Tarihinde Bir Yıl','1960-yili','1960lar'],
  ['1961: Müzik Tarihinde Bir Yıl','1961-yili','1960lar'],
  ['1962: Müzik Tarihinde Bir Yıl','1962-yili','1960lar'],
  ['1963: Müzik Tarihinde Bir Yıl','1963-yili','1960lar'],
  ['1964: Müzik Tarihinde Bir Yıl','1964-yili','1960lar'],
  ['1965: Müzik Tarihinde Bir Yıl','1965-yili','1960lar'],
  ['1966: Müzik Tarihinde Bir Yıl','1966-yili','1960lar'],
  ['1967: Müzik Tarihinde Bir Yıl','1967-yili','1960lar'],
  ['1968: Müzik Tarihinde Bir Yıl','1968-yili','1960lar'],
  ['1969: Müzik Tarihinde Bir Yıl','1969-yili','1960lar'],
  ['1970’ler','1970ler',0],
  ['Yıllara Göre 1970’ler','yillara-gore-1970ler','1970ler'],
  ['1970’lerin Sanatçıları','1970larin-sanatcilari','1970ler'],
  ['1970’lerin Müzik Tarzları','1970larin-muzik-tarzlari','1970ler'],
  ['1980’ler','1980lar',0],
  ['Yıllara Göre 1980’ler','yillara-gore-1980ler','1980lar'],
  ['1980’lerin Sanatçıları','1980larin-sanatcilari','1980lar'],
  ['1980’lerin Müzik Tarzları','1980larin-muzik-tarzlari','1980lar'],
  ['1990’lar','1990lar',0],
  ['Yıllara Göre 1990’lar','yillara-gore-1990ler','1990lar'],
  ['1990’ların Sanatçıları','1990larin-sanatcilari','1990lar'],
  ['1990’ların Müzik Tarzları','1990larin-muzik-tarzlari','1990lar'],
  ['Canlı Dinle','canli-dinle',0],
  ['Müzik Haberleri','muzik-haberleri',0],
  ['Müzik Tarihinde Bugün','muzik-tarihinde-bugun',0],
  ['Özel Dosyalar','ozel-dosyalar',0],
  ['Oldies Radyo Hakkında','hakkimizda',0],
  ['Oldies DJ Mete Buyuran','oldiesdj',0],
  ['Radyo Instagram','radyo-instagram',0],
  ['Instagram’dan Gelenler','instagramdan-gelenler',0],
  ['Oldies Dükkan','oldies-dukkan',0],
  ['Oldies Radyo Android Uygulaması','android-uygulamasi',0],
  ['Oldies Radyo iPhone Uygulaması','iphone-uygulamasi',0],
 ['İletişim','iletisim',0]
 ];
 foreach(oldies_late_august_2026_features() as $news_slug=>$news_feature){
   $pages[]=[(string)$news_feature['title'],$news_slug,0];
 }
 foreach(oldies_sixties_artists() as $artist_slug=>$artist_data){
   $pages[]=[(string)$artist_data['title'],$artist_slug,'1960lar'];
 }
 foreach(oldies_fifties_style_pages() as $style_slug=>$style_data){
   $pages[]=[(string)$style_data['title'],$style_slug,'1950ler'];
 }
 foreach(oldies_seventies_style_pages() as $style_slug=>$style_data){
   $pages[]=[(string)$style_data['title'],$style_slug,'1970ler'];
 }
 foreach(oldies_seventies_artists() as $artist_slug=>$artist_data){
   $pages[]=[(string)$artist_data['title'],$artist_slug,'1970ler'];
 }
 foreach(array_keys(oldies_seventies_years()) as $year){
   $pages[]=[(string)$year.': Müzik Tarihinde Bir Yıl',(string)$year.'-yili','1970ler'];
 }
 foreach(array_keys(oldies_late_decade_data('1980')['years']) as $year){$pages[]=[(string)$year.': Müzik Tarihinde Bir Yıl',(string)$year.'-yili','1980lar'];}
 foreach(array_keys(oldies_late_decade_data('1990')['years']) as $year){$pages[]=[(string)$year.': Müzik Tarihinde Bir Yıl',(string)$year.'-yili','1990lar'];}
 foreach(oldies_late_artist_index('1980') as $artist_slug=>$artist_data){$pages[]=[(string)$artist_data['name'].' — 1980’ler Kariyeri',$artist_slug,'1980lar'];}
 foreach(oldies_late_artist_index('1990') as $artist_slug=>$artist_data){$pages[]=[(string)$artist_data['name'].' — 1990’lar Kariyeri',$artist_slug,'1990lar'];}
 $parent=0; $parent1960=0; $parent1970=0; $parent1980=0; $parent1990=0;
 foreach($pages as $p){
   $is_child=($p[2]==='1950ler');
   $is_1960_child=($p[2]==='1960lar');
   $is_1970_child=($p[2]==='1970ler');
   $is_1980_child=($p[2]==='1980lar');
   $is_1990_child=($p[2]==='1990lar');
   $desired_parent=$is_child?$parent:($is_1960_child?$parent1960:($is_1970_child?$parent1970:($is_1980_child?$parent1980:($is_1990_child?$parent1990:0))));
   $actual_1970_root=$parent1970?(string)get_post_field('post_name',$parent1970):oldies_1970_root_slug();
   $path=$is_child?'1950ler/'.$p[1]:($is_1960_child?'1960lar/'.$p[1]:($is_1970_child?$actual_1970_root.'/'.$p[1]:($is_1980_child?'1980lar/'.$p[1]:($is_1990_child?'1990lar/'.$p[1]:$p[1]))));
   $existing=($p[1]==='1970ler' && !$p[2])?oldies_1970_rich_root_page():get_page_by_path($path,OBJECT,'page');

   // Eski sürümlerde alt sayfa yanlışlıkla kökte oluşturulduysa onu taşır;
   // doğru alt sayfa zaten varsa ikinci bir kopya üretmez.
   if(!$existing && ($is_child || $is_1960_child || $is_1970_child || $is_1980_child || $is_1990_child)){
     $root_candidate=get_page_by_path($p[1],OBJECT,'page');
     if($root_candidate && (int)$root_candidate->post_parent===0){$existing=$root_candidate;}
   }

   if(!$existing){
     $pid=wp_insert_post([
       'post_title'=>$p[0],
       'post_name'=>$p[1],
       'post_status'=>'publish',
       'post_type'=>'page',
       'post_parent'=>$desired_parent
     ]);
   }else{
     $pid=$existing->ID;
     $changes=['ID'=>$pid];
     $needs_update=false;
     if($existing->post_title!==$p[0]){$changes['post_title']=$p[0];$needs_update=true;}
     if((int)$existing->post_parent!==(int)$desired_parent){$changes['post_parent']=$desired_parent;$needs_update=true;}
     if($existing->post_status!=='publish'){$changes['post_status']='publish';$needs_update=true;}
     if($needs_update){wp_update_post($changes);}
   }
   if($p[1]==='1950ler'){$parent=(int)$pid;}
   if($p[1]==='1960lar'){$parent1960=(int)$pid;}
   if($p[1]==='1970ler'){$parent1970=(int)$pid;}
   if($p[1]==='1980lar'){$parent1980=(int)$pid;}
   if($p[1]==='1990lar'){$parent1990=(int)$pid;}
   if(isset(oldies_sixties_research_files()[$p[1]])){
     update_post_meta((int)$pid,'_wp_page_template','page-sixties-research.php');
   }
   if(isset(oldies_fifties_style_pages()[$p[1]])){
     update_post_meta((int)$pid,'_wp_page_template','page-1950s-style.php');
   }
   if(isset(oldies_seventies_style_pages()[$p[1]])){
     update_post_meta((int)$pid,'_wp_page_template','page-1970s-style.php');
   }
   // 1970s templates must only be assigned to children of the 1970s parent.
   // Some artists (for example Elvis Presley) legitimately exist in multiple
   // decade archives with the same slug. Slug-only assignment caused the
   // 1950s/1960s page to inherit the 1970s artist template.
   if($is_1970_child && isset(oldies_seventies_artists()[$p[1]])){
     update_post_meta((int)$pid,'_wp_page_template','template-parts/seventies-artist.php');
   }
   if($is_1970_child && preg_match('/^197[0-9]-yili$/',$p[1])){
     update_post_meta((int)$pid,'_wp_page_template','template-parts/seventies-year.php');
   }

   // Repair stale template metadata written by older theme versions.
   // A repeated artist slug may exist under several decade parents; only a
   // genuine 1970s child may keep the 1970s artist/year template.
   if(!$is_1970_child){
     $assigned_template=(string)get_post_meta((int)$pid,'_wp_page_template',true);
     if(in_array($assigned_template,['template-parts/seventies-artist.php','template-parts/seventies-year.php'],true)){
       update_post_meta((int)$pid,'_wp_page_template','default');
     }
   }
   if($p[1]==='oldiesdj'){
     update_post_meta((int)$pid,'_wp_page_template','default');
   }
 }
 flush_rewrite_rules();
}
add_action('after_switch_theme','oldies_1950s_create_pages');

/**
 * Replacing an already-active ZIP does not fire after_switch_theme. Run the
 * page synchroniser once per content schema so newly bundled archive pages do
 * not remain empty or missing after an in-place theme update.
 */
function oldies_ensure_v60_content_pages(){
 $schema='7.3.7.1';
 if(get_option('oldies_content_schema_version')===$schema){return;}
 oldies_1950s_create_pages();
 update_option('oldies_content_schema_version',$schema,false);
}
add_action('init','oldies_ensure_v60_content_pages',30);




function oldies_instagram_card(){
 $url=oldies_url('instagram_url','https://www.instagram.com/oldiesradyo/');
 $img=esc_url(get_template_directory_uri().'/assets/images/music-map.jpg');
 return '<aside class="instagram-card"><div class="instagram-card-image" style="background-image:linear-gradient(180deg,transparent,#080907e8),url('.$img.')"></div><div class="instagram-card-body"><div class="kicker">INSTAGRAM</div><h3>@oldiesradyo</h3><p>Müzik tarihinde bugün, sanatçı hikâyeleri ve dönem dosyalarını kısa videolarla keşfedin.</p><a class="btn primary" target="_blank" rel="noopener" href="'.$url.'">Instagram’da Gör</a></div></aside>';
}

function oldies_shop_promo($title='Bu dönemi üzerinizde taşıyın'){
 $items=[
  ['1956 Rock ’n’ Roll T-Shirt','1956 The Year Rock ’n’ Roll Exploded','etsy-1956-rock-roll.webp','https://www.etsy.com/listing/4510396879/1956-rock-n-roll-graphic-tee-retro-50s'],
  ['Take Me Back to 1955 T-Shirt','1950’ler gençlik ve rock ’n’ roll kültüründen ilham alan tasarım.','etsy-1955-take-me-back.webp','https://www.etsy.com/listing/4542988059/take-me-back-to-1955-shirt-vintage-1950s'],
  ['1957 Rock ’n’ Roll T-Shirt','1957’nin hızlı rock ’n’ roll enerjisini taşıyan Oldies Radyo tasarımı.','etsy-1957-rock-roll.webp','https://www.etsy.com/listing/4525643026/1957-rock-n-roll-t-shirt-vintage-retro']
 ];
 $base=esc_url(get_template_directory_uri().'/assets/images/');
 echo '<section class="inline-shop"><div class="kicker">OLDIES RADYO DÜKKAN</div><h2>'.esc_html($title).'</h2><p class="shop-disclaimer">Üç örnek de <strong>Oldies Radyo</strong> Etsy mağazasındaki gerçek ve güncel ilanlardan alınmıştır. ABD siparişleri Etsy üzerinden verilir.</p><div class="inline-products inline-products-three">';
 foreach($items as $item){
  echo '<article class="inline-product"><img src="'.$base.esc_attr($item[2]).'" alt="'.esc_attr($item[0]).'"><div><h3>'.esc_html($item[0]).'</h3><p>'.esc_html($item[1]).'</p><a class="btn primary" target="_blank" rel="noopener" href="'.esc_url($item[3]).'">Etsy’de İncele</a></div></article>';
 }
 echo '</div></section>';
}

function oldies_contact_form_notice(){
 if(empty($_GET['contact'])) return '';
 if($_GET['contact']==='sent') return '<div class="form-notice success">Mesajınız Oldies Radyo’ya ulaştı. Teşekkür ederiz.</div>';
 return '<div class="form-notice error">Mesaj gönderilemedi. Lütfen alanları kontrol ederek yeniden deneyin.</div>';
}

function oldies_handle_contact_form(){
 if(!isset($_POST['oldies_contact_nonce']) || !wp_verify_nonce($_POST['oldies_contact_nonce'],'oldies_contact')){
   wp_safe_redirect(add_query_arg('contact','error',oldies_page_url('iletisim'))); exit;
 }
 $name=sanitize_text_field($_POST['name'] ?? '');
 $email=sanitize_email($_POST['email'] ?? '');
 $subject=sanitize_text_field($_POST['subject'] ?? 'Oldies Radyo iletişim mesajı');
 $phone=sanitize_text_field($_POST['phone'] ?? '');
 $event_date=sanitize_text_field($_POST['event_date'] ?? '');
 $event_location=sanitize_text_field($_POST['event_location'] ?? '');
 $message=sanitize_textarea_field($_POST['message'] ?? '');
 $privacy=isset($_POST['privacy']) && $_POST['privacy']==='1';
 if(!$name || !is_email($email) || !$message || !$privacy){wp_safe_redirect(add_query_arg('contact','error',oldies_page_url('iletisim'))); exit;}
 $to=get_theme_mod('contact_email',get_option('admin_email'));
 $headers=['Reply-To: '.$name.' <'.$email.'>'];
 $body="Gönderen: {$name}
E-posta: {$email}
Telefon / WhatsApp: {$phone}
Konu: {$subject}
Tarih: {$event_date}
Şehir / Mekân: {$event_location}

Mesaj:
{$message}";
 $sent=wp_mail($to,'Oldies Radyo | '.$subject,$body,$headers);
 wp_safe_redirect(add_query_arg('contact',$sent?'sent':'error',oldies_page_url('iletisim'))); exit;
}
add_action('admin_post_nopriv_oldies_contact','oldies_handle_contact_form');
add_action('admin_post_oldies_contact','oldies_handle_contact_form');

function oldies_artist_data(){
 return [
 'elvis-presley'=>['Elvis Presley','Rock ’n’ Roll / Rockabilly','1954’te blues, country, gospel ve R&B etkilerini aynı yorumda buluşturarak yalnızca yeni bir yıldız değil, yeni bir kültürel çağ başlattı. Sahne enerjisi ve televizyon görünürlüğü rock ’n’ roll’u kitlesel gençlik kültürünün merkezine taşıdı.','Elvis’in önemi tek başına “ilk” olması değildir; farklı müzik geleneklerini güçlü bir kişilik ve çağdaş medya diliyle birleştirerek rock yıldızı kavramını değiştirmesidir. Sun Records dönemindeki yalın kayıtları, 1956’daki ulusal patlaması ve aynı yıl peş peşe gelen başarıları onu on yılın simgesi yaptı.','Blues’un sertliği, gospel’in duygusu ve country’nin anlatımını aynı seste birleştirdi.'],
 'chuck-berry'=>['Chuck Berry','Rock ’n’ Roll / R&B','Rock gitarının dilini, gençlik hayatının gündelik ayrıntılarıyla birleştiren büyük kurucu isimlerden biridir. Otomobiller, okul, dans ve gençlik arzuları onun şarkılarında rock ’n’ roll’un ortak sözlüğüne dönüştü.','Country, blues ve R&B etkilerini kendine özgü gitar tekniğiyle birleştirdi. Sadece sahne hareketleriyle değil, beste yapısı ve anlatım diliyle de sonraki kuşakların rock gruplarına doğrudan model oldu.','Rock ’n’ roll’a hem gitar omurgası hem gençlik hikâyesi kazandırdı.'],
 'little-richard'=>['Little Richard','Rock ’n’ Roll / Gospel','Gürültülü piyanosu, çığlıklarla yükselen vokali ve sınırsız sahne enerjisiyle 1950’lerin en sarsıcı figürlerinden biri oldu. Gospel geleneğindeki yüksek duygu ve çağrı-cevap yapısını rock ’n’ roll’un patlayıcı ritmiyle buluşturdu.','Little Richard’ın etkisi yalnızca hit kayıtlarında değil, rock yıldızının sahnede nasıl görünebileceği ve davranabileceği konusunda açtığı alandadır. Gösterişli kişiliği, teatral tavrı ve kontrolsüz enerjisi sonraki yılların rock, soul ve glam kültürünü etkiledi.','Rock ’n’ roll’un sınırlarını ses, görüntü ve sahne cesaretiyle genişletti.'],
 'fats-domino'=>['Fats Domino','New Orleans R&B','New Orleans rhythm and blues’un sıcak piyano yürüyüşlerini ve rahat vokalini geniş kitlelere taşıdı. Rock ’n’ roll’un yeni bir etiketle yükseldiği dönemde, aslında bu sesin temel taşlarından biri olduğunu gösterdi.','Boogie-woogie etkili piyanosu, güçlü ama yumuşak ritmi ve sempatik sahne kişiliğiyle hem R&B hem pop dinleyicisine ulaşabildi. Onun başarısı, rock ’n’ roll’un yalnızca gitar merkezli olmadığını da kanıtladı.','Piyanoyu rock ’n’ roll’un ana enstrümanlarından biri hâline getirdi.'],
 'bo-diddley'=>['Bo Diddley','R&B / Rock ’n’ Roll','Hipnotik ritmi, marakas katmanları ve sert gitar tonu ile rock ’n’ roll’un en özgün ritmik imzalarından birini yarattı. “Bo Diddley beat” adı verilen kalıp, sonraki rock ve pop kuşaklarında tekrar tekrar kullanıldı.','Chicago blues, Afrika kökenli ritmik yapı ve elektrik gitarı yalın ama güçlü bir forma dönüştürdü. Onun katkısı, rock ’n’ roll’un sadece melodi ve söz değil, bedensel bir ritim deneyimi olduğunu göstermesidir.','Rock müziğine kalıcı bir ritim dili bıraktı.'],
 'buddy-holly'=>['Buddy Holly','Rock ’n’ Roll / Songwriter','Kendi şarkılarını yazan, gitar çalan ve bir grup düzeni içinde çalışan genç müzisyen modeliyle modern rock grubunun öncülerinden oldu. Kısa kariyerine rağmen melodik duyarlılığı ve stüdyo yaklaşımı çok geniş bir etki yarattı.','The Crickets ile kurduğu yapı, sonraki İngiliz ve Amerikan gruplarına doğrudan örnek oldu. Sade görünümü, samimi vokali ve yenilikçi kayıt teknikleri rock yıldızının yalnızca “asi” bir figür olmak zorunda olmadığını gösterdi.','Şarkı yazarı, gitarist ve grup lideri modelini bir araya getirdi.'],
 'wanda-jackson'=>['Wanda Jackson','Rockabilly / Country','Country köklerini sert gitarlar ve güçlü ritimlerle birleştiren Wanda Jackson, rockabilly’nin en önemli kadın öncülerinden biri oldu. Gür, keskin vokali ve sahne tavrı dönemin kadın sanatçı kalıplarını zorladı.','1950’lerin müzik endüstrisi erkek yıldızları öne çıkarırken Jackson, kadınların da aynı sertlik ve enerjiyle rock ’n’ roll söyleyebileceğini gösterdi. Country kariyerini sürdürürken rockabilly kayıtlarıyla kalıcı bir miras yarattı.','Rockabilly’de kadın sanatçılar için güçlü ve bağımsız bir alan açtı.'],
 'ray-charles'=>['Ray Charles','R&B / Soul','Gospel’in çağrı-cevap duygusunu, blues ve rhythm and blues’un dünyevi anlatımıyla birleştirerek soul müziğin oluşumunda belirleyici rol oynadı. Piyanosu, düzenlemeleri ve yorumu sınır tanımayan bir müzik dili kurdu.','1950’lerin sonunda ulaştığı yaratıcı düzey, R&B’nin popüler müziğin merkezine taşınmasında büyük önem taşıdı. Country ve pop dâhil farklı türleri kendi sesine dönüştürebilmesi onu yalnızca bir dönem yıldızı değil, yüzyılın büyük yorumcularından biri yaptı.','Gospel ile R&B arasındaki duvarı yıkarak soul’un kapısını açtı.'],
 'ruth-brown'=>['Ruth Brown','Rhythm and Blues','Güçlü, esnek sesi ve ritmik yorumuyla 1950’lerin R&B listelerinin en önemli yıldızlarından biri oldu. Başarıları Atlantic Records’un yükselişinde öylesine etkiliydi ki şirket bir dönem gayriresmî olarak “Ruth’un kurduğu ev” diye anıldı.','Brown, blues sertliği ile pop duyarlılığını aynı kayıtta bir araya getirebiliyordu. Kadın vokalistlerin R&B sahnesindeki görünürlüğünü artırdı ve sonraki soul yorumcularına güçlü bir yol açtı.','R&B’nin ticari ve sanatsal merkezinde yer alan büyük kadın seslerden biriydi.'],
 'big-mama-thornton'=>['Big Mama Thornton','Blues / R&B','Derin, güçlü sesi ve otoriter sahne tavrıyla blues ile rhythm and blues’un en etkileyici yorumcularından biri oldu. Onun kayıtları, kadın vokalin yalnızca zarif veya romantik olmak zorunda olmadığını açıkça gösterdi.','Big Mama Thornton’ın müziği, blues’un sert duygusunu ve fiziksel gücünü taşıyordu. Daha sonra başka sanatçılar tarafından popülerleştirilen eserlerdeki ilk yorumları, siyah kadın sanatçıların müzik endüstrisindeki görünmez emeğini de hatırlatır.','Blues ve R&B’de ham güç, özgüven ve sahne otoritesinin simgesiydi.'],
 'frank-sinatra'=>['Frank Sinatra','Crooner / Pop','1950’lerde rock ’n’ roll yükselirken ana akım popun en sofistike yorumcularından biri olarak kariyerini yeniden kurdu. Cümleleme, nefes kontrolü ve sözlere verdiği dramatik anlamla albüm çağının büyük vokal sanatçılarından biri oldu.','Sinatra’nın bu dönemdeki önemi, yalnızca rock öncesi bir yıldız olarak kalmamasıdır. Konsept albüm yaklaşımı, güçlü orkestrasyonlar ve yetişkin duygularını işleyen repertuvarıyla pop müziğin başka bir olgun damarını temsil etti.','Rock çağında yetişkin popun ve albüm sanatının ölçüsünü yükseltti.'],
 'nat-king-cole'=>['Nat King Cole','Pop / Jazz','Piyanist köklerinden gelen zarif müzikaliteyi sıcak ve sakin vokaliyle birleştirdi. Jazz, geleneksel pop ve romantik baladlar arasında doğal biçimde dolaşarak 1950’lerin en sevilen yıldızlarından biri oldu.','Cole’un başarısı, ırksal ayrımın güçlü olduğu bir dönemde siyah bir sanatçının ana akım televizyon ve pop kültüründe ulaştığı görünürlük açısından da önemlidir. Yorumundaki sadelik ve incelik, şarkıyı hiçbir zaman gösterişe kurban etmez.','Jazz duyarlılığını geniş pop kitlesine taşıyan eşsiz bir yorumcuydu.'],
 'ella-fitzgerald'=>['Ella Fitzgerald','Jazz / Vocal','Olağanüstü ses aralığı, ritim duygusu ve scat tekniğiyle jazz vokalinin en yüksek standartlarından birini kurdu. 1950’lerde hazırladığı büyük besteci songbook albümleri, Amerikan popüler şarkı repertuvarını yeni kuşaklara taşıdı.','Fitzgerald’ın berrak diksiyonu ve müzikal zekâsı, karmaşık melodileri bile doğal gösteriyordu. Rock ’n’ roll çağında jazz vokalinin yaşayan ve yenilenen bir sanat olarak kalmasında büyük rol oynadı.','Amerikan şarkı kitabını kusursuz yorum ve doğaçlamayla yeniden tanımladı.'],
 'patsy-cline'=>['Patsy Cline','Country / Pop','1950’lerin sonunda country müzikte duygu yoğunluğu ve popa açılan yeni vokal yaklaşımıyla dikkat çekti. Güçlü sesi, kırılganlık ile otoriteyi aynı anda taşıyabiliyordu.','Asıl büyük kayıtlarının bir bölümü 1960’ların başında gelse de, 1950’lerde başlayan yükselişi Nashville Sound’un gelişimini ve country’nin daha geniş pop kitlesine ulaşmasını anlamak için önemlidir.','Country ile pop arasında kalıcı bir köprü kuran büyük kadın seslerden biriydi.'],
 'the-platters'=>['The Platters','Doo-wop / Pop','Zarif vokal armonileri ve gösterişli baladlarıyla doo-wop’u ana akım pop dinleyicisine taşıyan en başarılı gruplardan biri oldular. Grup, sokak köşesi vokal geleneği ile orkestralı pop arasında bir köprü kurdu.','The Platters’ın kayıtları, doo-wop’un yalnızca gençlik eğlencesi değil, güçlü yorum ve düzenleme gerektiren bir pop sanatı olduğunu gösterdi. Tony Williams’ın yüksek tenor vokali grubun belirgin imzasıydı.','Doo-wop armonilerini uluslararası pop standardına dönüştürdüler.'],
 'the-everly-brothers'=>['The Everly Brothers','Country / Rock ’n’ Roll','Don ve Phil Everly’nin sıkı iki sesli armonileri, country geleneğini rock ’n’ roll’un gençlik duyarlılığıyla birleştirdi. Melodik şarkıları hem dönemin pop listelerinde hem sonraki kuşakların hafızasında güçlü bir yer edindi.','Gitar ağırlıklı sade düzenlemeleri ve kardeş armonileri, The Beatles’tan Simon & Garfunkel’a kadar pek çok sanatçıyı etkiledi. Duygusal ama ölçülü yorumları rock baladının temel modellerinden birini oluşturdu.','Country armonisini modern pop ve rock vokalinin merkezine taşıdılar.'],
 'bill-haley'=>['Bill Haley & His Comets','Rock ’n’ Roll','Country ve western swing köklerinden gelen Bill Haley, güçlü backbeat ve sahneye uygun düzenlemelerle rock ’n’ roll’un geniş kitlelere ulaşmasında kritik rol oynadı.','“Rock Around the Clock”un 1955’te Blackboard Jungle ile patlaması, yeni müziği sinema salonlarından dünya çapındaki gençlik kültürüne taşıdı. Haley, Elvis öncesi geçişin en önemli köprülerinden biriydi.','Rock ’n’ roll’un kitlesel patlamasını hazırlayan başlıca grup lideriydi.'],
 'jerry-lee-lewis'=>['Jerry Lee Lewis','Rock ’n’ Roll / Piano','Piyanoyu vurmalı bir enstrüman gibi kullanan Jerry Lee Lewis, rock ’n’ roll sahnesinin en kontrolsüz ve teatral figürlerinden biri oldu.','Sun Records kayıtlarında country, gospel ve boogie-woogie etkilerini yüksek gerilimli bir performansa dönüştürdü. “Whole Lotta Shakin’ Goin’ On” ve “Great Balls of Fire” onun patlayıcı stilini özetler.','Rock piyanistinin sahnedeki sınırlarını kökten değiştirdi.'],
 'carl-perkins'=>['Carl Perkins','Rockabilly','Carl Perkins, country gitar diliyle siyah R&B ritmini birleştiren rockabilly’nin en temel besteci ve gitaristlerinden biriydi.','“Blue Suede Shoes”, rockabilly’nin hem müzikal hem kültürel manifestolarından biri oldu. Perkins’in gitar yaklaşımı George Harrison’dan birçok sonraki rock gitaristine uzanan bir etki bıraktı.','Rockabilly’ye kalıcı gitar ve şarkı yazarlığı standardı kazandırdı.'],
 'gene-vincent'=>['Gene Vincent','Rockabilly','Gene Vincent’ın kırılgan ama sert vokali ve The Blue Caps’in keskin gitar düzeni, rockabilly’nin karanlık ve asi yüzünü temsil etti.','“Be-Bop-A-Lula”, 1956 rock patlamasının en kalıcı kayıtlarından biridir. Vincent’ın sahne görüntüsü ve deri kıyafetleri sonraki rock ikonografisini etkiledi.','Rockabilly’nin asi görüntüsünü ve yoğun duygusunu güçlendirdi.'],
 'eddie-cochran'=>['Eddie Cochran','Rock ’n’ Roll','Eddie Cochran, gençlik sıkıntılarını güçlü gitar riffleri ve yalın stüdyo düzenleriyle anlatan erken rock şarkı yazarlarındandı.','“Summertime Blues” gençlerin yetişkin dünyasıyla çatışmasını mizahi ve sert bir dille anlattı. Cochran’ın kayıt tekniğine ilgisi onu yalnızca yorumcu değil, yenilikçi bir stüdyo müzisyeni yaptı.','Gençlik huzursuzluğunu modern rock şarkısına dönüştürdü.'],
 'ritchie-valens'=>['Ritchie Valens','Chicano Rock','Ritchie Valens, Meksika kökenli Amerikan müzik mirasını rock ’n’ roll’un yeni diliyle birleştiren ilk büyük genç yıldızlardan biriydi.','“La Bamba” geleneksel bir Meksika halk şarkısını elektrik gitar, davul ve gençlik enerjisiyle yeniden kurdu. Kısa kariyeri Latin kökenli rock sanatçıları için kalıcı bir sembole dönüştü.','Latin müzik mirasını ana akım rock sahnesine taşıdı.'],
 'the-crickets'=>['The Crickets','Rock ’n’ Roll','Buddy Holly ile birlikte çalışan The Crickets, iki gitar, bas ve davuldan oluşan modern rock grubu modelinin en etkili erken örneklerinden biri oldu.','Grup adı, ortak kimlik ve kendi şarkılarını çalma anlayışı özellikle The Beatles gibi sonraki toplulukları etkiledi. Kayıtları sade fakat stüdyo açısından yaratıcıydı.','Modern gitar grubunun çalışma modelini belirginleştirdiler.'],
 'the-coasters'=>['The Coasters','R&B / Vocal Group','The Coasters, mizah, karakter anlatımı ve güçlü ritmi birleştiren teatral R&B kayıtlarıyla vokal grup geleneğine farklı bir yön verdi.','Leiber ve Stoller’ın şarkıları ve prodüksiyonuyla “Yakety Yak” ve “Searchin’” gibi kayıtlar adeta kısa radyo oyunları gibi çalışıyordu.','R&B’ye mizah, tiyatro ve güçlü hikâye anlatımı kattılar.'],
 'the-drifters'=>['The Drifters','R&B / Doo-wop','The Drifters, gospel kökenli vokal gücünü şehirli R&B ve gelişmiş pop prodüksiyonuyla birleştiren en önemli vokal gruplarından biri oldu.','Clyde McPhatter döneminin ham gospel enerjisinden 1959’daki “There Goes My Baby”nin yaylı düzenlemelerine uzanan değişim, soul ve 1960’lar popunun habercisiydi.','Vokal grup müziğini soul ve stüdyo popuna bağladılar.'],
 'frankie-lymon'=>['Frankie Lymon & The Teenagers','Doo-wop','Frankie Lymon’ın çocuk yaşta yükselen tenor sesi, doo-wop’un gençlik pazarındaki gücünü simgeledi.','“Why Do Fools Fall in Love”, hem vokal armonisi hem de gerçek gençlik enerjisiyle 1950’lerin en belirgin kayıtlarından biri oldu. Grubun başarısı genç yıldız sisteminin fırsatlarını ve tehlikelerini birlikte gösterir.','Doo-wop’u doğrudan gençlik kimliğiyle birleştirdiler.'],
 'sam-cooke'=>['Sam Cooke','Gospel / Soul','Sam Cooke, gospel dünyasındaki olağanüstü vokal anlatımını seküler pop ve R&B’ye taşıyarak soul müziğin kurucu seslerinden biri oldu.','The Soul Stirrers ile gospel’de kazandığı yorum gücü, “You Send Me” ile geniş pop kitlesine ulaştı. Yumuşaklığı, teknik ustalığı gizleyen doğal bir etki yaratıyordu.','Gospel yorumculuğunu modern soul ve pop şarkıcılığına dönüştürdü.'],
 'jackie-wilson'=>['Jackie Wilson','R&B / Soul','Jackie Wilson’ın atletik sahne hareketleri, geniş ses aralığı ve dramatik vokali R&B şovmenliğinin yeni standardını oluşturdu.','“Reet Petite” ve “Lonely Teardrops” gibi kayıtlar gospel kökenli coşkuyu pop düzenlemeleriyle buluşturdu. Michael Jackson dâhil pek çok sonraki sahne sanatçısını etkiledi.','Vokal virtüözlüğü ile fiziksel sahne gösterisini birleştirdi.'],
 'lavern-baker'=>['LaVern Baker','Rhythm and Blues','LaVern Baker, blues gücü, mizah ve pop duyarlılığını bir araya getiren 1950’lerin en belirgin R&B kadın yıldızlarından biriydi.','“Tweedlee Dee” ve “Jim Dandy”, onun hem ritmik hem teatral yorumunu gösterdi. Beyaz cover kayıtlarının siyah sanatçıların başarısını gölgelediği dönemde güçlü bir özgün ses olarak kaldı.','R&B kadın vokalinin güçlü ve eğlenceli yüzünü temsil etti.'],
 'etta-james'=>['Etta James','Blues / R&B','Etta James, henüz genç yaşta blues, R&B ve doo-wop arasında dolaşan güçlü ve ham vokaliyle dikkat çekti.','1955 tarihli “The Wallflower”, dönemin cevap şarkıları kültüründe önemli yer tuttu. Sonraki büyük soul ve blues kariyerinin duygusal yoğunluğu bu erken kayıtlarda duyuluyordu.','1950’lerin R&B sahnesinden modern soul yorumculuğuna uzanan güçlü bir köprüydü.'],
 'dinah-washington'=>['Dinah Washington','Jazz / R&B','Dinah Washington, blues ifadesini jazz cümlelemesi ve pop berraklığıyla birleştiren dönemin en etkili yorumcularındandı.','R&B listelerindeki başarısını pop standartları ve jazz repertuvarıyla genişletti. Her şarkıda sözlerin duygusal merkezini keskin biçimde görünür kılıyordu.','Jazz, blues ve pop arasındaki sınırları sesiyle eritti.'],
 'mahalia-jackson'=>['Mahalia Jackson','Gospel','Mahalia Jackson’ın güçlü kontralto sesi ve derin inancı, gospel müziğini kilise sınırlarının ötesinde dünya çapında tanınan bir sanata dönüştürdü.','1950’lerde televizyon ve büyük konserler aracılığıyla geniş kitlelere ulaştı. Yorumu hem müzikal hem toplumsal ağırlık taşıyor, sivil haklar hareketinin manevi atmosferiyle de birleşiyordu.','Gospel’i uluslararası ölçekte saygın ve merkezi bir müzik haline getirdi.'],
 'bb-king'=>['B.B. King','Electric Blues','B.B. King, tek nota üzerinde bile duygu kurabilen gitar tonu ve zarif vokaliyle elektrikli blues’un en tanınabilir dilini geliştirdi.','1950’lerde yoğun turne programı ve R&B liste başarılarıyla modern blues yıldızı modelini kurdu. Gitarı Lucille ile geliştirdiği çağrı-cevap ilişkisi sonraki rock gitaristlerinin temel ilhamlarından oldu.','Elektrikli gitarı konuşan bir blues sesine dönüştürdü.'],
 'muddy-waters'=>['Muddy Waters','Chicago Blues','Muddy Waters, Mississippi Delta blues’unu Chicago’nun elektrikli ve sert şehir sesine dönüştüren merkezi figürdü.','Güçlü vokal, amplifiye gitar, armonika ve ritim bölümüyle kurduğu grup sound’u hem Chicago blues’unu hem de sonraki İngiliz rock kuşağını biçimlendirdi.','Elektrikli blues grubunun temel mimarisini kurdu.'],
 'howlin-wolf'=>['Howlin’ Wolf','Chicago Blues','Howlin’ Wolf’un devasa sesi, hipnotik riffleri ve sahne varlığı Chicago blues’un en çarpıcı yüzlerinden birini oluşturdu.','Willie Dixon besteleriyle yaptığı kayıtlar, blues’un karanlık ve fiziksel gücünü öne çıkardı. The Rolling Stones ve birçok İngiliz blues-rock grubu üzerinde doğrudan etkili oldu.','Blues’un ham gücünü unutulmaz bir ses ve sahne kişiliğine dönüştürdü.'],
 'little-walter'=>['Little Walter','Blues Harmonica','Little Walter, armonikayı amplifikatör ve mikrofonla kullanarak küçük bir eşlik enstrümanını elektrikli blues’un başrolüne taşıdı.','“Juke”, 1952’de enstrümantal bir R&B hiti oldu. Teknik yenilikleri gitar kadar güçlü, bozuk ve saldırgan bir armonika tonu yarattı.','Armonikanın ses ve rolünü kökten değiştirdi.'],
 'hank-williams'=>['Hank Williams','Country / Honky-tonk','Hank Williams, yalın melodiler ve doğrudan sözlerle aşk, yalnızlık ve kaybı Amerikan country müziğinin ortak diline dönüştürdü.','Kısa yaşamına rağmen 1950’lerin başındaki kayıtları country şarkı yazarlığının temel ölçüsünü belirledi. Etkisi rockabilly, folk ve rock sanatçılarına kadar uzandı.','Modern popüler şarkı yazarlığının en büyük hikâye anlatıcılarından biriydi.'],
 'kitty-wells'=>['Kitty Wells','Country','Kitty Wells, kadınların country müzikte bağımsız bir ticari güç olabileceğini kanıtlayan öncü yıldızlardan biriydi.','“It Wasn’t God Who Made Honky Tonk Angels”, erkek bakışına cevap veren sözleriyle 1952’de büyük bir kırılma yarattı. Kadın country sanatçılarının anlatı alanını genişletti.','Country müzikte kadın bakışını ana akımın merkezine taşıdı.'],
 'johnny-cash'=>['Johnny Cash','Country / Rockabilly','Johnny Cash’in derin sesi, sade “boom-chicka-boom” ritmi ve suç, inanç, yolculuk gibi temaları onu Sun Records döneminin en özgün isimlerinden biri yaptı.','“Folsom Prison Blues” ve “I Walk the Line”, country anlatımını rockabilly ekonomisiyle birleştirdi. Cash gençlik modasından daha geniş ve kalıcı bir karakter dünyası kurdu.','Country’nin hikâye gücünü rock çağının yalın ritmiyle birleştirdi.'],
 'les-paul-mary-ford'=>['Les Paul & Mary Ford','Pop / Guitar Innovation','Les Paul ve Mary Ford, çok kanallı kayıt, overdubbing ve elektrik gitar efektlerini pop müziğin merkezine taşıdı.','“How High the Moon” gibi kayıtlar, stüdyonun yalnızca belgeleyen değil müziği yaratan bir enstrüman olabileceğini gösterdi. Teknolojik yenilikleri sonraki tüm pop ve rock prodüksiyonlarını etkiledi.','Modern stüdyo kayıt dilinin kurucu ortaklarındandılar.'],
 'patti-page'=>['Patti Page','Traditional Pop','Patti Page’in sıcak vokali ve çoklu ses kayıt tekniği, 1950’lerin başındaki geleneksel pop sound’unun karakteristik örneklerindendi.','“The Tennessee Waltz” dev bir hit olurken country materyalinin pop pazarına taşınmasına da yardım etti. Ses katmanları dönemin stüdyo imkânlarını yaratıcı biçimde kullandı.','Country ile ana akım pop arasında zarif bir geçiş kurdu.'],
 'doris-day'=>['Doris Day','Traditional Pop','Doris Day, berrak vokali, sinema yıldızlığı ve samimi kişiliğiyle 1950’lerin popüler kültürünü müzik ve film arasında birleştirdi.','Romantik baladlardan “Whatever Will Be, Will Be (Que Sera, Sera)” gibi küresel standartlara uzanan repertuvarı, dönemin iyimser ana akım yüzünü temsil etti.','Sinema ve pop şarkıcılığını doğal bir yıldız kimliğinde buluşturdu.'],
 'rosemary-clooney'=>['Rosemary Clooney','Pop / Jazz','Rosemary Clooney, swing duyarlılığını pop berraklığıyla birleştiren güçlü ve ritmik bir yorumcuydu.','“Come On-a My House” ile büyük çıkış yaptı; ancak jazz standartlarındaki ölçülü cümlelemesi onun yalnızca novelty hitleriyle sınırlı olmadığını gösterdi.','1950’ler popunun eğlenceli ve sofistike taraflarını birlikte taşıdı.'],
 'perry-como'=>['Perry Como','Crooner / Pop','Perry Como’nun rahat, gösterişsiz vokali ve televizyon kişiliği 1950’lerin ev içi eğlence kültürünün önemli bir parçasıydı.','Televizyon programları, pop şarkıcısının yalnızca plaklarda değil haftalık olarak evlere giren güvenilir bir kişilik olabileceğini gösterdi.','Crooner geleneğini televizyon çağının sıcaklığıyla birleştirdi.'],
 'tony-bennett'=>['Tony Bennett','Crooner / Jazz Pop','Tony Bennett, güçlü vokal tekniği ve jazz duyarlılığıyla geleneksel popun en kalıcı yorumcularından biri olarak 1950’lerde yükseldi.','“Because of You” ve “Rags to Riches” gibi hitler geniş kitlelere ulaşırken, cümlelemesindeki jazz etkisi onu sıradan pop şarkıcılığından ayırdı.','Ana akım başarı ile jazz duyarlılığı arasında uzun ömürlü bir denge kurdu.'],
 'dean-martin'=>['Dean Martin','Crooner / Pop','Dean Martin’ın rahat, hafif mizahlı vokal tavrı ve sinema-televizyon görünürlüğü onu 1950’lerin en sevilen eğlence figürlerinden biri yaptı.','İtalyan-Amerikan repertuvarı, romantik baladlar ve swing parçalarını doğal bir sohbet havasıyla yorumladı. Sahnedeki zahmetsiz görünen tarzı büyük bir ustalığa dayanıyordu.','Crooner zarafetini mizah ve rahatlıkla yeniden tanımladı.']
 ];
}

function oldies_redirect_legacy_numeric_year_urls(){
  $path=trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '',PHP_URL_PATH),'/');
  $route=preg_replace('#^en/#','',$path);
  if($route==='dj-mete-buyuran'){
    wp_safe_redirect(oldies_page_url('oldiesdj'),301);
    exit;
  }
  if($route==='reels'){
    wp_safe_redirect(oldies_page_url('radyo-instagram'),301);
    exit;
  }
  if(preg_match('#^1950ler/(195[0-9])/?$#',$path,$m)){
    wp_safe_redirect(oldies_page_url('1950ler/'.$m[1].'-yili'),301);
    exit;
  }
  if(preg_match('#^1960lar/(196[0-9])/?$#',$path,$m)){
    wp_safe_redirect(oldies_page_url('1960lar/'.$m[1].'-yili'),301);
    exit;
  }
  if(oldies_1970_root_slug()==='1970ler' && ($route==='1970lar' || strpos($route,'1970lar/')===0)){
    $suffix=substr($route,strlen('1970lar'));
    wp_safe_redirect(oldies_page_url('1970ler'.$suffix),301);
    exit;
  }
  $late_legacy=['1980ler'=>'1980lar','1990ler'=>'1990lar'];
  foreach($late_legacy as $old=>$new){
    if($path===$old || strpos($path,$old.'/')===0){
      $suffix=substr($path,strlen($old));
      wp_safe_redirect(home_url('/'.$new.$suffix.'/'),301);
      exit;
    }
  }
}
add_action('template_redirect','oldies_redirect_legacy_numeric_year_urls',1);

function oldies_v36_reel_migration(){
  $replacements=[
    'reel_url_2'=>['https://www.instagram.com/reel/DRT91pZCv_4/','https://www.instagram.com/reel/DbGWI_AIbDK/'],
    'reel_url_3'=>['https://www.instagram.com/reel/DRRGHwZgpIR/','https://www.instagram.com/reel/DbWMRwRNJ5y/']
  ];
  foreach($replacements as $key=>$pair){
    $current=trim((string)get_theme_mod($key,''));
    $old_wrong_guns='https://www.instagram.com/reel/DbEPFMYChGr/';
    if($current==='' || rtrim($current,'/')===rtrim($pair[0],'/') || ($key==='reel_url_2' && rtrim($current,'/')===rtrim($old_wrong_guns,'/'))){set_theme_mod($key,$pair[1]);}
  }
}
add_action('after_switch_theme','oldies_v36_reel_migration');
add_action('init','oldies_v36_reel_migration',18);

function oldies_1950s_sync_version(){
  $version='5.6';
  if(get_option('oldies_1950s_theme_content_version')!==$version){
    oldies_1950s_create_pages();
    update_option('oldies_1950s_theme_content_version',$version);
    flush_rewrite_rules(false);
  }
}
add_action('init','oldies_1950s_sync_version',20);

/* v2.2: kalıcı özel dosya sayfası */
function oldies_v22_special_pages(){
  $title='Massiel’den Diktatör Franco’ya “Hayır”';
  $page=get_page_by_path('massiel-franco-1968-eurovision');
  if(!$page){
    wp_insert_post([
      'post_title'=>$title,
      'post_name'=>'massiel-franco-1968-eurovision',
      'post_status'=>'publish',
      'post_type'=>'page'
    ]);
    return;
  }
  if($page->post_title!==$title || $page->post_status!=='publish'){
    wp_update_post([
      'ID'=>$page->ID,
      'post_title'=>$title,
      'post_status'=>'publish'
    ]);
  }
}
add_action('after_switch_theme','oldies_v22_special_pages');
add_action('init','oldies_v22_special_pages',25);


/* v3.1: 1960'lar müzik tarzlarını bağımsız sayfalara dönüştürür. */
function oldies_v30_create_style_pages(){
  if(get_option('oldies_v30_style_pages_version')==='3.1.0'){return;}
  $parent=get_page_by_path('1960lar');
  if(!$parent){return;}
  foreach(oldies_sixties_style_pages() as $slug=>$style){
    $path='1960lar/'.$slug;
    $page=get_page_by_path($path,OBJECT,'page');
    if(!$page){
      $id=wp_insert_post([
        'post_title'=>$style['title'],
        'post_name'=>$slug,
        'post_status'=>'publish',
        'post_type'=>'page',
        'post_parent'=>$parent->ID
      ]);
    }else{
      $id=$page->ID;
      $update=['ID'=>$id]; $changed=false;
      if($page->post_title!==$style['title']){$update['post_title']=$style['title'];$changed=true;}
      if((int)$page->post_parent!==(int)$parent->ID){$update['post_parent']=$parent->ID;$changed=true;}
      if($page->post_status!=='publish'){$update['post_status']='publish';$changed=true;}
      if($changed){wp_update_post($update);}
    }
    if(!is_wp_error($id)){update_post_meta($id,'_wp_page_template','page-1960s-style.php');}
  }
  update_option('oldies_v30_style_pages_version','3.1.0');
}
add_action('after_switch_theme','oldies_v30_create_style_pages');
add_action('init','oldies_v30_create_style_pages',28);


function oldies_create_editorial_categories(){
 $cats=[
  ['Müzik Haberleri','muzik-haberleri'],
  ['Müzik Tarihinde Bugün','muzik-tarihinde-bugun'],
  ['Özel Dosyalar','ozel-dosyalar']
 ];
 foreach($cats as $cat){if(!get_term_by('slug',$cat[1],'category')){wp_insert_term($cat[0],'category',['slug'=>$cat[1]]);}}
}
add_action('after_switch_theme','oldies_create_editorial_categories');
add_action('init','oldies_create_editorial_categories',22);
