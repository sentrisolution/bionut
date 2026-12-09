<?php
/**
 * Saytın səhifələri: məlumatın bazadan oxunması və şablonların render edilməsi.
 */
defined('ROOT') || exit;

/* ================================================================ render */

function render(string $tpl, array $data = [], array $meta = []): void
{
    $meta += [
        'title' => setting('meta_title', true, 'Bionut'),
        'desc' => setting('meta_desc', true),
        'route' => 'home',
        'slug' => null,
        'alt' => null,
        'og_image' => setting('og_image', false, 'assets/img/og-image.jpg'),
        'body_class' => '',
        'ld' => [],
        'preload' => '',
        'noindex' => false,
    ];
    if ($meta['alt'] === null) {
        $meta['alt'] = [];
        foreach (array_keys(LANGS) as $l) {
            $meta['alt'][$l] = url($meta['route'], $meta['slug'], $l);
        }
    }
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . '/templates/' . $tpl . '.php';
    $content = ob_get_clean();
    require ROOT . '/templates/layout.php';
}

function page_title(string $title): string
{
    return $title . ' | Bionut';
}

function abs_url(string $path): string
{
    if (preg_match('#^https?://#', $path)) return $path;
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
    $host = cfg('site_host') ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host . $path;
}

/* ================================================================ data */

function active_rows(string $table, string $order = 'sort ASC, id ASC'): array
{
    return DB::all('SELECT * FROM ' . DB::ident($table) . ' WHERE status = 1 ORDER BY ' . $order);
}

function products_all(): array
{
    static $p = null;
    return $p ??= active_rows('products');
}

function articles_all(): array
{
    static $a = null;
    return $a ??= DB::all('SELECT * FROM articles WHERE status = 1 AND (published_at IS NULL OR published_at <= ?) ORDER BY published_at DESC, id DESC', [DB::now()]);
}

function menu_items(): array
{
    static $m = null;
    return $m ??= active_rows('menu_items');
}

/** Menyu ağacı: üst bəndlər, hər birində 'children' */
function menu_tree(): array
{
    $all = menu_items();
    $ids = array_map(fn($r) => (int)$r['id'], $all);
    $top = [];
    foreach ($all as $r) {
        if (empty($r['parent']) || !in_array((int)$r['parent'], $ids, true)) $top[(int)$r['id']] = $r + ['children' => []];
    }
    foreach ($all as $r) {
        if (!empty($r['parent']) && isset($top[(int)$r['parent']])) $top[(int)$r['parent']]['children'][] = $r;
    }
    return array_values($top);
}

function pages_all(): array
{
    static $p = null;
    return $p ??= active_rows('pages');
}

/** Sətir, vergül və ya ";" ilə ayrılmış siyahı (adminə yazılan artıq vergüllər nəzərə alınmır) */
function list_setting(string $key): array
{
    return array_values(array_filter(array_map('trim', preg_split('/[\r\n,;]+/', setting($key)))));
}

function phones(): array
{
    return array_values(array_filter(array_map(fn($v) => trim($v, " \t,;"), lines_to_array(setting('phones')))));
}

function emails(): array
{
    return list_setting('emails');
}

function main_email(): string
{
    return emails()[0] ?? 'info@bionut.az';
}

function tel(string $n): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', $n);
}

/* ================================================================ images */

function img_dims(string $path): array
{
    static $cache = [];
    if (!isset($cache[$path])) {
        $cache[$path] = [0, 0];
        $file = ROOT . '/' . ltrim($path, '/');
        if (!preg_match('#^(https?:)?//#', $path) && is_file($file)) {
            $s = @getimagesize($file);
            if ($s) $cache[$path] = [(int)$s[0], (int)$s[1]];
        }
    }
    return $cache[$path];
}

/**
 * <picture> elementi: .webp şəklin yanında eyni adlı .avif varsa, o da əlavə olunur.
 * $o: class, sizes, priority (bool), loading
 */
