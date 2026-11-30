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
            'timestamp'  => (int)get_post_time('U', true, $news_post),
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

$current_ym           = wp_date('Y-m');
$this_month_news      = [];
$previous_months_news = [];
foreach ($daily_news as $news_item) {
    $ts = (isset($news_item['timestamp']) && is_numeric($news_item['timestamp'])) ? (int)$news_item['timestamp'] : 0;
    if ($ts > 0 && wp_date('Y-m', $ts) === $current_ym) {
        $this_month_news[] = $news_item;
    } else {
        $previous_months_news[] = $news_item;
    }
}

$resolve_monthly_banner = static function (array $item, bool $is_en): array {
    $month_names_tr = [
        1 => 'Ocak', 2 => 'Şubat', 3 => 'Mart', 4 => 'Nisan',
        5 => 'Mayıs', 6 => 'Haziran', 7 => 'Temmuz', 8 => 'Ağustos',
        9 => 'Eylül', 10 => 'Ekim', 11 => 'Kasım', 12 => 'Aralık',
    ];
    $month_names_en = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
    ];
    $month_aliases = [
        'ocak' => 1, 'january' => 1, 'jan' => 1,
        'subat' => 2, 'february' => 2, 'feb' => 2,
        'mart' => 3, 'march' => 3, 'mar' => 3,
        'nisan' => 4, 'april' => 4, 'apr' => 4,
        'mayis' => 5, 'may' => 5,
        'haziran' => 6, 'june' => 6, 'jun' => 6,
        'temmuz' => 7, 'july' => 7, 'jul' => 7,
        'agustos' => 8, 'august' => 8, 'aug' => 8,
        'eylul' => 9, 'september' => 9, 'sept' => 9, 'sep' => 9,
        'ekim' => 10, 'october' => 10, 'oct' => 10,
        'kasim' => 11, 'november' => 11, 'nov' => 11,
        'aralik' => 12, 'december' => 12, 'dec' => 12,
    ];
    $normalize = static function (string $value): string {
        $lower = function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
        return strtr($lower, ['ş' => 's', 'ğ' => 'g', 'ü' => 'u', 'ö' => 'o', 'ç' => 'c', 'ı' => 'i', 'İ' => 'i']);
    };

    $candidates = array_filter([
        (string)($item['archive_month'] ?? ''),
        (string)($item['month_year'] ?? ''),
        (string)($item['key'] ?? ''),
        (string)($item['title'] ?? ''),
    ]);

    foreach ($candidates as $candidate) {
        $norm = $normalize($candidate);
        if (!preg_match('/(?:^|[^0-9])(20\d{2})(?:[^0-9]|$)/', $norm, $year_match)) {
            continue;
        }
        foreach ($month_aliases as $alias => $num) {
            if (preg_match('/(?:^|[^a-z0-9])' . preg_quote($alias, '/') . '(?:[^a-z0-9]|$)/', $norm)) {
                $label = ($is_en ? $month_names_en[$num] : $month_names_tr[$num]) . ' ' . $year_match[1];
                return [
                    'badge'    => $label,
                    'kicker'   => $is_en ? 'MONTHLY ROUNDUP' : 'AYLIK ÖZET',
                    'has_date' => true,
                ];
            }
        }
    }

    return [
        'badge'    => (string)($item['title'] ?? ''),
        'kicker'   => $is_en ? 'MONTHLY ROUNDUP' : 'AYLIK ÖZET',
        'has_date' => false,
    ];
};

$risky_overrides = apply_filters('oldies_news_card_media_overrides', [
    'elvis-week-2026-graceland-basladi' => ['mode' => 'contain', 'focal' => 'center center'],
], $news_en);
$focal_pattern = '/^(?:(?:left|center|right) (?:top|center|bottom)|(?:100|[0-9]{1,2})% (?:100|[0-9]{1,2})%|center (?:100|[0-9]{1,2})%)$/';

$resolve_item_media = static function (array $item) use ($risky_overrides, $focal_pattern, $news_en): array {
    $item_key           = sanitize_key((string)($item['key'] ?? ''));
    $media_mode         = (($item['image_mode'] ?? 'contain') === 'cover') ? 'cover' : 'contain';
    $asset_path         = (string)wp_parse_url((string)($item['image'] ?? ''), PHP_URL_PATH);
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
    if ($is_protected_asset) {
        $media_mode  = 'contain';
        $media_focal = 'center center';
    }
    return [
        'is_blurfill' => ($media_mode !== 'cover'),
        'focal'       => $media_focal,
        'url'         => (string)($item['image'] ?? ''),
    ];
};

