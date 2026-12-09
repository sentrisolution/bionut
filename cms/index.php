<?php
/**
 * Saytın ön kontrolleri: bütün sorğular .htaccess vasitəsilə bura yönləndirilir.
 */
require __DIR__ . '/app/bootstrap.php';
require ROOT . '/app/site.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = rawurldecode(parse_url($uri, PHP_URL_PATH) ?: '/');
if (base_path() !== '' && strpos($path, base_path()) === 0) {
    $path = substr($path, strlen(base_path()));
}
$path = '/' . ltrim($path, '/');

// Köhnə statik saytın ".../index.html" ünvanları
if (preg_match('#^(.*/)index\.html?$#', $path, $m)) {
    redirect(base_path() . $m[1], 301);
}

$trim = trim($path, '/');

// Köhnə saytın spesifikasiya PDF-ləri: yeni spesifikasiya səhifəsinə
if (preg_match('#^(?:(en|ru)/)?assets/specs/bionut-([a-z0-9-]+)-specification\.pdf$#', $trim, $m)) {
    redirect(base_path() . ($m[1] ? '/' . $m[1] : '') . '/products/' . $m[2] . '/spec/', 301);
}

// Xüsusi fayllar
if ($trim === 'sitemap.xml') { site_sitemap(); exit; }
if ($trim === 'robots.txt') { site_robots(); exit; }

// Bölmə ünvanları "/" ilə bitir (köhnə saytdakı kimi)
if ($trim !== '' && substr($path, -1) !== '/' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $q = parse_url($uri, PHP_URL_QUERY);
    redirect(base_path() . $path . '/' . ($q ? '?' . $q : ''), 301);
}

$seg = $trim === '' ? [] : explode('/', $trim);

// Dil prefiksi
if ($seg && isset(LANGS[$seg[0]])) {
    if ($seg[0] === DEFAULT_LANG) {
        array_shift($seg);
        redirect(base_path() . '/' . ($seg ? implode('/', array_map('rawurlencode', $seg)) . '/' : ''), 301);
    }
    lang(array_shift($seg));
}

$route = isset($seg[0]) ? (ROUTES[$seg[0]] ?? null) : 'home';
$slug = $seg[1] ?? null;
$extra = $seg[2] ?? null;

try {
    if ($route === 'home' && !$seg) {
        site_home();
    } elseif ($route === 'products' && $slug !== null && $extra === 'spec' && count($seg) === 3) {
        site_spec($slug);
    } elseif ($route === null && count($seg) === 1) {
        site_page($seg[0]);
    } elseif ($route !== null && count($seg) <= 2) {
        switch ($route) {
            case 'about':          $slug === null ? site_about() : site_404(); break;
            case 'products':       $slug === null ? site_products() : site_product($slug); break;
            case 'process':        $slug === null ? site_process() : site_404(); break;
            case 'certifications': $slug === null ? site_certifications() : site_404(); break;
            case 'contact':        $slug === null ? site_contact() : site_404(); break;
            case 'insights':       $slug === null ? site_insights() : site_article($slug); break;
            default:               site_404();
        }
    } else {
        site_404();
    }
} catch (Throwable $e) {
    error_log('[bionut] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (cfg('debug')) {
        throw $e;
    }
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Xəta</title><div style="font-family:sans-serif;max-width:520px;margin:15vh auto;text-align:center"><h1>Xəta baş verdi</h1><p>Zəhmət olmasa, bir az sonra yenidən cəhd edin.</p></div>';
}