function pic(?string $path, string $alt = '', array $o = []): string
{
    if (!$path) return '';
    [$w, $h] = img_dims($path);
    $src = media_url($path);
    $attrs = 'src="' . e($src) . '" alt="' . e($alt) . '"' . ($w ? ' width="' . $w . '" height="' . $h . '"' : '') . ' decoding="async"';
    $attrs .= !empty($o['priority']) ? ' fetchpriority="high"' : ' loading="' . e($o['loading'] ?? 'lazy') . '"';
    if (!empty($o['class'])) $attrs .= ' class="' . e($o['class']) . '"';
    if (!empty($o['sizes'])) $attrs .= ' sizes="' . e($o['sizes']) . '"';
    $source = '';
    if (preg_match('/\.webp$/i', $path)) {
        $avif = preg_replace('/\.webp$/i', '.avif', $path);
        if (is_file(ROOT . '/' . ltrim($avif, '/'))) {
            $source = '<source type="image/avif" srcset="' . e(media_url($avif)) . '">';
        }
    }
    return '<picture>' . $source . '<img ' . $attrs . '></picture>';
}

/* ================================================================ icons */

const SITE_ICONS = [
    'arrow' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>',
    'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M7.5 12.5l3 3 6-6.5"/></svg>',
    'download' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M4 20h16"/></svg>',
    'print' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M7 9V3h10v6M7 18H4v-7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v7h-3"/><path d="M7 14h10v7H7z"/></svg>',
    'lab' => '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M15 4h10M17 4v11L7.5 31.5A3 3 0 0 0 10 36h20a3 3 0 0 0 2.5-4.5L23 15V4"/><path d="M11 26h18"/><circle cx="17" cy="31" r="1.2"/><circle cx="23" cy="29" r="1"/></svg>',
    'metal' => '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><rect x="5" y="10" width="30" height="20" rx="1"/><path d="M5 20h30"/><path d="M12 6v4M20 6v4M28 6v4M12 30v4M20 30v4M28 30v4"/><path d="M15 15l2.5 2.5L22 13"/></svg>',
    'raw' => '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><circle cx="17" cy="17" r="11"/><path d="M25 25l10 10"/><path d="M17 10c-3.5 2-5 5-4 9 3 .5 6-1 7.5-4 .8-1.8.6-3.6-.5-5z"/></svg>',
    'monitor' => '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M6 28a14 14 0 1 1 28 0"/><path d="M20 28l7-9"/><circle cx="20" cy="28" r="2"/><path d="M10 28h-4M34 28h-4M20 14v-4M10.5 18.5l-2.8-2.8M29.5 18.5l2.8-2.8"/></svg>',
    'finished' => '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M20 4l4 3.5 5-.5 1.5 5 4.5 2.5-1.5 5 1.5 5-4.5 2.5-1.5 5-5-.5L20 36l-4-3.5-5 .5-1.5-5L5 25.5l1.5-5-1.5-5L9.5 13l1.5-5 5 .5z"/><path d="M14 20.5l4 4 8-8.5"/></svg>',
    'trace' => '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><circle cx="8" cy="8" r="3"/><circle cx="32" cy="20" r="3"/><circle cx="8" cy="32" r="3"/><path d="M11 8h9a6 6 0 0 1 6 6v0a6 6 0 0 0 3 4.5M29 21.5a6 6 0 0 0-3 4.5v0a6 6 0 0 1-6 6h-9"/></svg>',
    'pin' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>',
    'phone' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 3h3.5l2 5-2.5 1.5a11 11 0 0 0 6.5 6.5L16 13.5l5 2V19a2 2 0 0 1-2 2A17 17 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>',
    'mail' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 6l9 7 9-7"/></svg>',
    'leaf' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19l7-7"/></svg>',
    'sprout' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21v-9"/><path d="M12 12c0-4-3-6-7-6 0 4 3 6 7 6zM12 10c0-3.5 2.5-6 7-6 0 4-2.5 6-7 6z"/></svg>',
    'package' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><path d="M3 7.5 12 12l9-4.5M12 12v9M7.5 5.2l9 4.6"/></svg>',
    'globe' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></svg>',
    'chev' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>',
    'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
];

