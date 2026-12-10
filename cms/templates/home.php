<?php
defined('ROOT') || exit;
/** @var array $slides @var array $stats @var array $marquee @var array $products @var array $steps @var array $quality @var array $certs @var array $markets @var array $articles */
$show = fn(string $k) => setting('show_' . $k, false, '1') === '1';
$feat = $products[0] ?? null;
$pointIcons = ['leaf', 'lab', 'package', 'globe', 'sprout'];
?>
<section class="hero hero-full" aria-roledescription="carousel">
  <div class="hero-media">
    <div class="hero-slides">
      <?php foreach ($slides as $i => $s): ?>
        <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>" data-cap="<?= e(tr($s, 'caption')) ?>"><?= pic($s['image'], tr($s, 'caption'), ['sizes' => '(max-width: 900px) 100vw, 64vw', 'priority' => $i === 0, 'loading' => $i < 2 ? 'eager' : 'lazy']) ?></div>
      <?php endforeach; ?>
    </div>
    <div class="hero-fade" aria-hidden="true"></div>
  </div>
  <div class="wrap hero-inner">
    <div class="hero-copy">
      <span class="eyebrow hero-anim" style="--d:0"><?= e(setting('home_eyebrow', true)) ?></span>
      <h1 class="hero-anim" style="--d:1"><?= hl(setting('home_h1', true), .5) ?></h1>
      <p class="lead hero-anim" style="--d:3"><?= e(setting('home_lead', true)) ?></p>
      <div class="hero-actions hero-anim" style="--d:4">
        <a class="btn btn-primary" href="<?= e(url('products')) ?>"><?= e(setting('home_cta1', true)) ?> <?= si('arrow') ?></a>
        <a class="btn btn-outline" href="<?= e(url('contact')) ?>"><?= e(setting('home_cta2', true)) ?></a>
      </div>
    </div>
    <div class="hero-foot hero-anim" style="--d:6">
      <?php if (count($slides) > 1): ?>
      <div class="hero-dots" role="tablist">
        <?php foreach ($slides as $i => $s): ?>
          <button type="button" role="tab" class="hero-dot<?= $i === 0 ? ' is-active' : '' ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="<?= e(tr($s, 'label')) ?>"><span class="bar"><i></i></span></button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if ($feat): ?>
      <a class="hero-card" href="<?= e(url('products', $feat['slug'])) ?>">
        <span class="hc-img"><?= pic($feat['image'], tr($feat, 'name'), ['sizes' => '96px']) ?></span>
        <span class="hc-txt"><strong><?= e(tr($feat, 'name')) ?></strong><small><?= e(tr($feat, 'short')) ?></small></span>
        <span class="circ"><?= si('chev') ?></span>
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if ($show('intro') || ($show('stats') && $stats)): ?>
<section class="section trust" id="intro">
  <div class="wrap trust-grid">
    <div class="trust-main reveal">
      <?php if ($show('intro')): ?>
      <span class="eyebrow"><?= e(setting('intro_eyebrow', true)) ?></span>
      <h2><?= hl(setting('intro_h', true)) ?></h2>
      <p class="trust-p"><?= e(setting('intro_p', true)) ?></p>
      <?php endif; ?>
      <?php if ($show('stats') && $stats): ?>
      <div class="stats-row" aria-label="<?= e(t('stats_label')) ?>">
        <?php foreach ($stats as $s): ?>
          <div class="stat"><div class="stat-num"><span data-count="<?= e($s['number']) ?>"><?= e($s['number']) ?></span><?= e($s['suffix']) ?></div><div class="stat-label"><?= e(tr($s, 'label')) ?></div></div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <?php if ($show('intro')): ?>
    <div class="trust-side reveal reveal-d1">
      <ul class="feature-list">
        <?php foreach (lines_to_array(setting('intro_points', true)) as $k => $pt): ?>
          <li><span class="ico"><?= si($pointIcons[$k % count($pointIcons)]) ?></span><span><?= e($pt) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <a class="link-arrow" href="<?= e(url('about')) ?>"><?= e(setting('intro_link', true)) ?> <?= si('arrow') ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php else: ?><span id="intro"></span><?php endif; ?>

<?php if ($show('marquee') && $marquee): ?>
<div class="badges" aria-label="Bionut">
  <div class="badges-row">
    <?php for ($copy = 0; $copy < 2; $copy++): ?>
    <div class="badges-set"<?= $copy ? ' aria-hidden="true"' : '' ?>>
      <?php foreach ($marquee as $k => $m): ?><span class="badge"><i aria-hidden="true"><?= si(['leaf', 'finished', 'sprout', 'lab', 'package', 'globe'][$k % 6]) ?></i><?= e(tr($m, 'text')) ?></span><?php endforeach; ?>
    </div>
    <?php endfor; ?>
  </div>
</div>
<?php endif; ?>

<?php if ($show('products') && $products): ?>
<section class="section section-cream product-section" id="products">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="eyebrow"><?= e(setting('products_eyebrow', true)) ?></span><h2><?= hl(setting('products_h', true)) ?></h2></div>
      <p><?= e(setting('products_p', true)) ?></p>
    </div>
    <div class="product-grid"><?php foreach ($products as $i => $p) require ROOT . '/templates/partials/product-card.php'; ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ($show('process') && $steps): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="eyebrow"><?= e(setting('process_eyebrow', true)) ?></span><h2><?= hl(setting('process_h', true)) ?></h2></div>
      <div class="head-actions"><a class="btn btn-primary btn-sm" href="<?= e(url('process')) ?>"><?= e(setting('process_link', true)) ?> <?= si('arrow') ?></a></div>
    </div>
    <?php require ROOT . '/templates/partials/steps.php'; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($show('quality') && $quality): ?>
<section class="section section-cream">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="eyebrow"><?= e(setting('quality_eyebrow', true)) ?></span><h2><?= hl(setting('quality_h', true)) ?></h2></div>
      <p><?= e(setting('quality_p', true)) ?></p>
    </div>
    <?php $light = true; require ROOT . '/templates/partials/quality.php'; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($show('certs') && $certs): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="eyebrow"><?= e(setting('cert_eyebrow', true)) ?></span><h2><?= hl(setting('cert_h', true)) ?></h2></div>
      <div class="head-actions"><a class="link-arrow" href="<?= e(url('certifications')) ?>"><?= e(setting('cert_link', true)) ?> <?= si('arrow') ?></a></div>
    </div>
    <?php require ROOT . '/templates/partials/cert-cards.php'; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($show('markets') && $markets) require ROOT . '/templates/partials/markets.php'; ?>

<?php if ($show('insights') && $articles): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="eyebrow"><?= e(setting('insights_eyebrow', true)) ?></span><h2><?= hl(setting('insights_h', true)) ?></h2></div>
      <div class="head-actions"><a class="link-arrow" href="<?= e(url('insights')) ?>"><?= e(t('back_insights')) ?> <?= si('arrow') ?></a></div>
    </div>
    <div class="insight-grid"><?php foreach ($articles as $a) require ROOT . '/templates/partials/insight-card.php'; ?></div>
  </div>
</section>
<?php endif; ?>

<?php $ctaForm = true; require ROOT . '/templates/partials/cta.php'; ?>
