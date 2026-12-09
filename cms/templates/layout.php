<?php
defined('ROOT') || exit;
/** @var array $meta @var string $content */
$l = lang();
$logo = setting('logo', false, 'assets/brand/bionut-logo.png');
$favicon = setting('favicon', false, $logo);
$canonical = abs_url($meta['alt'][$l] ?? url($meta['route'], $meta['slug']));
$langSwitch = function () use ($meta, $l): string {
    $parts = [];
    foreach (LANGS as $code => $name) {
        $parts[] = '<a href="' . e($meta['alt'][$code] ?? url('home', null, $code)) . '" hreflang="' . $code . '" lang="' . $code . '"' . ($code === $l ? ' aria-current="true"' : '') . '>' . LANG_SHORT[$code] . '</a>';
    }
    return '<div class="lang" role="navigation" aria-label="' . e(t('language')) . '">' . implode('<span>/</span>', $parts) . '</div>';
};
$navLinks = function (bool $mobile = false) use ($meta): string {
    $out = '';
    $a = function (array $it, string $extra = '') use ($meta): string {
        $cur = link_route($it['link']) === $meta['route'] ? ' aria-current="page"' : '';
        $tgt = $it['new_tab'] ? ' target="_blank" rel="noopener"' : '';
        return '<a href="' . e(resolve_link($it['link'])) . '"' . $cur . $tgt . '>' . e(tr($it, 'label')) . $extra . '</a>';
    };
    foreach (menu_tree() as $it) {
        $kids = $it['children'];
        $childCur = false;
        foreach ($kids as $k) if (link_route($k['link']) === $meta['route']) $childCur = true;
        if ($mobile) {
            $out .= '<li>' . $a($it, ' ' . str_replace('<svg', '<svg width="20" height="20"', si('arrow')));
            if ($kids) {
                $out .= '<ul class="m-sub">';
                foreach ($kids as $k) $out .= '<li>' . $a($k) . '</li>';
                $out .= '</ul>';
            }
            $out .= '</li>';
            continue;
        }
        if (!$kids) {
            $out .= '<li>' . $a($it) . '</li>';
            continue;
        }
        $out .= '<li class="has-sub' . ($childCur ? ' is-current' : '') . '">' . $a($it, '<svg class="caret" viewBox="0 0 12 12" width="10" height="10" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>')
            . '<ul class="sub">';
        foreach ($kids as $k) $out .= '<li>' . $a($k) . '</li>';
        $out .= '</ul></li>';
    }
    return $out;
};
$items = menu_tree();
$ogImg = $meta['og_image'] ? abs_url(media_url($meta['og_image'])) : '';
?><!doctype html>
<html lang="<?= $l ?>">
<head>
<meta charset="utf-8">
<script>document.documentElement.classList.add("js")</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<?php if ($meta['desc']): ?><meta name="description" content="<?= e(str_limit($meta['desc'], 300)) ?>"><?php endif; ?>
<?php if ($meta['noindex']): ?><meta name="robots" content="noindex"><?php else: ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<?php foreach ($meta['alt'] as $code => $href): ?><link rel="alternate" hreflang="<?= $code ?>" href="<?= e(abs_url($href)) ?>">
<?php endforeach; ?><link rel="alternate" hreflang="x-default" href="<?= e(abs_url($meta['alt'][DEFAULT_LANG] ?? url('home', null, DEFAULT_LANG))) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="Bionut">
<meta property="og:locale" content="<?= LANG_LOCALE[$l] ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<?php if ($meta['desc']): ?><meta property="og:description" content="<?= e(str_limit($meta['desc'], 300)) ?>"><?php endif; ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if ($ogImg): ?><meta property="og:image" content="<?= e($ogImg) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#1F3A2B">
<link rel="icon" href="<?= e(media_url($favicon)) ?>">
<link rel="apple-touch-icon" href="<?= e(media_url($favicon)) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Franklin:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
<?= $meta['preload'] ?>
<?php foreach ($meta['ld'] as $ld): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>
<?= setting('head_code') ?>
</head>
<body<?= $meta['body_class'] ? ' class="' . e($meta['body_class']) . '"' : '' ?>>
<a class="skip" href="#main"><?= e(t('skip')) ?></a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= e(url('home')) ?>" aria-label="Bionut, <?= e(t('home')) ?>">
      <span class="brand-mark"><img src="<?= e(media_url($logo)) ?>" alt="BIONUT logo" width="106" height="102"></span>
      <span class="brand-text"><strong>BIONUT</strong><span><?= e(setting('tagline', true)) ?></span></span>
    </a>
    <nav class="main-nav" aria-label="Main"><ul><?= $navLinks() ?></ul></nav>
    <div class="header-actions">
      <?= $langSwitch() ?>
      <a class="btn btn-primary btn-sm" href="<?= e(url('contact')) ?>"><?= e(t('contact_btn')) ?> <?= si('arrow') ?></a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-panel" aria-label="<?= e(t('menu')) ?>"><span></span></button>
    </div>
  </div>