function si(string $name): string
{
    return SITE_ICONS[$name] ?? '';
}

/**
 * Başlıq: *ulduz* arasındakı hissə qalın yazılır, qalanı nazik.
 * Ulduz yoxdursa sözlərin ilk hissəsi avtomatik qalın olur (referens dizayndakı kimi).
 */
function hl(string $text, float $ratio = .45): string
{
    $text = trim($text);
    if ($text === '') return '';
    if (strpos($text, '*') !== false) {
        return preg_replace('/\*(.+?)\*/u', '<strong>$1</strong>', e($text));
    }
    $words = preg_split('/\s+/u', $text);
    $n = count($words);
    if ($n < 3) return '<strong>' . e($text) . '</strong>';
    $k = max(1, (int)round($n * $ratio));
    return '<strong>' . e(implode(' ', array_slice($words, 0, $k))) . '</strong> ' . e(implode(' ', array_slice($words, $k)));
}

/** Başlığı düz mətn kimi (ulduzlarsız) qaytarır */
function plain(string $text): string
{
    return trim(str_replace('*', '', $text));
}

/* ================================================================ products */

function size_label(array $p): string
{
    return t(($p['size_kind'] ?? '') === 'sizes' ? 'sizes' : 'calibers');
}

/** Ölçüləri vergüldən sonra boşluqla göstərir */
function sizes_text(array $p): string
{
    $s = trim((string)($p['sizes'] ?? ''));
    if ($s === '') return t('upon_request');
    return implode(', ', array_map('trim', explode(',', $s)));
}

function product_rows(array $p): array
{
    $ur = t('upon_request');
    return [
        [t('moisture'), trim((string)$p['moisture']) ?: $ur],
        [size_label($p), sizes_text($p)],
        [t('packaging'), tr($p, 'packaging') ?: $ur],
        [t('origin'), setting('origin_val', true, 'Gabala, Azerbaijan')],
    ];
}

/** "Açar: dəyər" sətirləri */
function spec_info(array $p): array
{
    $out = [];
    foreach (lines_to_array($p['spec_info'] ?? '') as $line) {
        $parts = explode(':', $line, 2);
        $out[] = [trim($parts[0]), trim($parts[1] ?? '')];
    }
    return $out;
}

/**
 * Spesifikasiya cədvəli: "# Bölmə" və "Göstərici | Nəticə | Norma | Metod" sətirləri.
 * @return array<int, array{title: string, rows: array<int, string[]>}>
 */
function spec_sections(array $p): array
{
    $sections = [];
    $cur = null;
    foreach (lines_to_array($p['spec'] ?? '') as $line) {
        if ($line[0] === '#') {
            if ($cur) $sections[] = $cur;
            $cur = ['title' => trim(ltrim($line, '#')), 'rows' => []];
            continue;
        }
        if (!$cur) $cur = ['title' => '', 'rows' => []];
        $cur['rows'][] = array_map('trim', explode('|', $line));
    }
    if ($cur) $sections[] = $cur;
    return $sections;
}

function spec_href(array $p): string
{
    return !empty($p['spec_pdf']) ? media_url($p['spec_pdf']) : url('products', $p['slug']) . 'spec/';
}

/* ================================================================ certificates */

function cert_anchor(array $c): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($c['code'])), '-');
}

/** [href, sənəddirmi] */
function cert_href(array $c): array
{
    if (!empty($c['pdf'])) return [media_url($c['pdf']), true];
    return [url('certifications') . '#' . cert_anchor($c), false];
}

/* ================================================================ map */

