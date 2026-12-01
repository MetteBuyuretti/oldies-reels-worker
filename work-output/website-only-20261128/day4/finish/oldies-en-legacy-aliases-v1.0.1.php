<?php
/**
 * Plugin Name: Oldies Radyo EN Legacy Alias Redirects
 * Description: Exact 301 redirects for 11 legacy EN paths and four duplicate TR artist paths to validated native-language pages.
 * Version: 1.0.1
 * Author: Oldies Radyo
 */

declare(strict_types=1);

namespace OldiesRadyo\Aliases\EnLegacyRedirect;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, array{id: int, expected_path: string}>
 */
function alias_map(): array
{
    return [
        'en/radyo-podcastler'     => ['id' => 5212, 'expected_path' => '/en/radio-podcasts/'],
        'en/radyo-instagram'      => ['id' => 5213, 'expected_path' => '/en/radio-instagram/'],
        'en/instagramdan-gelenler'=> ['id' => 5214, 'expected_path' => '/en/from-instagram/'],
        'en/android-uygulamasi'   => ['id' => 5215, 'expected_path' => '/en/android-app/'],
        'en/iphone-uygulamasi'    => ['id' => 5216, 'expected_path' => '/en/iphone-app/'],
        'en/gizlilik-politikasi'  => ['id' => 5217, 'expected_path' => '/en/privacy-policy/'],
        'en/muzik-tarihi-quiz'    => ['id' => 5218, 'expected_path' => '/en/music-history-quiz/'],
        'en/oldies-radyo-canli'   => ['id' => 1694, 'expected_path' => '/en/live-radio/'],
        'en/radyo-canli-yayin'    => ['id' => 1694, 'expected_path' => '/en/live-radio/'],
        'en/yeni-haberler'        => ['id' => 1714, 'expected_path' => '/en/music-news/'],
        'en/yeni-haberler-2'      => ['id' => 1714, 'expected_path' => '/en/music-news/'],
        '1980lar/kim-wilde-2'     => ['id' => 3518, 'expected_path' => '/1980lar/kim-wilde/', 'lang' => 'tr'],
        '1980lar/kylie-minogue-2' => ['id' => 3519, 'expected_path' => '/1980lar/kylie-minogue/', 'lang' => 'tr'],
        '1980lar/bon-jovi-2'      => ['id' => 3520, 'expected_path' => '/1980lar/bon-jovi/', 'lang' => 'tr'],
        '1990lar/radiohead-2'     => ['id' => 3521, 'expected_path' => '/1990lar/radiohead/', 'lang' => 'tr'],
    ];
}

/**
 * Pure matcher: fails closed on non-GET/HEAD, excluded contexts, query strings, encoded chars, double slashes, or suffixes.
 *
 * @return array{source_path: string, id: int, expected_path: string}|null
 */
function match_legacy_alias(string $method, string $request_uri, bool $is_excluded): ?array
{
    if ($is_excluded) {
        return null;
    }

    $normalized_method = strtoupper(trim($method));
    if ($normalized_method !== 'GET' && $normalized_method !== 'HEAD') {
        return null;
    }

    if (
        $request_uri === ''
        || str_contains($request_uri, '?')
        || str_contains($request_uri, '#')
        || str_contains($request_uri, '%')
        || str_contains($request_uri, '//')
        || str_contains($request_uri, '\\')
    ) {
        return null;
    }

    if (!preg_match('#^/([a-z0-9-]+/[a-z0-9-]+)(?:/|)$#', $request_uri, $matches)) {
        return null;
    }

    $source_path = $matches[1];
    $map = alias_map();
    if (!isset($map[$source_path])) {
        return null;
    }

    return [
        'source_path'   => $source_path,
        'id'            => $map[$source_path]['id'],
        'expected_path' => $map[$source_path]['expected_path'],
        'lang'          => $map[$source_path]['lang'] ?? 'en',
    ];
}