</header>
<div class="mobile-panel" id="mobile-panel">
  <ul><?= $navLinks(true) ?></ul>
  <?= $langSwitch() ?>
  <a class="btn btn-primary" href="<?= e(url('contact')) ?>"><?= e(t('contact_btn')) ?></a>
</div>
<main id="main">
<?= $content ?>
</main>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-top">
      <div class="footer-brand">
        <a class="brand brand-foot" href="<?= e(url('home')) ?>"><span class="brand-mark"><img src="<?= e(media_url($logo)) ?>" alt="BIONUT logo" width="106" height="102" loading="lazy"></span><span class="brand-text"><strong>BIONUT</strong><span><?= e(setting('tagline', true)) ?></span></span></a>
        <p><?= e(setting('footer_tag', true)) ?></p>
        <p class="legal"><?= e(setting('legal_name', true)) ?></p>
        <?php
        $social = array_filter(['linkedin' => setting('linkedin'), 'instagram' => setting('instagram'), 'facebook' => setting('facebook'), 'youtube' => setting('youtube')]);
        $wa = preg_replace('/\D/', '', setting('whatsapp'));
        if ($social || $wa): ?>
        <div class="footer-social">
          <?php foreach ($social as $k => $href): ?><a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= ucfirst($k) ?>"><?= icon($k) ?></a><?php endforeach; ?>
          <?php if ($wa): ?><a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a><?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
      <div><h3><?= e(t('footer_company')) ?></h3><ul>
        <?php $hasInsights = false; foreach ($items as $it): if ($it['link'] === '@home') continue; if ($it['link'] === '@insights') $hasInsights = true; ?>
          <li><a href="<?= e(resolve_link($it['link'])) ?>"><?= e(tr($it, 'label')) ?></a></li>
        <?php endforeach; if (!$hasInsights): ?><li><a href="<?= e(url('insights')) ?>"><?= e(setting('insights_title', true)) ?></a></li><?php endif; ?>
        <?php foreach (pages_all() as $fp): if (!(int)$fp['in_footer']) continue; ?><li><a href="<?= e(page_url($fp['slug'])) ?>"><?= e(tr($fp, 'title')) ?></a></li><?php endforeach; ?>
      </ul></div>
      <div><h3><?= e(t('footer_products')) ?></h3><ul>
        <?php foreach (products_all() as $p): ?><li><a href="<?= e(url('products', $p['slug'])) ?>"><?= e(tr($p, 'name')) ?></a></li><?php endforeach; ?>
      </ul></div>
      <div><h3><?= e(t('footer_contact')) ?></h3>
        <ul class="footer-contact">
          <li><span class="k"><?= e(t('address')) ?></span><span><?= e(setting('address', true)) ?></span></li>
          <li><span class="k"><?= e(t('phone')) ?></span><?php foreach (phones() as $ph): ?><a href="<?= e(tel($ph)) ?>"><?= e($ph) ?></a><?php endforeach; ?></li>
          <li><span class="k"><?= e(t('email')) ?></span><a href="mailto:<?= e(main_email()) ?>"><?= e(main_email()) ?></a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span class="footer-copy"><?= e(setting('copyright')) ?></span>
      <span class="sby">website by <a href="https://sentri.az/" target="_blank" rel="noopener"><i aria-hidden="true"></i>Sentri</a></span>
    </div>
  </div>
</footer>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?= setting('body_code') ?>
</body>
</html>