function world_map(array $markets): string
{
    static $m = null;
    $m ??= json_decode((string)file_get_contents(ROOT . '/app/map.json'), true);
    $byCountry = [];
    foreach ($markets as $mk) {
        if ($mk['country'] !== '') $byCountry[(string)$mk['country']] = $mk;
    }
    $paths = '';
    foreach ($m['countries'] as $cid => $cd) {
        if (empty($cd['d'])) continue;
        $cid = (string)$cid;
        if (isset($byCountry[$cid])) {
            $mk = $byCountry[$cid];
            $paths .= '<path class="land market" data-code="' . e($mk['code']) . '" d="' . $cd['d'] . '"><title>' . e(tr($mk, 'name')) . '</title></path>';
        } elseif ($cid === '031') {
            $paths .= '<path class="land origin" d="' . $cd['d'] . '"><title>' . e(t('azerbaijan')) . '</title></path>';
        } else {
            $paths .= '<path class="land" d="' . $cd['d'] . '"/>';
        }
    }
    $point = function (string $code, string $cid) use ($m): ?array {
        if (isset($m['points'][$code])) return $m['points'][$code];
        $d = $m['countries'][$cid]['d'] ?? '';
        if (!preg_match_all('/(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $d, $mm)) return null;
        $xs = array_map('floatval', $mm[1]);
        $ys = array_map('floatval', $mm[2]);
        return [(min($xs) + max($xs)) / 2, (min($ys) + max($ys)) / 2];
    };
    [$ox, $oy] = $m['points']['AZ'];
    $routes = $pins = '';
    foreach ($markets as $mk) {
        $pt = $point(strtoupper($mk['code']), (string)$mk['country']);
        if (!$pt) continue;
        [$x, $y] = $pt;
        $lift = min(hypot($x - $ox, $y - $oy) * 0.32, 90);
        $cx = ($ox + $x) / 2;
        $cy = ($oy + $y) / 2 - $lift;
        $routes .= sprintf('<path class="route" data-code="%s" d="M%.1f,%.1fQ%.1f,%.1f %.1f,%.1f"/>', e($mk['code']), $ox, $oy, $cx, $cy, $x, $y);
        $pins .= sprintf('<circle class="pin" data-code="%s" data-name="%s" cx="%.1f" cy="%.1f" r="4.2"/>', e($mk['code']), e(tr($mk, 'name')), $x, $y);
    }
    $origin = sprintf('<circle class="origin-ring" cx="%.1f" cy="%.1f" r="7"/><circle class="origin-pin" cx="%.1f" cy="%.1f" r="5.5"><title>%s</title></circle>', $ox, $oy, $ox, $oy, e(str_replace(' · ', ', ', setting('tagline', true))));
    return '<div class="map-wrap"><svg class="world-map" viewBox="170 12 690 250" role="img" aria-label="' . e(plain(setting('markets_h', true))) . '">' . $paths . '<g>' . $routes . '</g><g>' . $pins . '</g>' . $origin . '</svg><div class="map-tip" aria-hidden="true"></div></div>';
}

/* ================================================================ JSON-LD */

function org_ld(): array
{
    return [
        '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Bionut',
        'legalName' => setting('legal_name', true), 'url' => abs_url(url('home', null, DEFAULT_LANG)),
        'logo' => abs_url(media_url(setting('logo', false, 'assets/brand/bionut-logo.png'))),
        'foundingDate' => '2005', 'email' => main_email(), 'telephone' => phones()[0] ?? '',
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('address', true), 'addressCountry' => 'AZ'],
    ];
}

function breadcrumb_ld(array $trail): array
{
    $items = [['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => abs_url(url('home'))]];
    foreach ($trail as $i => [$href, $label]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $label, 'item' => abs_url($href)];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

/* ================================================================ pages */

function site_home(): void
{
    $slides = active_rows('slides');
    $preload = '';
    if ($slides) {
        $first = $slides[0]['image'];
        $avif = preg_replace('/\.webp$/i', '.avif', $first);
        $preload = is_file(ROOT . '/' . $avif) && $avif !== $first
            ? '<link rel="preload" as="image" type="image/avif" href="' . e(media_url($avif)) . '" fetchpriority="high">'
            : '<link rel="preload" as="image" href="' . e(media_url($first)) . '" fetchpriority="high">';
    }
    render('home', [
        'slides' => $slides,
        'stats' => active_rows('stats'),
        'marquee' => active_rows('marquee'),
        'products' => products_all(),
        'steps' => active_rows('steps'),
        'quality' => active_rows('quality'),
        'certs' => active_rows('certificates'),
        'markets' => active_rows('markets'),
        'articles' => array_slice(articles_all(), 0, 2),
    ], [
        'title' => setting('meta_title', true, 'Bionut'),
        'desc' => setting('meta_desc', true),
        'body_class' => 'has-hero',
        'ld' => [org_ld()],
        'preload' => $preload,
    ]);
}

function site_about(): void
{
    $title = setting('about_title', true);
    render('about', [
        'facts' => active_rows('facts'),
        'values' => active_rows('company_values'),
        'team' => active_rows('team'),
        'markets' => active_rows('markets'),
        'trail' => [[url('about'), $title]],
    ], ['title' => page_title($title), 'desc' => setting('about_meta', true), 'route' => 'about']);
}

function site_products(): void
{
    $title = setting('products_title', true);
    render('products', [
        'products' => products_all(),
        'trail' => [[url('products'), $title]],
    ], ['title' => page_title($title), 'desc' => setting('products_meta', true), 'route' => 'products']);
}

function find_product(string $slug): ?array
{
    return DB::row('SELECT * FROM products WHERE slug = ? AND status = 1', [$slug]);
}

function site_product(string $slug): void
{
    $p = find_product($slug);
    if (!$p) {
        site_404();
        return;
    }
    $all = products_all();
    $idx = 0;
    foreach ($all as $i => $r) if ((int)$r['id'] === (int)$p['id']) $idx = $i;
    $related = [];
    for ($k = 1; $k <= 3 && $k < count($all); $k++) $related[] = $all[($idx + $k) % count($all)];
    $name = tr($p, 'name');
    $ld = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $name, 'description' => tr($p, 'short'),
        'image' => abs_url(media_url($p['image'])), 'brand' => ['@type' => 'Brand', 'name' => 'Bionut'],
        'countryOfOrigin' => 'AZ', 'manufacturer' => ['@type' => 'Organization', 'name' => 'Bionut']];
    $trail = [[url('products'), setting('products_title', true)], [url('products', $p['slug']), $name]];
    render('product', ['p' => $p, 'index' => $idx, 'related' => $related, 'trail' => $trail], [
        'title' => tr($p, 'meta_title') ?: page_title($name),
        'desc' => tr($p, 'meta_desc') ?: tr($p, 'short'),
        'route' => 'products', 'slug' => $p['slug'],
        'og_image' => $p['image'],
        'ld' => [$ld, breadcrumb_ld($trail)],
    ]);
}

/** Bionut blankında çap üçün spesifikasiya səhifəsi */
function site_spec(string $slug): void
{
    $p = find_product($slug);
    if (!$p) {
        site_404();
        return;
    }
    header('X-Robots-Tag: noindex');
    require ROOT . '/templates/spec.php';
}

function site_process(): void
{
    $title = setting('process_title', true);
    render('process', [
        'steps' => active_rows('steps'),
        'quality' => active_rows('quality'),
        'trail' => [[url('process'), $title]],
    ], ['title' => page_title($title), 'desc' => setting('process_meta', true), 'route' => 'process']);
}

function site_certifications(): void
{
    $title = setting('certs_title', true);
    render('certifications', [
        'certs' => active_rows('certificates'),
        'quality' => active_rows('quality'),
        'trail' => [[url('certifications'), $title]],
    ], ['title' => page_title($title), 'desc' => setting('certs_meta', true), 'route' => 'certifications']);
}

function site_insights(): void
{
    $title = setting('insights_title', true);
    render('insights', [
        'articles' => articles_all(),
        'trail' => [[url('insights'), $title]],
    ], ['title' => page_title($title), 'desc' => setting('insights_meta', true), 'route' => 'insights']);
}

function article_read_min(array $a): int
{
    return (int)$a['read_min'] > 0 ? (int)$a['read_min'] : reading_time(tr($a, 'body'));
}

function site_article(string $slug): void
{
    $a = DB::row('SELECT * FROM articles WHERE slug = ? AND status = 1', [$slug]);
    if (!$a) {
        site_404();
        return;
    }
    $title = tr($a, 'title');
    $trail = [[url('insights'), setting('insights_title', true)], [url('insights', $a['slug']), $title]];
    $others = array_values(array_filter(articles_all(), fn($x) => (int)$x['id'] !== (int)$a['id']));
    $ld = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $title,
        'datePublished' => $a['published_at'] ? date('Y-m-d', strtotime($a['published_at'])) : null, 'inLanguage' => lang(),
        'image' => $a['image'] ? abs_url(media_url($a['image'])) : null,
        'publisher' => ['@type' => 'Organization', 'name' => 'Bionut', 'logo' => ['@type' => 'ImageObject', 'url' => abs_url(media_url(setting('logo', false, 'assets/brand/bionut-logo.png')))]]];
    render('article', ['a' => $a, 'others' => array_slice($others, 0, 2), 'trail' => $trail], [
        'title' => tr($a, 'meta_title') ?: page_title($title),
        'desc' => tr($a, 'meta_desc') ?: tr($a, 'excerpt'),
        'route' => 'insights', 'slug' => $a['slug'],
        'og_image' => $a['image'] ?: null,
        'ld' => [$ld, breadcrumb_ld($trail)],
    ]);
}

function site_page(string $slug): void
{
    $pg = DB::row('SELECT * FROM pages WHERE slug = ? AND status = 1', [$slug]);
    if (!$pg) {
        site_404();
        return;
    }
    $title = tr($pg, 'title');
    $trail = [[page_url($pg['slug']), $title]];
    $alt = [];
    foreach (array_keys(LANGS) as $l) $alt[$l] = page_url($pg['slug'], $l);
    render('page', ['pg' => $pg, 'trail' => $trail], [
        'title' => tr($pg, 'meta_title') ?: page_title($title),
        'desc' => tr($pg, 'meta_desc') ?: tr($pg, 'lead'),
        'route' => 'page:' . $pg['id'],
        'alt' => $alt,
        'og_image' => $pg['image'] ?: null,
        'ld' => [breadcrumb_ld($trail)],
    ]);
}

function site_contact(): void
{
    $state = ['ok' => false, 'error' => '', 'old' => []];
    if (is_post()) {
        $state = contact_submit();
        $ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
        if ($ajax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => $state['ok'], 'message' => $state['ok'] ? t('f_success') : $state['error']], JSON_UNESCAPED_UNICODE);
            return;
        }
        if ($state['ok']) {
            flash(t('f_success'));
            redirect(url('contact') . '#enquiry');
        }
    }
    $title = setting('contact_title', true);
    $prefill = ['product' => (string)($_GET['product'] ?? ''), 'message' => ''];
    if (!empty($_GET['cert'])) {
        $prefill['message'] = sprintf(t('cert_request_msg'), mb_substr((string)$_GET['cert'], 0, 60));
    }
    render('contact', [
        'state' => $state,
        'prefill' => $prefill,
        'products' => products_all(),
        'trail' => [[url('contact'), $title]],
    ], ['title' => page_title($title), 'desc' => setting('contact_meta', true), 'route' => 'contact']);
}