/**
 * Pure target validator: enforces published page, Polylang 'en', same-origin /en/ URL, expected path, and non-self target.
 *
 * @param array{source_path: string, id: int, expected_path: string} $alias
 * @param array{post_type: string, post_status: string, post_password: string, lang: string, permalink: string, home_url: string} $target_meta
 */
function validate_redirect_target(array $alias, array $target_meta): ?string
{
    $alias_lang = (string)($alias['lang'] ?? 'en');
    if ($alias_lang !== 'en' && $alias_lang !== 'tr') {
        return null;
    }
    if (
        ($target_meta['post_type'] ?? '') !== 'page'
        || ($target_meta['post_status'] ?? '') !== 'publish'
        || ($target_meta['lang'] ?? '') !== $alias_lang
        || ($target_meta['post_password'] ?? '') !== ''
    ) {
        return null;
    }

    $permalink = trim((string)($target_meta['permalink'] ?? ''));
    $home_url  = trim((string)($target_meta['home_url'] ?? ''));
    if ($permalink === '' || $home_url === '') {
        return null;
    }

    $target_parts = parse_url($permalink);
    $home_parts   = parse_url($home_url);
    if (!is_array($target_parts) || !is_array($home_parts)) {
        return null;
    }
    foreach (['query', 'fragment', 'user', 'pass'] as $forbidden_part) {
        if (isset($target_parts[$forbidden_part])) {
            return null;
        }
    }

    $target_scheme = strtolower((string)($target_parts['scheme'] ?? ''));
    $home_scheme   = strtolower((string)($home_parts['scheme'] ?? ''));
    $target_host   = strtolower((string)($target_parts['host'] ?? ''));
    $home_host     = strtolower((string)($home_parts['host'] ?? ''));
    $target_port   = $target_parts['port'] ?? null;
    $home_port     = $home_parts['port'] ?? null;

    if (
        ($target_scheme !== 'http' && $target_scheme !== 'https')
        || $target_scheme !== $home_scheme
        || $target_host === ''
        || $target_host !== $home_host
        || $target_port !== $home_port
    ) {
        return null;
    }

    $target_path = (string)($target_parts['path'] ?? '');
    if ($target_path === '' || ($alias_lang === 'en' && !str_starts_with($target_path, '/en/'))) {
        return null;
    }

    $normalized_target_path = rtrim($target_path, '/') . '/';
    $normalized_source_path = '/' . trim($alias['source_path'], '/') . '/';
    if ($normalized_target_path !== $alias['expected_path'] || $normalized_target_path === $normalized_source_path) {
        return null;
    }

    return $permalink;
}

function maybe_redirect(): void
{
    $is_excluded = is_admin()
        || wp_doing_ajax()
        || wp_doing_cron()
        || (defined('REST_REQUEST') && REST_REQUEST)
        || (defined('WP_CLI') && WP_CLI)
        || is_preview()
        || is_feed();

    $method      = isset($_SERVER['REQUEST_METHOD']) ? (string)$_SERVER['REQUEST_METHOD'] : '';
    $request_uri = isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '';

    $alias = match_legacy_alias($method, $request_uri, $is_excluded);
    if ($alias === null) {
        return;
    }

    $target_id = $alias['id'];
    $lang      = function_exists('pll_get_post_language') ? (string)pll_get_post_language($target_id, 'slug') : '';
    $permalink = get_permalink($target_id);

    $target_url = validate_redirect_target($alias, [
        'post_type'   => (string)get_post_type($target_id),
        'post_status' => (string)get_post_status($target_id),
        'post_password' => (string)get_post_field('post_password', $target_id),
        'lang'        => $lang,
        'permalink'   => is_string($permalink) ? $permalink : '',
        'home_url'    => home_url('/'),
    ]);

    if ($target_url === null) {
        return;
    }

    if (wp_safe_redirect($target_url, 301, 'Oldies EN Legacy Aliases')) {
        exit;
    }
}

add_action('template_redirect', __NAMESPACE__ . '\\maybe_redirect', -100);

