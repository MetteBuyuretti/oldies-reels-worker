<?php
/* Template Name: Oldies News Hub */
get_header();
$news_en = function_exists('oldies_is_english') && oldies_is_english();
$all_news = [];
if (!$news_en) {
    $all_news = oldies_latest_news_items();
} else {
    $news_query = new WP_Query([
        'post_type'           => 'post',
        'posts_per_page'      => 100,
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
        'orderby'             => 'date',
        'order'               => 'DESC',
        'category__in'        => [786935904],
        'lang'                => 'en',
    ]);
    foreach ($news_query->posts as $news_post) {
        $news_thumb   = get_post_thumbnail_id($news_post);
        $thumb_meta   = $news_thumb ? wp_get_attachment_metadata($news_thumb) : [];
        $thumb_width  = (int)($thumb_meta['width'] ?? 0);
        $thumb_height = (int)($thumb_meta['height'] ?? 0);
        $thumb_ratio  = $thumb_height > 0 ? ($thumb_width / $thumb_height) : 0;
        $image_mode   = !$news_thumb
            ? 'cover'
            : (($thumb_width >= 900 && $thumb_height >= 500 && $thumb_ratio >= 1.32 && $thumb_ratio <= 2.05) ? 'cover' : 'contain');

        $all_news[] = [
            'date'       => get_the_date('F j, Y', $news_post),
            'category'   => 'Music News',
            'title'      => get_the_title($news_post),
            'excerpt'    => wp_trim_words(get_the_excerpt($news_post), 28, '…'),
            'url'        => get_permalink($news_post),
            'image'      => get_the_post_thumbnail_url($news_post, 'full') ?: oldies_media_url('oldies-radyo-share.webp'),
            'alt'        => get_post_meta($news_thumb, '_wp_attachment_image_alt', true) ?: get_the_title($news_post),
            'image_mode' => $image_mode,
            'key'        => $news_post->post_name,
        ];
    }
    wp_reset_postdata();
}

$monthly_news = [];
$daily_news   = [];
foreach ($all_news as $news_item) {
    if (strpos((string)($news_item['key'] ?? ''), 'agustos-2026-oldies-music-haberleri') !== false) {
        continue;
    }
    if (preg_match('/(?:aylik-haber|monthly-news)/i', (string)($news_item['key'] ?? ''))) {
        $monthly_news[] = $news_item;
    } else {
        $daily_news[] = $news_item;
    }
}