function contact_submit(): array
{
    $f = fn(string $k, int $n) => trim(mb_substr((string)($_POST[$k] ?? ''), 0, $n));
    $old = [
        'name' => $f('name', 150), 'company' => $f('company', 190), 'email' => $f('email', 150), 'phone' => $f('phone', 40),
        'country' => $f('country', 90), 'product' => $f('product', 190), 'volume' => $f('volume', 60), 'message' => $f('message', 5000),
    ];
    $res = ['ok' => false, 'error' => '', 'old' => $old];
    if (!csrf_check()) {
        $res['error'] = t('f_expired');
        return $res;
    }
    // Spam qoruması: gizli sahə doldurulubsa və ya forma çox tez göndərilibsə, səssizcə "uğurlu" cavab veririk
    if (!empty($_POST['website']) || (isset($_POST['_ts']) && time() - (int)$_POST['_ts'] < 3)) {
        return ['ok' => true, 'error' => '', 'old' => []];
    }
    $phoneOk = $old['phone'] === '' || preg_match('/^[0-9+()\s.-]{6,25}$/', $old['phone']);
    if ($old['name'] === '' || $old['company'] === '' || $old['message'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL) || !$phoneOk) {
        $res['error'] = t('f_required');
        return $res;
    }
    $recent = (int)DB::val('SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 600)]);
    if ($recent >= 5) {
        $res['error'] = t('f_too_many');
        return $res;
    }
    // Məhsul adı (slug göndərilir)
    $productName = '';
    if ($old['product'] !== '') {
        $pr = DB::row('SELECT name_az, name_en FROM products WHERE slug = ?', [$old['product']]);
        $productName = $pr ? ($pr['name_en'] ?: $pr['name_az']) : $old['product'];
    }
    $old['product'] = $productName;
    $subject = t('f_subject') . ': ' . ($old['company'] ?: $old['name']);
    $source = mb_substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 290);
    DB::insert('messages', $old + ['subject' => $subject, 'source' => $source, 'lang' => lang(), 'ip' => client_ip(), 'is_read' => 0, 'created_at' => DB::now()]);

    $to = setting('contact_recipient') ?: main_email();
    $body = "Saytdan yeni qiymət sorğusu (" . strtoupper(lang()) . ")\n\n"
        . "Ad, soyad: {$old['name']}\nŞirkət: {$old['company']}\nE-poçt: {$old['email']}\nTelefon: {$old['phone']}\n"
        . "Ölkə: {$old['country']}\nMəhsul: " . ($productName ?: '-') . "\nTəxmini həcm (MT): {$old['volume']}\n\n"
        . "Mesaj:\n{$old['message']}\n\nSəhifə: $source\nIP: " . client_ip() . "\n";
    try {
        send_mail($to, 'Bionut | ' . $subject, $body, $old['email'], $old['name']);
    } catch (Throwable $e) {
        // Sorğu bazada saxlanılıb (admin paneldə görünür); e-poçt xətasını loga yazırıq
        error_log('[bionut] mail: ' . $e->getMessage());
    }
    return ['ok' => true, 'error' => '', 'old' => []];
}

