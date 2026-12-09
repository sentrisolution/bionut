<?php
defined('ROOT') || exit;
/** @var array $steps @var array $quality @var array $trail */
$eyebrow = setting('process_page_eyebrow', true);
$h1 = setting('process_page_h1', true);
$lead = setting('process_page_lead', true);
require ROOT . '/templates/partials/page-hero.php';
$gallery = images_of(setting('process_gallery'));
?>
<div class="banner-img"><?= pic(setting('process_banner', false, 'assets/img/hero-orchard.webp'), 'Bionut orchards in Gabala', ['sizes' => '100vw']) ?></div>
<?php if ($steps): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow"><?= e(setting('process_eyebrow', true)) ?></span><h2><?= hl(setting('stages_h', true)) ?></h2></div><p><?= e(setting('process_h', true)) ?></p></div>
    <?php require ROOT . '/templates/partials/steps.php'; ?>
  </div>
</section>
<?php endif; ?>
<?php if ($quality): ?>
<section class="section section-green on-dark">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow light"><?= e(setting('quality_eyebrow', true)) ?></span><h2><?= hl(setting('quality_page_h', true)) ?></h2></div><p><?= e(setting('quality_p', true)) ?></p></div>
    <?php require ROOT . '/templates/partials/quality.php'; ?>
  </div>
</section>
<?php endif; ?>
<?php if (count($gallery) >= 3): ?>
<section class="section">
  <div class="wrap gallery-strip">
    <figure class="reveal"><?= pic($gallery[0], 'Bionut processing', ['sizes' => '(max-width: 760px) 100vw, 50vw']) ?></figure>
    <figure class="reveal reveal-d1"><?= pic($gallery[1], 'Bionut processing', ['sizes' => '(max-width: 760px) 50vw, 25vw']) ?></figure>
    <figure class="reveal reveal-d2"><?= pic($gallery[2], 'Bionut processing', ['sizes' => '(max-width: 760px) 50vw, 25vw']) ?></figure>
  </div>
</section>
<?php endif; ?>
<?php $ctaImage = setting('process_cta_image') ?: 'assets/img/warehouse-hall.webp'; require ROOT . '/templates/partials/cta.php'; ?>