$risky_overrides = apply_filters('oldies_news_card_media_overrides', [
    'elvis-week-2026-graceland-basladi' => ['mode' => 'contain', 'focal' => 'center center'],
], $news_en);
$focal_pattern = '/^(?:(?:left|center|right) (?:top|center|bottom)|(?:100|[0-9]{1,2})% (?:100|[0-9]{1,2})%|center (?:100|[0-9]{1,2})%)$/';
?>
<main class="news-archive-page">
    <section class="page-hero">
        <div class="wrap">
            <div class="kicker">OLDIES RADYO</div>
            <h1><?php echo $news_en ? 'Music News' : 'Yeni Haberler'; ?></h1>
            <p class="intro"><?php echo $news_en ? 'Monthly roundups and individual music stories, in separate sections.' : 'Ayın önemli gelişmelerini bir araya getiren aylık dosyalar ve ay içinde yayımlanan tekil müzik haberleri.'; ?></p>
            <nav aria-label="<?php echo $news_en ? 'News sections' : 'Haber bölümleri'; ?>">
                <a class="btn" href="#monthly-news"><?php echo $news_en ? 'Monthly News' : 'Aylık Haberler'; ?></a>
                <a class="btn" href="#daily-news"><?php echo $news_en ? 'Individual News' : 'Ay İçi Haberler'; ?></a>
            </nav>
        </div>
    </section>
    <?php foreach ([
        ['monthly-news', $news_en ? 'Monthly News' : 'Aylık Haberler', $news_en ? 'The month in review: music legends, releases and major developments.' : 'Ağustos, Eylül ve sonraki ayların toplu müzik haber dosyaları.', $monthly_news],
        ['daily-news', $news_en ? 'Individual News' : 'Ay İçi Haberler', $news_en ? 'Individual stories, from newest to oldest.' : 'Güncel gelişmeler ve tekil haberler, en yeniden eskiye.', $daily_news],
    ] as $news_section): ?>
        <section id="<?php echo esc_attr($news_section[0]); ?>" style="scroll-margin-top:100px">
            <div class="wrap article wide-article">
                <div class="section-head">
                    <div>
                        <div class="kicker"><?php echo $news_en ? 'OLDIES RADYO NEWS' : 'OLDIES RADYO HABER'; ?></div>
                        <h2><?php echo esc_html($news_section[1]); ?></h2>
                        <p><?php echo esc_html($news_section[2]); ?></p>
                    </div>
                </div>
                <div class="news-card-grid">
                    <?php if ($news_section[3]): foreach ($news_section[3] as $item):
                        $item_key    = sanitize_key((string)($item['key'] ?? ''));
                        $media_mode  = (($item['image_mode'] ?? 'contain') === 'cover') ? 'cover' : 'contain';
                        // These two verified assets need an uncropped foreground in either language.
                        $asset_path = (string) wp_parse_url((string) ($item['image'] ?? ''), PHP_URL_PATH);
                        $is_protected_asset = in_array(basename($asset_path), ['oldies-en-elvis-presley-archive.webp', 'elvis-week-2026.webp'], true);
                        if ($is_protected_asset) {
                            $media_mode = 'contain';
                        }
                        $media_focal = ($media_mode === 'cover') ? 'center 20%' : 'center center';
                        if (is_array($risky_overrides) && $item_key !== '' && isset($risky_overrides[$item_key]) && is_array($risky_overrides[$item_key])) {
                            $override = $risky_overrides[$item_key];
                            if (!empty($override['mode']) && in_array($override['mode'], ['cover', 'contain'], true)) {
                                $media_mode = $override['mode'];
                            }
                            if (!empty($override['focal']) && is_string($override['focal'])) {
                                $media_focal = $override['focal'];
                            }
                        }
                        $media_config = apply_filters('oldies_news_card_media_config', ['mode' => $media_mode, 'focal' => $media_focal], $item, $news_en);
                        $media_mode   = (is_array($media_config) && ($media_config['mode'] ?? '') === 'cover') ? 'cover' : 'contain';
                        $raw_focal    = is_array($media_config) ? trim((string)($media_config['focal'] ?? '')) : '';
                        $media_focal  = preg_match($focal_pattern, $raw_focal) ? $raw_focal : ($media_mode === 'cover' ? 'center 20%' : 'center center');
                        // Preserve founder-required no-crop behavior after optional filters too.
                        if ($is_protected_asset) {
                            $media_mode = 'contain';
                            $media_focal = 'center center';
                        }
                        $is_blurfill  = ($media_mode !== 'cover');
                        $media_url    = (string)($item['image'] ?? '');
                    ?>
                        <article class="news-card">
                            <a href="<?php echo esc_url($item['url']); ?>">
                                <figure class="news-card-media <?php echo $is_blurfill ? 'is-blurfill' : 'is-cover'; ?>" style="--news-focal:<?php echo esc_attr($media_focal); ?>">
                                    <?php if ($is_blurfill): ?>
                                        <img class="news-card-media-bg" aria-hidden="true" alt="" loading="lazy" decoding="async" src="<?php echo esc_url($media_url); ?>">
                                    <?php endif; ?>
                                    <img class="news-card-media-img" loading="lazy" decoding="async" src="<?php echo esc_url($media_url); ?>" alt="<?php echo esc_attr($item['alt']); ?>">
                                </figure>
                                <div>
                                    <span><?php echo esc_html($item['date'] . ' • ' . $news_section[1]); ?></span>
                                    <h3><?php echo esc_html($item['title']); ?></h3>
                                    <p><?php echo esc_html($item['excerpt']); ?></p>
                                    <b><?php echo $news_en ? 'Read the story →' : 'Haberi oku →'; ?></b>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; else: ?>
                        <p><?php echo $news_en ? 'No published stories in this section yet.' : 'Bu bölümde henüz yayımlanmış haber bulunmuyor.'; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</main>
<?php get_footer(); ?>