function site_404(): void
{
    http_response_code(404);
    render('404', [], ['title' => page_title(t('not_found_h')), 'desc' => t('not_found_p'), 'noindex' => true]);
}

/* ================================================================ sitemap / robots */

function site_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $items = [];
    foreach (['home', 'about', 'products', 'process', 'certifications', 'contact', 'insights'] as $r) $items[] = [$r, null, null];
    foreach (products_all() as $p) $items[] = ['products', $p['slug'], $p['updated_at']];
    foreach (articles_all() as $a) $items[] = ['insights', $a['slug'], $a['updated_at']];
    foreach (pages_all() as $pg) $items[] = ['@page', $pg['slug'], $pg['updated_at']];
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($items as [$r, $slug, $mod]) {
        foreach (array_keys(LANGS) as $l) {
            $u = fn($lng) => $r === '@page' ? page_url($slug, $lng) : url($r, $slug, $lng);
            echo '<url><loc>' . e(abs_url($u($l))) . '</loc>';
            foreach (array_keys(LANGS) as $l2) {
                echo '<xhtml:link rel="alternate" hreflang="' . $l2 . '" href="' . e(abs_url($u($l2))) . '"/>';
            }
            if ($mod) echo '<lastmod>' . date('Y-m-d', strtotime($mod)) . '</lastmod>';
            echo "</url>\n";
        }
    }
    echo '</urlset>';
}