$media_render_index = 0;
?>
<main class="news-archive-page">
    <section class="page-hero">
        <div class="wrap">
            <div class="kicker">OLDIES RADYO</div>
            <h1><?php echo $news_en ? 'Music News' : 'Yeni Haberler'; ?></h1>
            <p class="intro"><?php echo $news_en ? 'Monthly roundups and individual music stories, in separate sections.' : 'Ayın önemli gelişmelerini bir araya getiren aylık dosyalar ve ay içinde yayımlanan tekil müzik haberleri.'; ?></p>
            <nav aria-label="<?php echo $news_en ? 'News sections' : 'Haber bölümleri'; ?>">
                <a class="btn" href="#monthly-news"><?php echo $news_en ? 'Monthly News' : 'Aylık Haberler'; ?></a>
                <a class="btn" href="#daily-news"><?php echo $news_en ? 'This Month' : 'Bu Ay'; ?></a>
                <a class="btn" href="#previous-months"><?php echo $news_en ? 'Previous Months' : 'Geçmiş Aylar'; ?></a>
            </nav>
        </div>
    </section>

    <section id="monthly-news" style="scroll-margin-top:100px">
        <div class="wrap article wide-article">
            <div class="section-head">
                <div>
                    <div class="kicker"><?php echo $news_en ? 'OLDIES RADYO NEWS' : 'OLDIES RADYO HABER'; ?></div>
                    <h2><?php echo $news_en ? 'Monthly News' : 'Aylık Haberler'; ?></h2>
                    <p><?php echo $news_en ? 'The month in review: music legends, releases and major developments.' : 'Ağustos, Eylül ve sonraki ayların toplu müzik haber dosyaları.'; ?></p>
                </div>
            </div>
            <div class="news-monthly-grid">
                <?php if ($monthly_news): foreach ($monthly_news as $item):
                    $media      = $resolve_item_media($item);
                    $banner     = $resolve_monthly_banner($item, $news_en);
                    $is_first   = ($media_render_index === 0);
                    $load_attrs = $is_first ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';
                    $media_render_index++;
                ?>
                    <article class="news-monthly-card">
                        <a href="<?php echo esc_url($item['url']); ?>">
                            <figure class="news-monthly-media <?php echo $media['is_blurfill'] ? 'is-blurfill' : 'is-cover'; ?>" style="--news-focal:<?php echo esc_attr($media['focal']); ?>">
                                <?php if ($media['is_blurfill']): ?>
                                    <img class="news-card-media-bg" aria-hidden="true" alt="" loading="lazy" decoding="async" src="<?php echo esc_url($media['url']); ?>">
                                <?php endif; ?>
                                <img class="news-monthly-media-img" <?php echo $load_attrs; ?> decoding="async" src="<?php echo esc_url($media['url']); ?>" alt="<?php echo esc_attr($item['alt']); ?>">
                            </figure>
                            <div class="news-monthly-body">
                                <div class="news-monthly-meta">
                                    <span class="news-monthly-badge"><?php echo esc_html($banner['badge']); ?></span>
                                    <span class="news-monthly-kicker"><?php echo esc_html($banner['kicker']); ?></span>
                                </div>
                                <h3><?php echo esc_html($item['title']); ?></h3>
                                <p><?php echo esc_html($item['excerpt']); ?></p>
                                <b><?php echo $news_en ? 'Read the monthly roundup →' : 'Aylık dosyayı aç →'; ?></b>
                            </div>
                        </a>
                    </article>
                <?php endforeach; else: ?>
                    <p><?php echo $news_en ? 'No published monthly roundups yet.' : 'Henüz yayımlanmış aylık dosya bulunmuyor.'; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php foreach ([
        [
            'daily-news',
            $news_en ? 'This Month' : 'Bu Ay',
            $news_en ? 'Individual stories published this month, from newest to oldest.' : 'Bu ay yayımlanan güncel gelişmeler ve tekil haberler, en yeniden eskiye.',
            $this_month_news,
            $news_en ? 'No published stories for this month yet.' : 'Bu ay için henüz yayımlanmış haber bulunmuyor.',
        ],
        [
            'previous-months',
            $news_en ? 'Previous Months' : 'Geçmiş Aylar',
            $news_en ? 'Earlier individual stories from the archive.' : 'Önceki aylardan tekil müzik haberleri ve arşiv gelişmeleri.',
            $previous_months_news,
            $news_en ? 'No archived individual stories yet.' : 'Önceki aylara ait haber bulunmuyor.',
        ],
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
                        $media      = $resolve_item_media($item);
                        $is_first   = ($media_render_index === 0);
                        $load_attrs = $is_first ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';
                        $media_render_index++;
                    ?>
                        <article class="news-card">
                            <a href="<?php echo esc_url($item['url']); ?>">
                                <figure class="news-card-media <?php echo $media['is_blurfill'] ? 'is-blurfill' : 'is-cover'; ?>" style="--news-focal:<?php echo esc_attr($media['focal']); ?>">
                                    <?php if ($media['is_blurfill']): ?>
                                        <img class="news-card-media-bg" aria-hidden="true" alt="" loading="lazy" decoding="async" src="<?php echo esc_url($media['url']); ?>">
                                    <?php endif; ?>
                                    <img class="news-card-media-img" <?php echo $load_attrs; ?> decoding="async" src="<?php echo esc_url($media['url']); ?>" alt="<?php echo esc_attr($item['alt']); ?>">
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
                        <p><?php echo esc_html($news_section[4]); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</main>
<?php get_footer(); ?>