function site_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /admin/\nDisallow: /install/\nAllow: /\n\nSitemap: " . abs_url(base_path() . '/sitemap.xml') . "\n";
}

/* ================================================================ mail */

/**
 * E-poçt göndərir: parametrlərdə SMTP server göstərilibsə SMTP ilə, yoxsa PHP mail() ilə.
 * @throws RuntimeException
 */
function send_mail(string $to, string $subject, string $body, string $replyTo = '', string $replyName = ''): void
{
    $recipients = array_values(array_filter(array_map('trim', preg_split('/[,;\s]+/', $to)), fn($v) => filter_var($v, FILTER_VALIDATE_EMAIL)));
    if (!$recipients) throw new RuntimeException('Alıcı e-poçt ünvanı yoxdur.');
    $host = preg_replace('/^www\./', '', preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'bionut.az'));
    $from = setting('mail_from') ?: (setting('smtp_user') && filter_var(setting('smtp_user'), FILTER_VALIDATE_EMAIL) ? setting('smtp_user') : 'noreply@' . $host);
    $enc = fn(string $s) => '=?UTF-8?B?' . base64_encode($s) . '?=';
    $headers = [
        'Date: ' . date('r'),
        'From: ' . $enc('Bionut website') . ' <' . $from . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
        'X-Mailer: Bionut',
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . ($replyName ? $enc($replyName) . ' ' : '') . '<' . $replyTo . '>';
    }
    $encodedBody = chunk_split(base64_encode($body));

    if (setting('smtp_host')) {
        smtp_send($recipients, $from, $enc($subject), $headers, $encodedBody);
        return;
    }
    if (!function_exists('mail')) throw new RuntimeException('mail() funksiyası serverdə yoxdur. SMTP parametrlərini doldurun.');
    if (!@mail(implode(', ', $recipients), $enc($subject), $encodedBody, implode("\r\n", $headers), '-f' . $from)) {
        if (!@mail(implode(', ', $recipients), $enc($subject), $encodedBody, implode("\r\n", $headers))) {
            throw new RuntimeException('mail() göndərə bilmədi.');
        }
    }
}

function smtp_send(array $to, string $from, string $subject, array $headers, string $body): void
{
    $host = setting('smtp_host');
    $secure = setting('smtp_secure', false, 'ssl');
    $port = (int)(setting('smtp_port') ?: ($secure === 'ssl' ? 465 : 587));
    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true]]);
    $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) throw new RuntimeException("SMTP qoşulmadı: $errstr ($errno)");
    stream_set_timeout($fp, 15);
    $read = function () use ($fp): string {
        $data = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') break;
        }
        return $data;
    };
    $cmd = function (string $c, array $ok) use ($fp, $read): string {
        if ($c !== '') fwrite($fp, $c . "\r\n");
        $r = $read();
        if (!in_array((int)substr($r, 0, 3), $ok, true)) {
            throw new RuntimeException('SMTP xətası: ' . trim($r) . ' (' . preg_replace('/^(AUTH|PASS).*/', '$1 ***', $c) . ')');
        }
        return $r;
    };
    $ehlo = 'EHLO ' . (preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'localhost') ?: 'localhost');
    $cmd('', [220]);
    $cmd($ehlo, [250]);
    if ($secure === 'tls') {
        $cmd('STARTTLS', [220]);
        if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('STARTTLS alınmadı.');
        $cmd($ehlo, [250]);
    }
    if (setting('smtp_user') !== '') {
        $cmd('AUTH LOGIN', [334]);
        $cmd(base64_encode(setting('smtp_user')), [334]);
        $cmd(base64_encode(setting('smtp_pass')), [235]);
    }
    $cmd('MAIL FROM:<' . $from . '>', [250]);
    foreach ($to as $r) $cmd('RCPT TO:<' . $r . '>', [250, 251]);
    $cmd('DATA', [354]);
    $msg = implode("\r\n", array_merge($headers, ['To: ' . implode(', ', $to), 'Subject: ' . $subject])) . "\r\n\r\n" . $body;
    $msg = preg_replace('/^\./m', '..', str_replace(["\r\n", "\n"], ["\n", "\r\n"], $msg));
    $cmd($msg . "\r\n.", [250]);
    $cmd('QUIT', [221]);
    fclose($fp);
}
